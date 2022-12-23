<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Specialization extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = ['specialization'];

/**

     * The attributes that should be mutated to dates.

     *

     * @var array

     */

    protected $dates = ['deleted_at'];

    public function toSearchableArray()
    {
        return [
            'specialization' => $this->specialization
        ];
    }


}
