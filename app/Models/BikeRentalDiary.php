<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BikeRentalDiary extends Model
{
    protected $table = 'b0879_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'public_flag', 'follow_up_on', 'closed_flag', 'entry_body'];

    protected $casts = ['public_flag' => 'boolean', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
