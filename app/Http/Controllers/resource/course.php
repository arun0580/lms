<?php

namespace App\Http\Controllers\resource;

use App\Http\Controllers\Controller;
use App\Models\Course as ModelsCourse;
use App\Models\Files;
use App\Models\TraineeTest;
use App\Models\TrainingRequests;
use App\Models\Store;
use App\Models\TrainingSchedule;
use App\Models\Question as ModelsQuestion;
use App\Models\QuestionOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Route;

class course extends Controller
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
        if ( Auth::user()->isTrainer() ) {
        
            $userId = Auth::user()->id;

        $courses = ModelsCourse::where('user_id', $userId)->get();

        }else{

            $courses = ModelsCourse::all();
        }
        
        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'courses'=>$courses]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

     public function import(Request $request)
     {
         $request->validate([
             'questions' => 'required|mimes:csv,txt'
         ]);
     
         try {
             list($success, $error) = $this->_importQuestions($request->file('questions')->getRealPath());
         } catch (\Exception $e) {
             return redirect()->back()->with('error', $e->getMessage());
         }
     
         if (empty($success)) {
             return redirect()->route('admin.question.index')->with('error', 'Error')->with('import_error', $error);
         }
     
         if (!empty($error)) {
             return redirect()->route('admin.question.index')->with('success', 'Questions imported successfully with errors')->with('import_error', $error);
         }
     
         return redirect()->route('admin.question.index')->with('success', 'Questions imported successfully');
     }
     
     private function _importQuestions($filePath, $courseId)
{
    $questions = getReadCsvDetails($filePath);

    if (empty($questions) || !isset($questions[0]['question']) || !isset($questions[0]['option1']) || !isset($questions[0]['option2']) || !isset($questions[0]['option3']) || !isset($questions[0]['option4']) || !isset($questions[0]['answer'])) {
        throw new \Exception('Invalid CSV file');
    }

    $error = [];
    $success = [];

    foreach ($questions as $key => $question) {
        $question['question'] = mb_convert_encoding(trim($question['question']), 'UTF-8');
        $question['option1'] = mb_convert_encoding(trim($question['option1']), 'UTF-8');
        $question['option2'] = mb_convert_encoding(trim($question['option2']), 'UTF-8');
        $question['option3'] = mb_convert_encoding(trim($question['option3']), 'UTF-8');
        $question['option4'] = mb_convert_encoding(trim($question['option4']), 'UTF-8');
        $questionAnswer = mb_convert_encoding(trim($question['answer']), 'UTF-8');

        if ($question['question'] == '' || $question['option1'] == '' || $question['option2'] == '' || $question['option3'] == '' || $question['option4'] == '' || $question['answer'] == '') {
            $error[] = ['row' => $key + 1, 'question' => $question['question'], 'error' => 'Required fields are missing'];
        }

        try {
            DB::beginTransaction();
            $questionModel = new ModelsQuestion();
            $questionModel->question = $question['question'];
            $questionModel->course_id = $courseId; // Associate question with course
            $questionModel->save();

            $questionOptionModel1 = new QuestionOption();
            $questionOptionModel1->question_id = $questionModel->id;
            $questionOptionModel1->option = $question['option1'];
            $questionOptionModel1->save();

            $questionOptionModel2 = new QuestionOption();
            $questionOptionModel2->question_id = $questionModel->id;
            $questionOptionModel2->option = $question['option2'];
            $questionOptionModel2->save();

            $questionOptionModel3 = new QuestionOption();
            $questionOptionModel3->question_id = $questionModel->id;
            $questionOptionModel3->option = $question['option3'];
            $questionOptionModel3->save();

            $questionOptionModel4 = new QuestionOption();
            $questionOptionModel4->question_id = $questionModel->id;
            $questionOptionModel4->option = $question['option4'];
            $questionOptionModel4->save();

            switch ($questionAnswer) {
                case 'option1':
                    $questionModel->answer = $questionOptionModel1->id;
                    break;
                case 'option2':
                    $questionModel->answer = $questionOptionModel2->id;
                    break;
                case 'option3':
                    $questionModel->answer = $questionOptionModel3->id;
                    break;
                case 'option4':
                    $questionModel->answer = $questionOptionModel4->id;
                    break;
                default:
                    $questionModel->answer = $questionOptionModel1->id;
                    break;
            }
            $questionModel->save();
            DB::commit();
            $success[] = ['row' => $key + 1, 'question' => $question['question'], 'success' => 'Question added successfully'];
        } catch (\Exception $e) {
            DB::rollback();
            $error[] = ['row' => $key + 1, 'question' => $question['question'], 'error' => $e->getMessage()];
        }
    }

    return [$success, $error];
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'image|max:200',
            'courseFiles' => 'required|array',
            'courseFiles.*' => 'required|mimes:mp4,web|max:20000',
            'questions' => 'mimes:csv,txt',
        ],[
            'image.image' => 'The course image must be an image.',
            'courseFiles.*.mimes' => 'The course files must be a file of type: mp4, web.',
            'courseFiles.*.max' => 'The course files must be less than 20mb.',
        ]);

        DB::beginTransaction();
        try {

            $thump = new Files();

            $extension = $request->file('image')->getClientOriginalExtension();

            $thump->name = $request->image->getClientOriginalName();
            $thump->path = '/storage/'.$request->image->storeAs('course/images',date('YmdHis').'.'.$extension);
            $thump->type = 'image';
            $thump->save();

            $course = new ModelsCourse();
            $course->name = $request->name;
            $course->thumbnail_id = $thump->id;
            $course->user_id = Auth::user()->id;
            $course->save();

            foreach($request->courseFiles as $courseFile){
                $file = new Files();
                $file->name = $courseFile->getClientOriginalName();
                $file->path = '/storage/'.$courseFile->storeAs('course/files',date('YmdHis').'.'.$courseFile->getClientOriginalExtension());
                $file->type = 'video';
                $file->save();
                $course->files()->attach($file->id);
            }

            if ($request->hasFile('questions')) {
                try {
                    list($success, $error) = $this->_importQuestions($request->file('questions')->getRealPath(), $course->id);
    
                    if (!empty($error)) {
                        DB::commit(); // Commit course creation even if there are errors in questions
                        return redirect()->route('admin.course.index')->with('success', 'Course created with some errors in questions import')->with('import_error', $error);
                    }
                } catch (\Exception $e) {
                    DB::rollback();
                    return redirect()->back()->withErrors(['questions' => $e->getMessage()]);
                }
            }


            
            DB::commit();
            return redirect()->route('admin.course.index')->with('success', 'Course created successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $course = ModelsCourse::find($id);
        $trainingshedule = TrainingSchedule::where('course_id',$id)->where('store_id',Auth::user()->store_id)->get();
        $trainingRequest = TrainingRequests::where('course_id',$id)->where('trainee_id',Auth::user()->id)->get();
        $traineeTests = TraineeTest::where('course_id',$id)->where('user_id',Auth::user()->id)->get();
        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'course'=>$course,'trainingRequest'=>$trainingRequest,'traineeTests'=>$traineeTests,'trainingshedule'=>$trainingshedule]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $course = ModelsCourse::find($id);
        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'course'=>$course]);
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
        $request->validate([
            'name' => 'required|string|max:255',
           // 'image' => 'image|max:200',
           // 'courseFiles' => 'required|array',
           // 'courseFiles.*' => 'required|mimes:mp4,web|max:20000',
        ],[
           // 'image.image' => 'The course image must be an image.',
           // 'courseFiles.*.mimes' => 'The course files must be a file of type: mp4, web.',
           // 'courseFiles.*.max' => 'The course files must be less than 20mb.',
        ]);

        DB::beginTransaction();
        try {
        if($request->file('image')){
            $thump = Files::findOrFail($id);

            $extension = $request->file('image')->getClientOriginalExtension();

            $thump->name = $request->image->getClientOriginalName();
            $thump->path = '/storage/'.$request->image->storeAs('course/images',date('YmdHis').'.'.$extension);
            $thump->type = 'image';
            $thump->save();
        }

            $course = ModelsCourse::findOrFail($id);
            $course->name = $request->name;
            if($request->file('image')){
            $course->thumbnail_id = $thump->id;
            }
            $course->save();

            /*foreach($request->courseFiles as $courseFile){
                $file = new Files();
                $file->name = $courseFile->getClientOriginalName();
                $file->path = '/storage/'.$courseFile->storeAs('course/files',date('YmdHis').'.'.$courseFile->getClientOriginalExtension());
                $file->type = 'video';
                $file->save();
                $course->files()->attach($file->id);
            }*/
            DB::commit();
            return redirect()->route('admin.course.index')->with('success', 'Course Updated successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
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

     /**
     * shedule the specified course.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function schedule()
    {
        if ( Auth::user()->isTrainer() ) {
        
            $userId = Auth::user()->id;

        $stores = Store::where('created_by', $userId)->get();

        }else{

           $stores=Store::all();

        }
        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'stores'=>$stores]);
    }

    public function deleteCourse(Request $request)
    {
       

        $course = ModelsCourse::find($request['courseId']);
        $course->deleted_at = Carbon::parse(now())->format('Y-m-d H:i:s');
        $course->save();

       
        return response()->json(['success' => 'Course deleted successfully.']);
    }

}
