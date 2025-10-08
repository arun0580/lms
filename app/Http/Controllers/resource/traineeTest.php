<?php

namespace App\Http\Controllers\resource;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessTestResultJob;
use App\Mail\CourseCertificateMail;
use App\Mail\CoursePassNotification;
use App\Models\Notification;
use App\Models\Question;
use App\Models\Store;
use App\Models\TestAnswer;
use App\Models\TraineeTest as ModelsTraineeTest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Route;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class traineeTest extends Controller
{
    protected $breadcrumb;

    public function __construct()
    {
        $this->middleware('auth');

        $this->breadcrumb = createBreadcrumbs(request()->segments());
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $course_id = $request->course_id;

        $test = new ModelsTraineeTest();
        $test->user_id = auth()->user()->id;
        $test->course_id = $course_id;
        $test->save();

        return redirect()->route('trainee.test.show',$test->id);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
        $questions = Question::randomList();
        $test = ModelsTraineeTest::find($id);

        if($test->user_id !== auth()->user()->id){
            return redirect()->route('trainee.dashboard');
        }

        if($test->test_status == 'finished'){
            return redirect()->route('trainee.test.processResult',$id);
        }

        if($test->test_status == 'pass'){
            return redirect()->route('trainee.test.result',$id);
        }

        if($test->test_status == 'fail'){
            return redirect()->route('trainee.test.result',$id);
        }

        if($test->test_start){
            $startDate = Carbon::parse($test->test_start);
            $endDate = Carbon::now();

            $array = array(
                'start' => $startDate->format('Y-m-d H:i:s'),
                'end' => $endDate->format('Y-m-d H:i:s'),
            );
            $counter = env('TEST_QUESTION_NUMBER',60) - $endDate->diffInMinutes($startDate);
        }else{
            $counter = env('TEST_QUESTION_NUMBER',60);
        }

        if($counter <= 0){
            $test->test_status = 'finished';
            $test->save();
            return redirect()->route('trainee.course.show',$test->course_id);
        }

        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'questions'=>$questions,'test'=>$test,'counter'=>$counter]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $time = Carbon::now()->format('Y-m-d H:i:s');
        $status = $request->status;
        if($request->ajax()){
            $test = ModelsTraineeTest::find($id);
            if($status == 'start'){
                $test->test_start = $time;
            }
            $test->test_status = $status;
            $test->save();
            return response()->json(['counter'=>env('TEST_QUESTION_NUMBER',60)]);
        }
    }

    public function processTestResult(Request $request, $id)
    {
        $test = ModelsTraineeTest::find($id);
        if($test->user_id !== auth()->user()->id){
            return redirect()->route('trainee.dashboard');
        }

        if(!empty($request->question)){
            foreach($request->question as $key => $value){
                $answer = new TestAnswer();
                $answer->test_id = $id;
                $answer->question_id = $key;
                $answer->answer_id = $value;
                $answer->save();
            }
        }

        
        $test->test_status = 'finished';
        $test->save();

        dispatch(new ProcessTestResultJob($id))->delay(now()->addMinute(1));

        return redirect()->route('trainee.course.show',$test->course_id)->with('success','Test has been finished. Result will be announced soon.');
    }

    public function processResult($id)
    {
        dispatch(new ProcessTestResultJob($id));
        
        $testResult = ModelsTraineeTest::find($id);

        return redirect()->route('trainee.course.show',$testResult->course_id)->with('success','Test has been finished. Result will be announced soon.');

    }
    
    public function testResult($id){
        $testResult = ModelsTraineeTest::getAnswer($id);
        if($testResult->user_id !== auth()->user()->id){
            return redirect()->route('trainee.dashboard');
        }
        $correctAnswerCount = 0;
        $wrongAnswerCount = 0;
        $totalQuestion = env('TEST_QUESTION_NUMBER',60);
        foreach($testResult->answers as $key => $answer){
            if($answer->isCorrect()){
                $correctAnswerCount++;
            }else{
                $wrongAnswerCount++;
            }
        }
        $skippedAnswerCount = ($totalQuestion - $correctAnswerCount);
        $percentageCorrect = round(($correctAnswerCount / $totalQuestion) * 100,2);
        $percentageWrong = round(($wrongAnswerCount / $totalQuestion) * 100,2);
        $percentageSkipped = round(($skippedAnswerCount / $totalQuestion) * 100,2);

        return view(Route::currentRouteName(),['testResult'=>$testResult->test_status,'correctAnswerCount'=>$correctAnswerCount,'wrongAnswerCount'=>$wrongAnswerCount,'skippedAnswerCount'=>$skippedAnswerCount,'percentageCorrect'=>$percentageCorrect,'percentageWrong'=>$percentageWrong,'percentageSkipped'=>$percentageSkipped]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
