<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamTypeMaterial extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table='exam_type_materials';
}
