<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentCollectionSupply extends Model
{
    protected $table = 'b0403_supply';

    protected $fillable = ['contact_name', 'min_order', 'quality_ok', 'currency_code', 'last_cost', 'next_delivery'];

    protected $casts = ['quality_ok' => 'boolean', 'last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}
