<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerSalonParty extends Model
{
    protected $table = 'b0690_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'tax_amount', 'approved_flag', 'sequence_no'];

    protected $casts = ['tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
