<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointmentProduct extends Model
{
    use HasFactory;
    protected $table = 'appointment_products';
    protected $guarded = ['id'];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'appointment_id', 'id');
    }

    public function report()
    {
        return $this->hasOne(Report::class, 'appointment_product_id', 'id');
    }

    public function doctor()
    {
        return $this->belongsTo(DoctorInfo::class, 'doctor_id', 'id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
