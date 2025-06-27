<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class DoctorService extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];
    protected $dates = ['deleted_at'];
    public $table = 'cml_doctor_services';


    public function specialization()
    {
        return $this->belongsTo(Category::class,'sub_specialization','id');
    }
    public function doctor()
    {
        return $this->belongsTo(DoctorInfo::class, 'doctor_id', 'id');
    }
}
