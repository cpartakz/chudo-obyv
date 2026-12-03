<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $roleName)
    {
        if (!Auth::check()) {
            abort(403, 'У вас нет доступа.');
        }

        $userRole = Auth::user()->role->name;

        // Админ имеет доступ ко всему
        if ($userRole === 'admin') {
            return $next($request);
        }

        // Менеджер имеет доступ только к разделу менеджера
        if ($userRole === 'manager' && $roleName === 'manager') {
            return $next($request);
        }

        // Если роль не совпадает — отказ
        if ($userRole !== $roleName) {
            abort(403, 'У вас нет доступа к этой странице.');
        }

        return $next($request);
    }
}