<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
    public $table = 'appointments';

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
    public function doctor()
    {
        return $this->belongsTo(DoctorInfo::class, 'doctor_id', 'id');
    }
    public function specialization()
    {
            return $this->belongsTo(Category::class, 'specialization_id', 'id');
        }

        public function product()
        {
            return $this->hasOne(AppointmentProduct::class, 'appointment_id', 'id');
        }

    public function appointmentProducts()
    {
        return $this->hasMany(AppointmentProduct::class, 'appointment_id', 'id');
    }

    public function doctors() {
    return $this->belongsToMany(DoctorInfo::class, 'appointment_products', 'appointment_id', 'doctor_id');
}

}
