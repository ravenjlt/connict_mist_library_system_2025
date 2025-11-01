<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use DB;


class AuthController extends Controller
{
    function login(Request $request){
        $validator = Validator::make($request->all(), [           
            'email' => 'required',
            'password' => 'required',                                         
        ]);

        if($validator->fails()){
            $response = [
                'message' => 'Username/Password Incorrect!', 
                'error' => $validator->messages()              
            ];
            return response($response, 201);       
        }

        if (Auth::guard()->attempt($request->only('email', 'password'))) {          
            $user = Auth::user();   
            $token = $user->createToken('my-app-token')->plainTextToken;        
         
            return response()->json([
                'user'=>$user,
                'token'=>$token
            ], 201);
        }

        return response()->json(['error' => 'Invalid credentials']);


    }
}
