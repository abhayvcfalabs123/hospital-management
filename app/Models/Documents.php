<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documents extends Model
{
    use HasFactory;
    protected $table = 'documents';
    protected $guarded = [];
    public function products()
    {
        return $this->hasMany(DocumentProduct::class, 'document_id', 'id');
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
    public function documentType()
    {
        return $this->belongsTo(DocumentType::class, 'document_type', 'id');
    }
    public function documentPaymentTransactions()
    {
        return $this->hasOne(DocumentPaymentTransaction::class, 'document_id', 'id');
    }

    public function documentPayments()
    {
        return $this->hasOne(DocumentPayment::class, 'document_id', 'id');
    }
    public function insurance()
    {
        return $this->hasOne(DocumentInsurances::class, 'document_id', 'id');
    }

}
