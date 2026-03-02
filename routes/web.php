<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\ClientSurveyController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\LeaderBoardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);

Route::get('/error', [App\Http\Controllers\Auth\LoginController::class, 'unauthorized'])->name('unauthorized');

Auth::routes();

Route::group(['middleware' => 'auth'], function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::group(['middleware' => 'is_manager'], function () {
        Route::prefix('admin-surveys')->group(function () {
            Route::get('/', [SurveyController::class, 'index'])->name('admin.surveys.index');
            Route::get('/fetch', [SurveyController::class, 'fetch'])->name('admin.surveys.fetch');
            Route::get('/create', [SurveyController::class, 'create'])->name('admin.surveys.create');
            Route::get('/edit/{visite}', [SurveyController::class, 'edit'])->name('admin.surveys.edit');
            Route::post('/store', [SurveyController::class, 'store'])->name('admin.surveys.store');
            Route::post('/update/{visite}', [SurveyController::class, 'update'])->name('admin.surveys.update');
            Route::get('/delete/{visite}', [SurveyController::class, 'destroy'])->name('admin.surveys.delete');
        });

        Route::prefix('questions')->group(function () {
            Route::get('/', [QuestionController::class, 'index'])->name('questions.index');
            Route::get('/fetch', [QuestionController::class, 'fetch'])->name('questions.fetch');
            Route::get('/create', [QuestionController::class, 'create'])->name('questions.create');
            Route::get('/edit/{visite}', [QuestionController::class, 'edit'])->name('questions.edit');
            Route::post('/store', [QuestionController::class, 'store'])->name('questions.store');
            Route::post('/update/{visite}', [QuestionController::class, 'update'])->name('questions.update');
            Route::get('/delete/{visite}', [QuestionController::class, 'destroy'])->name('questions.delete');
        });
    });

    Route::prefix('surveys')->group(function () {
        Route::get('/', [ClientSurveyController::class, 'index'])->name('surveys.index'); //***
        Route::get('/fetch', [ClientSurveyController::class, 'fetch'])->name('surveys.fetch');
        Route::get('/create', [ClientSurveyController::class, 'create'])->name('surveys.create');
        Route::get('/edit/{visite}', [ClientSurveyController::class, 'edit'])->name('surveys.edit');
        Route::post('/store/first/survey', [ClientSurveyController::class, 'storeFirstSurvey'])->name('surveys.store.first.survey');//** 
        Route::get('/lessons', [ClientSurveyController::class, 'lessonsForm'])->name('surveys.lessons.survey');
        Route::post('/lessons/change-category', [ClientSurveyController::class, 'changeCategory'])->name('surveys.change.category');
         //***
         Route::post('/store/second/survey', [ClientSurveyController::class, 'storeLessonSurvey'])->name('surveys.store.second.survey');//**
         Route::get('/quiz', [ClientSurveyController::class, 'quizForm'])->name('surveys.quiz.survey'); //***
         Route::post('/store/quiz/survey', [ClientSurveyController::class, 'storeQuizSurvey'])->name('surveys.store.quiz.survey');//**
    });

    Route::prefix('leader-board')->group(function () {
        Route::get('/', [LeaderBoardController::class, 'index'])->name('leader-board.index'); //***
        Route::get('/fetch', [LeaderBoardController::class, 'fetch'])->name('leader-board.fetch');
    });

    Route::prefix('my-quizzes')->group(function () {
        Route::get('/', [LeaderBoardController::class, 'myQuizzes'])->name('my-quizzes.index'); //***
        Route::get('/fetch', [LeaderBoardController::class, 'fetchQuizes'])->name('my-quizzes.fetch');
    });


    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('users.index');
        Route::get('/fetch', [UserController::class, 'fetch'])->name('users.fetch');
        Route::get('/create', [UserController::class, 'create'])->name('users.create');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
        Route::post('/store', [UserController::class, 'store'])->name('users.store');
        Route::post('/update/{id}', [UserController::class, 'update'])->name('users.update');
        Route::get('/delete/{id}', [UserController::class, 'destroy'])->name('users.delete');
    });

});
