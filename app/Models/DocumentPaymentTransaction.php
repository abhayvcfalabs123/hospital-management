<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentPaymentTransaction extends Model
{
    use HasFactory;

    protected $table = 'document_payment_transactions';
    protected $guarded = ['id'];
    public function paymentMode()
    {
        return $this->belongsTo(PaymentMode::class, 'payment_mode_id', 'id');
    }
}
