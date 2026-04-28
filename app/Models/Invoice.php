<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'patient_name',
        'user_id',
        'insurance_id',
        'voucher_id',
        'voucher_name',
        'total_before_discount',
        'discount_amount',
        'total_after_discount',
        'status',
    ];

    public function details()
    {
        return $this->hasMany(InvoiceDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
