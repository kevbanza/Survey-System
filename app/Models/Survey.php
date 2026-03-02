<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description','step'
    ];

    CONST MASTERY_APPROACH = 'mastery_approach';
    CONST PERFORMANCE_APPROACH = 'performance_approach';
    CONST MASTERY_AVOIDANCE ='mastery_avoidance';
    CONST PERFORMANCE_AVOIDANCE = 'performance_avoidance';

    const MASTERY_APPROACH_Q = [1,3,7];
    const PERFORMANCE_APPROACH_Q = [2,4,8];
    const MASTERY_AVOIDANCE_Q = [5,9,11];
    const PERFORMANCE_AVOIDANCE_Q = [6,10,12];

    const ITEM_TYPES = [
        self::MASTERY_APPROACH => 'Mastery Approach',
        self::PERFORMANCE_APPROACH => 'Performance Approach',
        self::MASTERY_AVOIDANCE => 'Mastery Avoidance',
        self::PERFORMANCE_AVOIDANCE => 'Performance Avoidance'
    ];

    public function questions(){
        return $this->hasMany(Question::class, 'survey_id', 'id');
    }
}
