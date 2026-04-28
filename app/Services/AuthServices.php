<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthServices
{
    public function attemptLogin($username, $password)
    {

        $user = User::where('username', $username)->first();
        if ($user == null) {
            throw ValidationException::withMessages([
                'username' => ['Username tidak terdaftar pada sistem']
            ]);
        }

        if (!Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'password' => ['Username atau passwor salah']
            ]);
        }
        Auth::login($user);
        request()->session()->regenerate();
        return route('dashboard');
    }
}
