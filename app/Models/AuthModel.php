<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\AuthModel as Authenticatable;

class AuthModel extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'auth';
    protected $guarded = [];

}
