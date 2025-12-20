<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // 01. VALIDATE the request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        //dd('here', $request->email, $request->password);
        
        // 02. ATTEMPT to authenticate the user
        $user = User::where('email', $request->email)->first();
        
        // dd("user", $user->email);
        // 03. CHECK credentials
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Log successful login
        \Log::info('User logged in', ['user_id' => $user->id, 'email' => $user->email]);

        // 04. CREATE API token for the user
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token
        ]);

    }
}
