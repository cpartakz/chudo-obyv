<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Поля, разрешённые для массового заполнения.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'login',
        'name',
        'email',
        'phone',
        'address',
        'password',
        'role_id',
    ];

    /**
     * Поля, скрытые при сериализации.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Связь: пользователь принадлежит одной роли.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Связь: у пользователя может быть много статей.
     */
    public function texts()
    {
        return $this->hasMany(Text::class);
    }

    /**
     * Связь: у пользователя может быть много броней.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Связь: у пользователя может быть много заказов.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}