<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BikeRentalCash extends Model
{
    protected $table = 'b0879_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'currency_code', 'net_amount', 'tax_amount', 'method_name'];

    protected $casts = ['receipt_sent' => 'boolean', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
