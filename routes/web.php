<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('login',[AuthController::class,'showLogin'])->name('login');
Route::get('signup',[AuthController::class,'showSignup'])->name('signup');
Route::post('login',[AuthController::class,'login'])->name('login.store');
Route::post('signup',[AuthController::class,'signup'])->name('signup.store');
Route::post('logout',[AuthController::class,'logout'])->name('logout');

Route::middleware('auth')->group(function(){
    Route::get('index',[DashboardController::class,'index'])->name('index');
    Route::get('archive',[DashboardController::class,'archive'])->name('archive');


    // Tasks
    Route::resource('tasks', TaskController::class);
    Route::patch('tasks/{task}/archive',[TaskController::class,'destroy'])->name('tasks.archive');
    Route::patch('tasks/{task}/restore',[TaskController::class,'restore'])->name('tasks.restore');
    Route::delete('tasks/{task}/forcedelete',[TaskController::class,'forcedelete'])->name('tasks.force-delete');
});
