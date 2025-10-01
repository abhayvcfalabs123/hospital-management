<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
class CustomerAddress extends Model
{
    use HasFactory;
    protected $guarded = [];
    public $table = 'customer_address';
    protected function state(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value !== null ? strtoupper($value) : null
        );
    }
}
