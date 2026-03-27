<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TlcCenterController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\EmailController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', [ParticipantController::class, 'testing']);


Route::get('/teacher-in-mission/register', function () {
    return view('forms/form_tim');
});


Route::get('/touching-lives-at-christmas/register', [PublicController::class, 'form_tlc']);

Route::post('/touching-lives-at-christmas/register', [PublicController::class, 'register_save_tlc'])->name('program.register.save.tlc');



Route::get('/autoload/{id}', [EmailController::class, 'autoload']);




Route::get('/missionary-experience-and-exposure/register', function () {
    return view('forms/form_mee');
});

Route::get('/professional-in-mission/register', function () {
    return view('forms/form_pim');
});

Route::get('/tentmaker-institute/register', function () {
    return view('forms/form_ti');
});

Route::get('/student-in-mission/register', function () {
    return view('forms/form_sim');
});

Route::get('/campus-evangelism-and-mission/register', function () {
    return view('forms/form_cemss');
});

Route::get('/festival-of-mercy/register', function () {
    return view('forms/form_festival');
});

Route::get('/retired-but-not-tired/register', function () {
    return view('forms/form_retired');
});

Route::get('/international-leadership-retreat/register', function () {
    return view('forms/form_ilr');
});



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function() {
    Route::get('/dashboard',  [ProgramController::class, 'total_programs'])->name('dashboard');


    Route::get('/sms',   function(){
        return view('admin/sms');
    });



    Route::get('/tlccenter',   [TlcCenterController::class, 'tlc_center']);


    Route::get('/tlccenter',   [TlcCenterController::class, 'tlc_center']);

    Route::get('/users',  [UserController::class, 'user_all']);

    Route::get('/tim',  [ParticipantController::class, 'tim']);

    Route::get('/bim',  [ParticipantController::class, 'bim']);

    Route::get('/student',  [ParticipantController::class, 'student']);
    
    Route::get('/campus',  [ParticipantController::class, 'campus']);

    Route::get('/ilr',  [ParticipantController::class, 'ilr']);

    Route::get('/joinus',  [ParticipantController::class, 'joinus']);

    Route::get('/mee',  [ParticipantController::class, 'mee']);

    Route::get('/program',  [ParticipantController::class, 'program']);

    Route::get('/participant',  [ParticipantController::class, 'participant']);

    Route::get('/retired',  [ParticipantController::class, 'retired']);

    Route::get('/tentmaker',  [ParticipantController::class, 'tentmaker']);

    Route::get('/tlc',  [ParticipantController::class, 'tlc']);

    Route::get('/tlc_leader',  [ParticipantController::class, 'tlc_leader']);

    Route::post('/tlc_leader',  [ParticipantController::class, 'add_leader']);


    Route::get('/edit_leader/{id}',  [ParticipantController::class, 'edit_leader']);

    Route::put('/update/{id}',  [ParticipantController::class, 'update']);
    
    Route::get('/delete_leader/{id}',  [ParticipantController::class, 'delete']);

    Route::get('/email',   function(){
        return view('admin/email');
    });

    Route::post('/email',  [App\http\Controllers\EmailController::class, 'sendmail']);


});