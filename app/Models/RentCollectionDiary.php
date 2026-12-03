<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentCollectionDiary extends Model
{
    protected $table = 'b0403_diary';

    protected $fillable = ['location_name', 'entry_body', 'cost_impact', 'public_flag', 'next_step', 'diary_note'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
