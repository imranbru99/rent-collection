<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentCollectionRecord extends Model
{
    protected $table = 'b0403_record';

    protected $fillable = ['property_code', 'address_line', 'agent_name', 'opened_on', 'due_on', 'sequence_no'];

    protected $casts = ['opened_on' => 'date', 'due_on' => 'date'];
}
