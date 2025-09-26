<?php

namespace App\Http\Controllers\CompanionApis\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterApiController extends Controller
{
    public function register(Request $request)
    {
      
        $validator = Validator::make($request->all(), [
            'type' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'forename' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

       
        $user = User::create([
            'type' => $request->type,
            'email' => $request->email,
            'forename' => $request->forename,
            'surname' => $request->surname,
            'password' => Hash::make($request->password),
        ]);

        // Issue a token for immediate login (using Sanctum)
        $token = $user->createToken('API Token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user,
            'token' => $token
        ], 201);
    }
}