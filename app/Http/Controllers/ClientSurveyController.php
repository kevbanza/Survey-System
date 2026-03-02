<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Survey;
use App\Models\Question;
use App\Models\Response;
use App\Models\User;
use App\Models\UserSurvey;
use App\Models\UserTraining;
use App\Services\ResponseService;
use Carbon\Carbon;

class ClientSurveyController extends Controller
{
    protected $responseService;

    public function __construct(ResponseService $responseService){
        $this->responseService = $responseService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $is_user_start_survey = UserSurvey::where('user_id', auth()->user()->id)
                                            ->where('survey_id', 1)->first();

        if($is_user_start_survey){
           return redirect()->route('surveys.lessons.survey');
        }

        $survey = Survey::first();

        if(!$survey){
            return redirect()->route('home');
        }

        $questions = Question::where('survey_id', $survey->id)->get();
        
        return view('surveys.index')->with([
            'survey'=> $survey,
            'questions'=> $questions,
            'startTime' => Carbon::now()
        ]);
    }

    public function storeFirstSurvey(Request $request){
        try{
            \DB::beginTransaction();
            $questions = Question::where('survey_id', $request->survey_id)->get();

            $userSurvey = new UserSurvey();
            $userSurvey->start_time = $request->start_time;
            $userSurvey->end_time = Carbon::now();
            $userSurvey->user_id = auth()->user()->id;
            $userSurvey->survey_id = $request->survey_id;
            $userSurvey->save();

            $this->responseService->storeResponses($questions, $request, $userSurvey->id);

            $category = $this->responseService->getCategory();

            $user = User::where('id', auth()->user()->id)->first();
            $user->category = $category;
            $user->save();
            \DB::commit();
        } catch(Exception $e){
            \DB::rollBack();
            dd($e->getMessage());
        }

        return redirect()->route('surveys.lessons.survey');
    }

    public function lessonsForm()
    {
        // dd(auth()->user()->badge);
        $userTraining = UserTraining::where('user_id', auth()->user()->id)->orderBy('id', 'desc')->first();

        if(!$userTraining){
            $userTraining = new UserTraining();
            $userTraining->user_id = auth()->user()->id;
            $userTraining->question_id = 13;
            $userTraining->start_time = Carbon::now();
            $userTraining->save();
        }

        $survey = Survey::where('id', 2)->first();

        $questions = Question::where('survey_id', $survey->id)->get();


        return view('surveys.lessons')->with([
            'survey'=> $survey,
            'questions'=> $questions,
            'startTime' => Carbon::now()
        ]);
    }

    public function storeLessonSurvey(Request $request){

        try{
            \DB::beginTransaction();
            $userSurvey = new UserSurvey();
            $userSurvey->start_time = $request->start_time;
            $userSurvey->end_time = Carbon::now();
            $userSurvey->user_id = auth()->user()->id;
            $userSurvey->survey_id = $request->survey_id;
            $userSurvey->save();
        //    \DB::commit();

        } catch(Exception $e){
            \DB::rollBack();
            dd($e->getMessage());
        }

        return redirect()->route('surveys.quiz.survey');
    }

    public function quizForm()
    {
        $survey = Survey::where('id', 3)->first();

        $questions = Question::where('survey_id', $survey->id)->inRandomOrder()->get();

        return view('surveys.quiz')->with([
            'survey'=> $survey,
            'questions'=> $questions,
            'startTime' => Carbon::now()
        ]);
    }

    public function storeQuizSurvey(Request $request){
        try{
            \DB::beginTransaction();
            $userSurvey = new UserSurvey();
            $userSurvey->start_time = $request->start_time;
            $userSurvey->end_time = Carbon::now();
            $userSurvey->user_id = auth()->user()->id;
            $userSurvey->survey_id = $request->survey_id;
            $userSurvey->save();

            $questions = Question::where('survey_id', 3)->get();

            $this->responseService->storeResponses($questions, $request, $userSurvey->id);

            $carbon1 = new Carbon($userSurvey->start_time);
            $carbon2 = new Carbon($userSurvey->end_time);

            // Calculate the time difference in seconds
            $secondsDifference = $carbon1->diffInSeconds($carbon2);

            $this->responseService->calculateScoreAndRanking($userSurvey->id, $secondsDifference);
            \DB::commit();
            
        } catch(Exception $e){
            \DB::rollBack();
            dd($e->getMessage());
        }

        return redirect()->route('leader-board.index');
    }

    public function changeCategory(Request $request){

        try{
            \DB::beginTransaction();
            $previous_video= $request->next_video_id - 1;
            $userTraining = UserTraining::where('user_id', auth()->user()->id)
                                        ->where('question_id', $previous_video)
                                        ->whereNull('end_time')
                                        ->orderBy('id', 'desc')->first();

            if($userTraining){
                $userTraining->end_time = Carbon::now();
                $userTraining->rating = self::getTrainingRating($userTraining->start_time, $userTraining->end_time, self::getVideoTimeSeconds($userTraining->question_id));
                $userTraining->save();

                if($request->next_video_id<=16){
                    $newUserTraining = new UserTraining();
                    $newUserTraining->user_id = auth()->user()->id;
                    $newUserTraining->question_id = $request->next_video_id;
                    $newUserTraining->start_time = Carbon::now();
                    $newUserTraining->save();
                }
            }        

            $allTrainings = UserTraining::where('user_id', auth()->user()->id)->get();
            $number=0; $ratings=0; $time=0;

            foreach ($allTrainings as $allTraining){
                $ratings = $ratings + $allTraining->rating;
                $number++;

                $startTime = Carbon::parse($allTraining->start_time);  
                $endTime = Carbon::parse($allTraining->end_time);    

                $time = $time+ $endTime->diffInSeconds($startTime);
            }

            $average = $ratings * 100 / ($number * 15);

            $user = User::find(auth()->user()->id);

    /*        if ($user->badge && $user->badge <= $request->video_id){
                $user->badge = $request->next_video_id;
            }else{
                $user->badge=1;
                $user->save();
            }
    */
            if ($average >= 80){
                $user->badge = 1;
            }else if($average>=60){
                $user->badge = 2;
            }else if($average >= 40){
                $user->badge = 3;
            }else {
                $user->badge = 4;
            }
            $user->total_time = $time;
            $user->save();

            \DB::commit();
        } catch(Exception $e){
            \DB::rollBack();
            return response()->json(['message' => $e->getMessage()]);

            dd($e->getMessage());
        }


        return response()->json(['message' => 'Data saved successfully']);

    }

    private function getTrainingRating($start, $end, $basedRangeTime)
    {
        $startTime = Carbon::parse($start);  
        $endTime = Carbon::parse($end);    

        $timeDifference = $endTime->diffInSeconds($startTime);

        $based_25= $basedRangeTime + ($basedRangeTime * 0.20);
        $based_50= $basedRangeTime + ($basedRangeTime * 0.60);
        $based_100= $basedRangeTime + ($basedRangeTime * 1.00);

        $points= 0;

        if($timeDifference<=$based_25){
            $points = 15;
        }else if($timeDifference>$based_25 && $timeDifference<=$based_50){
            $points = 10;
        }else if($timeDifference>$based_50 && $timeDifference<=$based_100){
            $points = 5;
        }else{
            $points = 1;
        }

        return $points;

    }

    private function getVideoTimeSeconds($id){
        switch ($id) {
            case 13:
                return 954;
                break;
            case 14:
                return 246;
                break;
            case 15:
                return 238;
                break;
            default:
                return 646;
                break;
        }
    }

}
