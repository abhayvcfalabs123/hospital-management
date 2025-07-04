<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentPayment extends Model
{
    use HasFactory;
    protected $table = 'document_payments';
    protected $guarded = [];

    public function walletItem()
    {
        return $this->belongsTo(WalletItem::class, 'wallet_id', 'id');
    }
    public function paymentMode()
    {
        return $this->belongsTo(PaymentMode::class, 'payment_mode_id', 'id');
    }

}
