<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'description', 'link','type','survey_id'
    ];

    protected $appends = ['survey_name', 'good_answer'];

    public function survey(){
        return $this->belongsTo(Survey::class, 'survey_id', 'id');
    }

    public function getSurveyNameAttribute(){
        return $this->survey->title;
    }

    public function responses(){
        return $this->hasMany(Response::class, 'question_id', 'id');
    }

    public function answers(){
        return $this->hasMany(Answer::class, 'question_id', 'id');
    }

    public function getGoodAnswerAttribute(){
        return $this->answers->where('is_good', 1)->first();
    }
}
