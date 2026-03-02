<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResponseController extends Controller
{
    //


    public static function updateRankings()
    {
        self::query()
            ->orderBy('test_result', 'desc')
            ->chunk(100, function ($results) {
                $rank = 1;
                foreach ($results as $result) {
                    $result->update(['ranking' => $rank]);
                    $rank++;
                }
            });
    }
}
