<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;


class UserAuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user.login')->with('success', 'Account created successfully!');
    }

    public function login(LoginRequest $request)
    {
        try {

            if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {
               
                return redirect()->route('admin.products.index')->with('success', 'Logged in as Admin!');
            }

            if (Auth::attempt($request->only('email', 'password'))) {
                return redirect()->route('user.home')->with('success', 'Logged in successfully!');
            }
        } catch (\Exception $e) {
            dd($e->getMessage());
            return back()->with('error', 'An error occurred. Please try again.');
        }
    }
}
