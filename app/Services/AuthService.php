<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;

class AuthService
{
    public function register($data){
        $user = User::firstOrCreate([ 
            'name' => $data['name'], 
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'status' => 1
        ]);

         event(new Registered($user));

        return $user;
    }

public function login($data)
{
    $credentials = [
        'email' => $data['email'],
        'password' => $data['password']
    ];

    if (!auth()->attempt($credentials)) {
        return [false, 'Invalid credentials'];
    }

    $user = auth()->user();

    if (!$user->hasVerifiedEmail()) {
        auth()->logout();
        return [false, 'Email not verified'];
    }

    return [true, $user];
}


}