<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required','email'],
            'password' => ['required']
        ]);

        $user = User::where(
            'email',
            $request->email
        )->first();

        if (
            !$user ||
            !Hash::check(
                $request->password,
                $user->password
            )
        ) {
            return ApiResponse::error(
                'Invalid credentials',
                401
            );
        }

        $token = $user
            ->createToken('auth-token')
            ->plainTextToken;

        return ApiResponse::success([
            'token' => $token,
            'user' => $user
        ], 'Login successful');
    }

    public function logout(Request $request)
    {
        $request
            ->user()
            ->currentAccessToken()
            ->delete();

        return ApiResponse::success(
            null,
            'Logged out'
        );
    }
}
