<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthenticationController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8']
        ]);

        if (Auth::attempt($credentials)) {
            $user = User::where('email', $request->input('email'))->first();
            return [
                'user' => $user,
                'token' => $user->createToken('api-token')->plainTextToken
            ];
        }
        return 'Invalid credentials';
    }
}
