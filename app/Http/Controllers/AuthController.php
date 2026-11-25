<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister() { return view('auth.register'); }

        public function register(Request $request)
    {
        $request->validate([
            'login' => 'required|unique:users|max:255',
            'password' => 'required|min:6|confirmed', 
        ]);
        
        $role = \App\Models\Role::where('name', 'Журналист')->first();

        User::create([
            'login' => $request->login,
            'password' => Hash::make($request->password),
            'role_id' => $role->id, 
        ]);

        return redirect('/login')->with('success', 'Регистрация прошла успешно! Теперь войдите.');
    }

    public function showLogin() { return view('auth.login'); }

    public function login(Request $request) {
        $credentials = $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль']);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}