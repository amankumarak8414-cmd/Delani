<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showSignup()
    {
        return view('frontend.auth.signup');
    }

    public function signupSubmit(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'mobile' => 'required|digits:10|unique:users,mobile',
            'password' => 'required|confirmed|min:6'
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->mobile = $request->mobile;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();


        Auth::login($user);

        return redirect()->route('home.index')->with('success', 'Account created successfully!');
    }

    public function showLoginForm()
    {
        return view('frontend.auth.login');
    }

    public function loginSubmit(Request $request)
    {
        // Validation
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);


        $loginType = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';

        if (Auth::attempt([$loginType => $request->email, 'password' => $request->password])) {
            return redirect()->route('home.index')->with('success', 'Logged in successfully!');
        } else {
            return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
        }
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Flash message for SweetAlert
        return redirect()->route('login')->with('logout_success', true);
    }
}
