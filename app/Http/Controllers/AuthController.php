<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controller;

class AuthController extends Controller
{
    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
    {
        $request->validate([
            'login' => 'required|unique:users|min:3',
            'password' => 'required|min:6|confirmed',
        ]);

        $userRole = Role::firstOrCreate(['name' => 'user']); // Берем роль 'user'

        User::create([
            'login' => $request->login,
            'password' => Hash::make($request->password),
            'role_id' => $userRole->id,
        ]);

        return redirect('/login')->with('success', 'Регистрация успешна! Теперь войдите.');
    }

    public function showLogin() { return view('auth.login'); }

    public function login(Request $request)
    {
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

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}