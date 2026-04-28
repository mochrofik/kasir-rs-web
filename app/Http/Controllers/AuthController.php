<?php

namespace App\Http\Controllers;

use App\Services\AuthServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

    protected $authService; 

    public function __construct(AuthServices $authService)
    {
        $this->authService = $authService;
    }

    public function login(){
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function postLogin(Request $request){

        $validation = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required'
        ]);

        if($validation->fails()){
            return back()->with('error', 'Username atau Password harus diisi');
        }

        try {
           $path = $this->authService->attemptLogin(
                $request->username,
                $request->password
            );

        return redirect()->intended($path);

        } catch (\Throwable $th) {
            Log::error($th);
            return back()->with('error', 'Teradi kesalahan pada sistem');

        }

    }

    public function logout(){
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
