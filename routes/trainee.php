<?php

use App\Mail\UserCreateNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;


Route::get('/', [App\Http\Controllers\TraineeController::class, 'index']);
Route::get('/dashboard', [App\Http\Controllers\TraineeController::class, 'index'])->name('dashboard');
Route::resource('course',\App\Http\Controllers\resource\course::class);
Route::resource('notification',\App\Http\Controllers\resource\notification::class);
Route::resource('trainee-request',\App\Http\Controllers\resource\trainingRequests::class);
Route::resource('test',\App\Http\Controllers\resource\traineeTest::class);
Route::post('/test/process-test-result/{id}',[\App\Http\Controllers\resource\traineeTest::class,'processTestResult'])->name('test.processTestResult');
Route::get('/test/{id}/result',[\App\Http\Controllers\resource\traineeTest::class,'testResult'])->name('test.result');
Route::get('/{id}/notification',[\App\Http\Controllers\resource\notification::class, 'redirect'])->name('notification_url');
Route::get('/mail-template',function(){
    $details = [
        'title' => 'User Create',
        'message1' => 'HNO Lms created a store account for you, please see the username and auto generated password below.',
        'message2' => 'Please change the password and continue to use the system.',
        'name' => 'John Doe',
        'email' => 'mkdas91@gmail.com',
        'password' => '123456'
    ];
    return view('emails.certification',compact('details'));
});

Route::get('/mail-template-send',function(){
    $details = [
        'title' => 'User Create',
        'message1' => 'HNO Lms created a store account for you, please see the username and auto generated password below.',
        'message2' => 'Please change the password and continue to use the system.',
        'name' => 'John Doe',
        'email' => 'mkdas91@gmail.com',
        'password' => '123456'
    ];
    Mail::to('mkdas91@gmail.com')->send(new UserCreateNotification($details));
    dd('mail sent');
});

Route::get('/test/process-result/{id}',[\App\Http\Controllers\resource\traineeTest::class, 'processResult'])->name('test.processResult');
