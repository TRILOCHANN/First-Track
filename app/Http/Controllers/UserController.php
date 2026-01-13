<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\SendForgotPassword;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class UserController extends Controller
{
            public function storeData (Request $request){
            //validate user input
            $validateData = $request->validate([
                'name' => 'required|string|max:255',
                'lname' => 'required|string|max:255',
                'email' =>'required|email|unique:users,email',
                'phone' =>'required|string',
                'password' =>'required|string|confirmed',
            ]);

            //store data
            $user = User::create([
                'name'      =>$validateData['name'],
                'lname'     =>$validateData['lname'],
                'email'     =>$validateData['email'],
                'phone'     =>$validateData['phone'],
                'password'  =>Hash::make($request['password']),

            ]);

                event(new Registered($user));

                Auth::login($user);

                return redirect()->route('validationmail')->with('success','Registration successful. Please verify your email !');
                // if(true){
                // }else{
                //     return redirect()->route('login')->with('error','Your email is already exist ');
                // }
            }

            // Login
            public function login(Request $request){
                //Validate login data
                $validateData = $request->validate([
                'email' =>'required|email',
                'password' =>'required',
            ]);
            if(Auth::attempt($validateData)){
                return redirect()->route('dashboard')->with('success','Login Successfully');
            }else{
                return redirect()->route('login')->with('error','User Credential Invalid');
            }

            }
            // Check the authenticate user
            public function dashboard(){
                if(Auth::check()){
                    return view('dashboard')->with('success','Login Successfully');
            }else{
                return redirect()->route('login')->with('error','User Credential Invalid');
            }
            }

            public function logout(){
                Auth::logout();
                return redirect()->route('login')->with('success','Logout Successfully');
            }


            // Forgot mail

            public function sendMailToUser(Request $request){
                $encryptEmail = Crypt::encryptString($request->email);
                $link = url('/user-forgot-password',['email'=> urlencode($encryptEmail)]);
                Mail::to($request->email)->send(new SendForgotPassword($link));
                return redirect()->route('login')->with('success','Check your email and reset your password');
            }

            public function UserForgotPassword($email){
                $email = Crypt::decryptString(urldecode($email));
                return view('forgotPassword.set-forgot-password',compact('email')) ;
            }

            public function SetPassword(Request $request){
                $validateData = $request->validate([
                'email' =>'required|email',
                'password' =>'required|string|min:3|confirmed',
            ]);
                $user = User::where('email', $request->email)->first();
                if($user){
                     $user->password = Hash::make($request->password);
                     if($user->save()){
                        return redirect()->route('login');
                     }
                }
            }
}
