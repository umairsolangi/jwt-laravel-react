<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request){
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' =>$request->password,
            'role' => 'user'
        ]);

        return response()->json([
            'message' => 'User Registerd Successfully'
        ]);

    }


    public function login(Request $request){
        $credientials = $request->only('email','password');

        if(!$token=auth()->attempt($credientials)){
            return response()->json([
                'error' => 'invalid Credientals'
            ],401);
        }

        return response()->json([
            'token' => $token
        ]);
    }


  public function profile(){
    $user = auth('api')->user(); 
    return response()->json($user);
}

}
