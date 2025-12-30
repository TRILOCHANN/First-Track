<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class Authcontroller extends Controller
{
    public function register(Request $request){
        $validate = Validator::make(
            $request->all(),
            [
                'name'=>'required',
                'email'=>'required|email|unique:users,email',
                'password'=>'required',
            ]
            );

            if($validate->fails()){
                return response()->json([
                    'status'=>false,
                    'message'=>$validate->errors()->all()
                ],404);
            }

            $user = User::create([
                'name'=>$request->name,
                'email'=>$request->email,
                'password'=>Hash::make($request->password)
            ]);

            return response()->json([
                'status'=> true,
                'message'=>'User Created Successfully',
                'user'=>$user,
            ],200);

    }


    public function login(Request $request){
        $validate = Validator::make(
            $request->all(),
            [
                'email'=>'required|email',
                'password'=>'required',
            ]);

            // if($validate->fails()){
            //     return response()->json([
            //         'status'=>false,
            //         'message'=>'Authentication Fail',
            //         'error'=>$validate->errors()->all()
            //     ],401);

            //     if(Auth::attmpt(['email'=>$request->email,'password'=>$request->password])){
            //             $authUser = Auth
            //             return response()->json([
            //             'status'=> true,
            //             'message'=>'User Logged Successfully',
            //             'user'=>$user,
            //         ],200);
            //     }
            // }
        }
    public function logout(Request $request){

    }

}
