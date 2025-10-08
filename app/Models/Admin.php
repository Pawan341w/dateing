<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // for auth
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $guard = 'admin'; // optional for multi-auth

    protected $fillable = [
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}
