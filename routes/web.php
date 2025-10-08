<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Auth::routes();

Route::get('/home', function(){
    if ( Auth::user()->isAdmin() ) {
        return redirect(route('admin.dashboard'));
    }
    if ( Auth::user()->isSalesManager() ) {
        return redirect(route('sm.dashboard'));
    }
    if ( Auth::user()->isTrainee() ) {
        return redirect(route('trainee.dashboard'));
    }
    if ( Auth::user()->isTrainer() ) {
        return redirect(route('trainer.dashboard'));
    }
    if ( Auth::user()->isStore() ) {
        return redirect(route('store.dashboard'));
    }
})->name('dashboard');
Route::get('/auth', function(){
    dd(Auth::user()->isTrainee());
})->name('auth');
