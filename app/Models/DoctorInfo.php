<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorInfo extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];
    protected $dates = ['deleted_at'];
    public $table = 'doctor_info';

    public function services()
    {
        return $this->hasMany(DoctorService::class, 'doctor_id', 'id');
    }
    public function appointments()
    {
        return $this->hasMany(Appointment::class,'doctor_id','id');
    }
    public function appointmentProducts()
    {
        return $this->hasMany(AppointmentProduct::class, 'doctor_id', 'id');
    }
}
