<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/register','loginDashboard.register')->name('register');
Route::post('/storedata',[UserController::class,'storedata'])->name('storedata');

Route::view('/', 'loginDashboard.login')->name('login');
Route::post('/logindata',[UserController::class,'login'])->name('logindata');
Route::get('/logincheck',[UserController::class,'dashboard'])->name('dashboard');


Route::get('/logout',[UserController::class,'logout'])->name('logout');


