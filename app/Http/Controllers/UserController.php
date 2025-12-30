<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function storedata (Request $request){
        //validate user input

            $validateData = $request->validate([
            'name' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' =>'required|email',
            'phone' =>'required|string',
            'password' =>'required|string|confirmed',
        ]);
        //store data
            $storeData = User::create([
            'name'  =>$validateData['name'],
            'lname' =>$validateData['lname'],
            'email' =>$validateData['email'],
            'phone' =>$validateData['phone'],
            'password' =>Hash::make($request['password']),
        ]);
                return view('dashboard');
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

}
