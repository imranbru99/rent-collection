<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentCollectionCrew extends Model
{
    protected $table = 'b0403_crew';

    protected $fillable = ['phone_no', 'hired_on', 'station_name', 'skill_name', 'review_on', 'emergency_name'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
