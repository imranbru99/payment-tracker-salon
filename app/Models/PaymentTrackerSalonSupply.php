<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerSalonSupply extends Model
{
    protected $table = 'b0690_supply';

    protected $fillable = ['item_name', 'last_cost', 'lead_days', 'next_delivery', 'min_order', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
