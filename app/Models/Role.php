<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['name'];

    // У одной роли может быть много пользователей
    public function users()
    {
        return $this->hasMany(User::class);
    }
}