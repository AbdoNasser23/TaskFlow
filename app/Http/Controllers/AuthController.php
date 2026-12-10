<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\loginRequest;
use App\Http\Requests\signupRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // showSignup , signup , showLogin , Login , logout

    public function showSignup()
    {
        return view('Auth.signup');
    }

    public function signup(signupRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            "name" =>$validated['name'],
            "email" => $validated['email'],
            "password" =>Hash::make($validated['password'])
        ]);

        Auth::login($user);

        return to_route('index');
    }

    public function showLogin()
    {
        return view('Auth.login');
    }

    public function login(loginRequest $request)
    {
        $credentials = $request->validated();

        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
        }

        return to_route('index');
    }

    public function logout()
    {
        Auth::logout();

        return to_route('welcome');
    }
}
