<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function signup(Request $request){
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>bcrypt($request->password)
        ]);
        return response()->json([
            'message'=>'inscription réussie',
            'user'=>$user
        ]);
    }


    public function login(Request $request){
        $credential = $request->validate([
            'email'=>'required',
            'password'=>'required'
        ]);
        if(auth()->attempt($credential)){
            $user = auth()->user();
            $token = $user->createToken('auth-token')->plainTextToken;
            return response()->json([
                'message'=>'connexion réussie',
                'user'=>$user,
                'token'=>$token
            ]);
        }
        return response()->json([
            'message'=>'identifiant incorrect'
        ], 401);
    }
}
