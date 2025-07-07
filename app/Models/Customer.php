<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $guarded = [];
    public $table = 'customers';
    public function customerAddress()
    {
        return $this->hasOne(CustomerAddress::class, 'customer_id', 'id');
    } 
    public function appointments()
{
    return $this->hasMany(Appointment::class, 'customer_id', 'id');
}
public function lastAppointment()
{
    return $this->hasOne(Appointment::class, 'customer_id', 'id')
                ->latest('appointment_date');
}
   

}
