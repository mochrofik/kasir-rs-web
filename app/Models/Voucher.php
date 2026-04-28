<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'insurance_id',
        'name',
        'type',
        'value',
        'max_discount',
        'start_date',
        'end_date',
    ];
}
