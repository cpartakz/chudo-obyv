<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Страница личного профиля
    public function show()
    {
        $user = auth()->user();
        $ordersCount = $user->orders()->count();

        return view('profile', compact('user', 'ordersCount'));
    }

    // Сохранение личных данных
    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'login' => 'required|string|min:3|max:255|unique:users,login,' . $user->id,
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update($data);

        return redirect()->route('profile.show')->with('success', 'Профиль обновлён');
    }

    // Смена пароля
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Текущий пароль указан неверно']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('profile.show')->with('success', 'Пароль изменён');
    }
}
