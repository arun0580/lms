<?php

use Illuminate\Support\Facades\Route;


Route::get('/', [App\Http\Controllers\TrainerController::class, 'index']);
Route::get('/dashboard', [App\Http\Controllers\TrainerController::class, 'index'])->name('dashboard');
Route::resource('trainee-request',\App\Http\Controllers\resource\trainingRequests::class);
Route::resource('store',\App\Http\Controllers\resource\store::class);
Route::resource('trainee',\App\Http\Controllers\resource\trainee::class);
Route::resource('course',\App\Http\Controllers\resource\course::class);
Route::resource('schedule',\App\Http\Controllers\resource\schedule::class);
Route::resource('question',\App\Http\Controllers\resource\question::class);
Route::post('/question/import', [App\Http\Controllers\resource\question::class, 'import'])->name('question.import');


Route::post('/store/deleteStore', [App\Http\Controllers\resource\store::class, 'deleteStore'])->name('store.deleteStore');
Route::post('/trainer/deleteTrainer', [App\Http\Controllers\resource\trainer::class, 'deleteTrainer'])->name('trainer.deleteTrainer');
Route::post('/trainee/deleteTrainee', [App\Http\Controllers\resource\trainee::class, 'deleteTrainee'])->name('trainee.deleteTrainee');
Route::post('/course/deleteCourse', [App\Http\Controllers\resource\course::class, 'deleteCourse'])->name('course.deleteCourse');
Route::post('/schedule/deleteSchedule', [App\Http\Controllers\resource\schedule::class, 'deleteSchedule'])->name('schedule.deleteSchedule');

