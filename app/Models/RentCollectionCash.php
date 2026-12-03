<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentCollectionCash extends Model
{
    protected $table = 'b0403_cash';

    protected $fillable = ['reference_code', 'money_note', 'net_amount', 'tax_amount', 'paid_amount', 'method_name'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
