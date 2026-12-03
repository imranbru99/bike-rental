<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BikeRentalRecord extends Model
{
    protected $table = 'b0879_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'desk_note', 'money_amount', 'handler_name'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'money_amount' => 'decimal:2'];
}
