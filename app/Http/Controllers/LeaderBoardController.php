<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserResult;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class LeaderBoardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('leader_board');
    }

    public function fetch(Request $request)
    {
        $data = User::where('is_manager', 0)->orderBy('badge', 'asc')->get();

        return Datatables::of($data)
            ->make(true);
    }

    public function myQuizzes(){
        return view('my_quizzes');
    }

    public function fetchQuizes(Request $request){
        $data = UserResult::where('user_id', auth()->user()->id)->get();

        return Datatables::of($data)
            ->make(true);
    }

}
