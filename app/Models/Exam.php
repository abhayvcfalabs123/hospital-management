<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = ['id'];



    public function examTypes()
    {
        // return $this->belongsToMany(ExamTypes::class, 'exam_exam_type', 'exam_id', 'exam_type_id');
        return $this->belongsToMany(ExamTypes::class, 'exam_exam_type', 'exam_id', 'exam_type_id')
        ->withPivot('material_id'); //  access $examType->pivot->material_id

    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    //   public function doctor()
    // {
    //     return $this->belongsTo(DoctorInfo::class,'requesting_doctor_id','id');
    // }
    public function examCategory()
    {
        return $this->belongsTo(ExamCategory::class);
    }
    public function examReport()
    {
        return $this->hasOne(ExamReportTask::class);
    }
}
