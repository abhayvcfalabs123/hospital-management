<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $table = 'categories';
    public $timestamps = false;
     protected $fillable = [
        'name',
        'parent_id',
        'user_id',
        'company_id',
        'status',
        'is_deleted',
        'created_at',
        'modified_at',
    ];
 // Each category may have one parent
    public function parent() {
        return $this->belongsToOne(Category::class, 'parent_id');
    }

    // Each category may have multiple children
    public function children() {
        return $this->hasMany(Category::class, 'parent_id');
    }
}
