<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function __construct(public AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showLogin()
    {
        return view('auth.admin-login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $this->authService->register($request->all());
        return redirect('/login')->with('success', 'Verify email first');
    }

    public function login(Request $request)
    {
        [$success, $result] = app(AuthService::class)
            ->login($request->only('email', 'password'));

        if (!$success) {
            return back()->withErrors(['email' => $result]);
        }

        $user = $result;

        // ❌ remove old intended redirect
        $request->session()->forget('url.intended');

        if ($user->isAdminPanel()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect('admin/login');
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('admin.login');
    }
}