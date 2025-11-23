<?php

namespace App\Http\Controllers;

use App\Http\Requests\LogInUserRequest;
use App\Http\Requests\RegisterNewUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class UserController extends Controller
{
   public function registerNewUser( RegisterNewUserRequest $request )
   {
     $data = $request->validated();
     $user = User::create($data);
     return response()->json(['message'=>'User registered successfully'],201);
   }
     public function logInUser(LogInUserRequest $request)
        {

            if(!Auth::attempt($request->only('phone','password')))
              {
                return response()->json(['massege'=>'invalid login details'],401);
              }
                $user = User::where('phone',$request->phone)->firstOrFail();
                $token = $user->createToken('auth_token')->plainTextToken;
                return response()->json(['message'=>'user logged in successfully','token'=>$token,'user'=>$user],200);
        }
                public function logOut(Request $request)
                {
                    $token = $request->user()->currentAccessToken();
                    if ($token instanceof PersonalAccessToken)
                    {
                        $token->delete();
                    }
                    return response()->json(['message'=>'user logged out successfully'],200);
                }}


