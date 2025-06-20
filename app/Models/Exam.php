<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $guarded = ['id'];



    public function examTypes()
    {
        return $this->belongsToMany(ExamTypes::class, 'exam_exam_type', 'exam_id', 'exam_type_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
      public function doctor()
    {
        return $this->belongsTo(DoctorInfo::class,'requesting_doctor_id','id');
    }
    public function examCategory()
    {
        return $this->belongsTo(ExamCategory::class);
    }
}
