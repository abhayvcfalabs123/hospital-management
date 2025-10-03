<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentProduct extends Model
{
    use HasFactory;
    protected $table = 'document_products';
    protected $guarded = [];

    public function  doctor()
    {
        return $this->belongsTo(DoctorInfo::class, 'doctor_id', 'id');
    }
    public function service()
    {
        return $this->belongsTo(DoctorService::class, 'service_id', 'id');
    }
    public function examType()
{
    return $this->belongsTo(ExamTypes::class, 'exam_type_id', 'id');
}

}
