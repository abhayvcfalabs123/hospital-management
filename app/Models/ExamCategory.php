<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamCategory extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    public function examType()
    {
        return $this->hasMany(ExamTypes::class,'exam_category_id','id');
    }
}
