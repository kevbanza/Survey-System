<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    use SoftDeletes;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    CONST MANAGER = 'manager';
    CONST DELEGUE = 'delegue';

    CONST NOT_DONE = 0;
    CONST FIRST_VIDEO = 1;
    CONST SECONG_VIDEO = 2;
    CONST THIRD_VIDEO = 3;
    CONST FORTH_VIDEO =4;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_manager',
        'manager_id',
        'contact', 'badge', 'category'
    ];

    protected $appends = ['badge_name', 'category_name', 'time_count'];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function visites(){
        return 1;
    }

    public function userResult(){
        return $this->hasMany(UserResult::class, 'user_id', 'id');
    }

    public function getBadgeNameAttribute(){
        $bN;
        switch ($this->badge) {
            case '1':
                return 'Category 1';
                break;
            case '2':
                return 'Category 2';
                break;
            case '3':
                return 'Category 3';
                break;
            case '4':
                return 'Category 4';
                break;
            default:
                return '-';
                break;
        }
    }

    public function getCategoryNameAttribute(){
        switch ($this->category) {
            case 'mastery_approach':
                return 'Mastery Approach';
                break;
            case 'performance_approach':
                return 'Performance Approach';
                break;
            case 'mastery_avoidance':
                return 'Mastery Avoidance';
                break;
            case 'performance_avoidance':
                return 'Performance Avoidance';
                break;
            default:
                return '-';
                break;
        }
    }

    public function getTimeCountAttribute(){
        $time = self::convertSecondsToMinutesAndSeconds($this->total_time? $this->total_time:0);
        return $time['minutes'].':'.$time['seconds'];
    }

    private function convertSecondsToMinutesAndSeconds($totalSeconds) {
        try{
            $minutes = intval($totalSeconds / 60); 
            $remainingSeconds = $totalSeconds % 60;

            return [
                'minutes' => $minutes,
                'seconds' => $remainingSeconds,
            ];
        }catch (Exception $e){
            return [
                'minutes' => 0,
                'seconds' => 0,
            ];
        }
        

        
    }

}
