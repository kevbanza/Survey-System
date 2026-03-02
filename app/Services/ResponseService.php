<?php

namespace App\Services;
use App\Models\Response;
use App\Models\Question;
use App\Models\UserResult;
use App\Models\User;

class ResponseService
{

	CONST MASTERY_APPROACH = 'mastery_approach';
    CONST PERFORMANCE_APPROACH = 'performance_approach';
    CONST MASTERY_AVOIDANCE ='mastery_avoidance';
    CONST PERFORMANCE_AVOIDANCE = 'performance_avoidance';


	public function storeResponses($questions, $request, $userSurveyId){
		foreach($questions as $question){
                //echo $request['response_'.$question->id];
                if(isset($request['response_'.$question->id])){
                    $response = new Response();
                    $response->user_id = auth()->user()->id;
                    $response->question_id = $question->id;
                    $response->response = $request['response_'.$question->id];
                    $response->user_survey_id = $userSurveyId;
                    $response->save();
                }
            }
	}


	public function getCategory(){

		$mA = Response::where('user_id', auth()->user()->id)->whereIn('question_id', self::getQuestionType(self::MASTERY_APPROACH))->where('response', 1)->count();

		$pA = Response::where('user_id', auth()->user()->id)->whereIn('question_id', self::getQuestionType(self::PERFORMANCE_APPROACH))->where('response', 1)->count();

		$mAv = Response::where('user_id', auth()->user()->id)->whereIn('question_id', self::getQuestionType(self::MASTERY_AVOIDANCE))->where('response', 1)->count();

		$pAv = Response::where('user_id', auth()->user()->id)->whereIn('question_id', self::getQuestionType(self::PERFORMANCE_AVOIDANCE))->where('response', 1)->count();

		$array = [
			self::MASTERY_APPROACH => $mA,
			self::PERFORMANCE_APPROACH => $pA,
			self::MASTERY_AVOIDANCE => $mAv,
			self::PERFORMANCE_AVOIDANCE => $pAv,
		];

		$keyWithHighestValue = array_keys($array, max($array))[0];
		return $keyWithHighestValue;
	}

	private function getQuestionType($type){
		return Question::where('type', $type)->get()->pluck('id');
	}

	public function calculateScoreAndRanking($userSurveyId, $seconds){

		$responses = Response::where('user_survey_id', $userSurveyId)->get();
		$score = 0;
		foreach($responses as $response){
			if($response->response == $response->question->good_answer->id){
				$score++;
			}
		}

		$userResult = new UserResult();
		$userResult->user_id = auth()->user()->id;
		$userResult->test_result = $score;
		$userResult->sec = $seconds;
		$userResult->save();

		self::updateRanking();

	}

	private function updateRanking()
	{
	    // Fetch the test results ordered by test_result in descending order
	    $testResults = UserResult::orderBy('test_result', 'desc')->orderBy('sec', 'asc')->get();

	    // Initialize a counter to keep track of the ranking position
	    $ranking = 1;

	    // Loop through the test results and update the ranking field
	    foreach ($testResults as $testResult) {
	        $testResult->ranking = $ranking;
	        $testResult->save();
	        $ranking++;
	    }

	    // Optionally, you can return a response or perform other actions here
	}

	public static function leaderBoard()
	{
		$data = User::where('is_manager', 0)->orderBy('badge', 'asc')->limit(5)->get();

		return $data;

	}
}