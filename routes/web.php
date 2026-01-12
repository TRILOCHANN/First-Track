<?php

use App\Http\Controllers\RegistrationEmailVarification;
use App\Http\Controllers\SocialiteController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::controller(UserController::class)->group(function(){
//Registration
Route::view('/register','loginDashboard.register')->name('register');
Route::post('/storedata','storeData')->name('storedata');

//Login
Route::view('/', 'loginDashboard.login')->name('login');
Route::post('/logindata','login')->name('logindata');
Route::get('/logincheck','dashboard')->name('dashboard');

//Reset password
Route::view('/send-reset-mail','forgot_password.send-reset-mail');
Route::post('/send-forgot-mail','sendForgotMail');
Route::get('user-forgot-password/{email}','UserForgotPassword')->name('user.forgot.password');

//Loout
Route::get('/logout','logout')->name('logout');

});

Route::controller(RegistrationEmailVarification::class)->group(function(){
    //validate Email
    Route::get('/validationemail','validationemail')->name('validationmail');
    Route::get('/email/verify/{id}/{hash}','verifyLink')->name('verification.verify')->middleware('signed');
});

Route::controller(SocialiteController::class)->group(function(){
    Route::get('auth/google','googleLogin')->name('auth.google');
    Route::get('google-with-registration','googleWithAuthentication')->name('auth.googleAuthentication');
});
