<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamTypes extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    public function examCategory()
    {
        return $this->belongsTo(ExamCategory::class, 'exam_category_id', 'id');
    }
    public function materials()
    {
        return $this->belongsToMany(Material::class, 'exam_type_materials', 'exam_type_id', 'material_id');
    }
}
