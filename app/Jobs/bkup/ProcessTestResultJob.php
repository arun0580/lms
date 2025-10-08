<?php

namespace App\Jobs;

use App\Mail\CourseCertificateMail;
use App\Mail\CoursePassNotification;
use App\Mail\RequestTrainingNotification;
use App\Models\Notification;
use App\Models\Store;
use App\Models\TraineeTest;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class ProcessTestResultJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $id;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($id)
    {
        $this->id = $id;
    }


    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $testResult = TraineeTest::getAnswer($this->id);
        Log::info('Test Details: Id:'.$this->id.' | Status:'.$testResult->test_status);
        if(empty($testResult->answers)){
            $testResult->test_status = 'fail';
            $testResult->save();
        }else{
            $correctAnswer = 0;
            $wrongAnswer = 0;
            foreach($testResult->answers as $key => $answer){

                if($answer->isCorrect()){
                    $correctAnswer++;
                }else{
                    $wrongAnswer++;
                }
            }

            $testPoint = $correctAnswer - ($wrongAnswer * 0.25);
            Log::info('Test Point: '.$testPoint);
            Log::info('Test Pass Point: '.env('TEST_PASS_POINT',30));

            if($testPoint >= env('TEST_PASS_POINT',30)){
                $testResult->test_status = 'pass';
                $testResult->save();
            }else{
                $testResult->test_status = 'fail';
                $testResult->save();
            }
        }
        Log::info('Test Status: '.$testResult->test_status);
        if($testResult->test_status == 'pass'){
            
            $certificateName = config('app.name').'_Certificate_'.$testResult->user->id.'_'.$this->id.'.pdf';
            $certificatePath = public_path('storage/certificates/'.$certificateName);

        
            $certificateData = [
                'name' => $testResult->user->first_name.' '.$testResult->user->last_name,
                'course' => $testResult->course->name,
                'date' => Carbon::now()->format('d M Y'),
            ];

            $pdf = Pdf::loadView('certificate.course',$certificateData);
            $pdf->save($certificatePath);

           $detailsTrainee = [
                'name' => $testResult->user->first_name.' '.$testResult->user->last_name,
                'message1' => 'You have successfully completed the course test.',
                'message2' => 'Please find the attached certificate.',
            ];
            
            Mail::to($testResult->user->email)->send(new CourseCertificateMail($detailsTrainee,$certificatePath));

            $store = $testResult->user->store;

            $detailsStore = [
                'name' => $store->store_name,
                'message1' => $testResult->user->first_name . ' successfully completed the course test.',
                'message2' => '',
            ];

            $storeId = $testResult->user->store->id;
            $store = Store::getStoreOwners($storeId);

            foreach($store->users as $storeOwner){
                Mail::to($storeOwner->email)->send(new CoursePassNotification($detailsStore));
            }

            $notification = new Notification();
            $notification->name = $testResult->course->name . ' Test Passed';
            $notification->user_id = $testResult->user->id;
            $notification->icon = 'wb-order bg-red-600 white';
            $notification->url = route('trainee.test.show',$testResult->id);
            $notification->save();
        }else{
            $notification = new Notification();
            $notification->name = $testResult->course->name . ' Test Failed';
            $notification->user_id = $testResult->user->id;
            $notification->icon = 'wb-order bg-red-600 white';
            $notification->url = route('trainee.test.show',$testResult->id);
            $notification->save();
        }
    }
}
