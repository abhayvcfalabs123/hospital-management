<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentInsurances extends Model
{
    use HasFactory;
    protected $table = 'cml_document_insurances';
    protected $guarded = [];

    public function insuranceType()
    {
        return $this->belongsTo(Insurance::class, 'insurance_id', 'id');
    }

}
