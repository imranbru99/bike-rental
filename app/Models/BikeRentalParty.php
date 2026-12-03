<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BikeRentalParty extends Model
{
    protected $table = 'b0879_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'open_balance', 'opened_on', 'window_start'];

    protected $casts = ['open_balance' => 'decimal:2', 'opened_on' => 'date', 'window_start' => 'datetime'];
}
