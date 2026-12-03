<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BikeRentalSupply extends Model
{
    protected $table = 'b0879_supply';

    protected $fillable = ['contact_name', 'contract_until', 'supply_note', 'tax_number', 'last_cost', 'preferred'];

    protected $casts = ['contract_until' => 'date', 'last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
