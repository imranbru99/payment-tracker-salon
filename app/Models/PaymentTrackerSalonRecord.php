<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerSalonRecord extends Model
{
    protected $table = 'b0690_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'reference_code', 'tax_amount', 'source_name'];

    protected $casts = ['retail_added' => 'boolean', 'tax_amount' => 'decimal:2'];
}
