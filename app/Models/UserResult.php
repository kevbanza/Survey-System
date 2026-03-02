<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class UserResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'test_result','ranking', 'sec'
    ];

    protected $appends = ['person_name', 'result_percent', 'minute_seconds'];

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getPersonNameAttribute(){
        return $this->user->name;
    }

    public function getResultPercentAttribute(){
        return round(($this->test_result * 100) / 15, 2);
    }

    public function getMinuteSecondsAttribute(){
        $minutes = intdiv($this->sec, 60);
        $remainingSeconds = $this->sec % 60;

        return $minutes. ':'.$remainingSeconds;
    }
    
}
