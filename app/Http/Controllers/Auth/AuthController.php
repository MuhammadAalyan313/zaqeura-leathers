<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AuthService;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function __construct(public AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showLogin()
    {
        return view('auth.user-login');
    }

    public function showRegister()
    {
        return view('auth.user-register');
    }

        public function register(Request $request)
        {
            $user = $this->authService->register($request->all());
            Auth::login($user);
            $test = auth()->user();
               return redirect()->route('verification.notice');

        }

    public function login(Request $request)
    {
        [$success, $result] = $this->authService
            ->login($request->only('email', 'password'));

        if (!$success) {
            return back()->withErrors(['email' => $result]);
        }

        $user = $result;

        // ❌ admin ko yahan allow nahi karna
        if ($user->isAdminPanel()) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Please login from admin panel'
            ]);
        }

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
    public function emailVerify(){
        return view();
    }

}