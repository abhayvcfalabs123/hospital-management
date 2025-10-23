<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctordata extends Model
{
    use HasFactory;

    public $table='doctordata';
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'specialization'
    ];

    public $timestamps=false;
    // If your table is named differentl    // protected $table = 'doctardatas';
}
