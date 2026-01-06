<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class RegistrationEmailVarification extends Controller
{
    //Display Notification
            public function validationemail(){
            return view('loginDashboard.varification-notice');
            }

            //send the verification email
            public function verifyLink(EmailVerificationRequest $request){
                if ($request->user()->hasVerifiedEmail()) {
                    return redirect()->route('dashboard');
                }
                $request->fulfill();
                return redirect()->route('dashboard')->with('success','Email verification successful!');
            }
}
