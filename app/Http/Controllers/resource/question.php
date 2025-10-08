<?php

namespace App\Http\Controllers\resource;

use App\Http\Controllers\Controller;
use App\Models\Question as ModelsQuestion;
use App\Models\QuestionOption;
use App\Models\TraineeTest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Route;

class question extends Controller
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
        $page = 30;
        $questions = ModelsQuestion::list($page);

        // $test = TraineeTest::list();
        // dd($questions);
        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'questions'=>$questions]);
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
        //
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

    public function import(Request $request){
        $request->validate([
            'questions' => 'required|mimes:csv,txt'
        ]);

        $questions = getReadCsvDetails($request->file('questions')->getRealPath());

        $firstQuestion = $questions[0];
        
        if(!isset($firstQuestion['question']) || !isset($firstQuestion['option1']) || !isset($firstQuestion['option2']) || !isset($firstQuestion['option3']) || !isset($firstQuestion['option4']) || !isset($firstQuestion['answer'])){
            return redirect()->back()->with('error','Invalid CSV file');
        }

        $error = array();
        $success = array();

        foreach($questions as $key => $question){
            $question['question'] = mb_convert_encoding(trim($question['question']), 'UTF-8');
            $question['option1'] = mb_convert_encoding(trim($question['option1']), 'UTF-8');
            $question['option2'] = mb_convert_encoding(trim($question['option2']), 'UTF-8');
            $question['option3'] = mb_convert_encoding(trim($question['option3']), 'UTF-8');
            $question['option4'] = mb_convert_encoding(trim($question['option4']), 'UTF-8');
            $questionAnswer = mb_convert_encoding(trim($question['answer']), 'UTF-8');

            if($question['question'] == '' || $question['option1'] == '' || $question['option2'] == '' || $question['option3'] == '' || $question['option4'] == '' || $question['answer'] == ''){
                $error[] = array('row' => $key+1,'question' => $question['question'],'error' => 'Required fields are missing');
            }
            try{
                DB::beginTransaction();
                $questionModel = new ModelsQuestion();
                $questionModel->question = $question['question'];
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

                switch($questionAnswer){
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
                $success[] = array('row' => $key+1,'question' => $question['question'],'success' => 'Question added successfully');
            } catch (\Exception $e) {
                DB::rollback();
                $error[] = array('row' => $key+1,'question' => $question['question'],'error' => $e->getMessage());
            }
        }

        if(empty($success)){
            return redirect()->route('admin.question.index')->with('error', 'Error')->with('import_error',$error);
        }

        if(!empty($error)){
            return redirect()->route('admin.question.index')->with('success', 'Questions imported successfully with errors')->with('import_error',$error);
        }

        return redirect()->route('admin.question.index')->with('success', 'Questions imported successfully');

    }
}
