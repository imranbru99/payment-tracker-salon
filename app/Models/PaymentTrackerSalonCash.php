<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerSalonCash extends Model
{
    protected $table = 'b0690_cash';

    protected $fillable = ['payer_name', 'due_on', 'tax_amount', 'money_state', 'approved_flag', 'money_note'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
