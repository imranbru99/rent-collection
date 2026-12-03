<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentCollectionParty extends Model
{
    protected $table = 'b0403_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'due_on', 'priority_band', 'external_ref'];

    protected $casts = ['since_on' => 'date', 'due_on' => 'date'];
}
