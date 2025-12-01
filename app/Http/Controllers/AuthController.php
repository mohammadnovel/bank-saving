<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * User login
     * 
     * Authenticate user and return access token for API requests.
     * 
     * @group Authentication
     * @unauthenticated
     * 
     * @bodyParam email string required User's email address. Example: admin@bank.com
     * @bodyParam password string required User's password. Example: password
     * 
     * @response 200 scenario="Success" {
     *   "access_token": "1|abcdefghijklmnopqrstuvwxyz",
     *   "token_type": "Bearer",
     *   "user": {
     *     "id": 1,
     *     "name": "Admin User",
     *     "email": "admin@bank.com"
     *   }
     * }
     * 
     * @response 401 scenario="Invalid credentials" {
     *   "message": "Invalid login details"
     * }
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user
            ]);
        }

        return response()->json(['message' => 'Invalid login details'], 401);
    }
}
