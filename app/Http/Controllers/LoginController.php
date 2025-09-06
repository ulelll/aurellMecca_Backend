<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index(Request $request)
    {
        $credentials = $request->only('email', 'password');
        config(['jwt.ttl' => 60]);

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = Auth::user();

        // check active
        if ($user->status !== 'active') {
            return response()->json(['error' => 'Akun ini telah dinonaktifkan'], 403);
        }

        $user->last_login_at = now();
        $user->save();

        return response()->json([
            'token' => $token,
            'expires_in' => 3600,
            'token_type' => 'bearer'
        ]);
    }
}
