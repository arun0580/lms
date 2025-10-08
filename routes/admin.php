<?php

use Illuminate\Support\Facades\Route;


Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);
Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
Route::resource('store',\App\Http\Controllers\resource\store::class);
Route::resource('trainer',\App\Http\Controllers\resource\trainer::class);
Route::resource('trainee',\App\Http\Controllers\resource\trainee::class);
Route::resource('course',\App\Http\Controllers\resource\course::class);
Route::resource('training-request',\App\Http\Controllers\resource\trainingRequests::class);
Route::get('/{id}/notification',[\App\Http\Controllers\resource\notification::class, 'redirect'])->name('notification_url');

Route::resource('question',\App\Http\Controllers\resource\question::class);
Route::post('/question/import', [App\Http\Controllers\resource\question::class, 'import'])->name('question.import');

Route::post('/store/deleteStore', [App\Http\Controllers\resource\store::class, 'deleteStore'])->name('store.deleteStore');
Route::post('/trainer/deleteTrainer', [App\Http\Controllers\resource\trainer::class, 'deleteTrainer'])->name('trainer.deleteTrainer');
Route::post('/trainee/deleteTrainee', [App\Http\Controllers\resource\trainee::class, 'deleteTrainee'])->name('trainee.deleteTrainee');
Route::post('/course/deleteCourse', [App\Http\Controllers\resource\course::class, 'deleteCourse'])->name('course.deleteCourse');