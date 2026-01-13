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

//Send mail To user Reset password
Route::view('/forgot-password-fild','forgotPassword.forgotPassword-email-fild');
Route::post('/send-forgot-mail','sendMailToUser');
Route::get('user-forgot-password/{email}','UserForgotPassword');
Route::post('user-set-password','SetPassword');

//Logout
Route::get('/logout','logout')->name('logout');

});

Route::controller(RegistrationEmailVarification::class)->group(function(){
    //validate Email
    Route::get('/validationemail','validationemail')->name('validationmail');
    Route::get('/email/verify/{id}/{hash}','verifyLink')->name('verification.verify')->middleware('signed');
});

//Google with login and Registration
Route::controller(SocialiteController::class)->group(function(){
    Route::get('auth/google','googleLogin')->name('auth.google');
    Route::get('google-with-registration','googleWithAuthentication')->name('auth.googleAuthentication');
});
