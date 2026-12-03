<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BikeRentalCrew extends Model
{
    protected $table = 'b0879_crew';

    protected $fillable = ['phone_no', 'hours_week', 'active_crew', 'station_name', 'badge_code', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
