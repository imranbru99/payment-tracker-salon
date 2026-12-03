<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerSalonDiary extends Model
{
    protected $table = 'b0690_diary';

    protected $fillable = ['location_name', 'closed_flag', 'entry_body', 'next_step', 'diary_note', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_on' => 'date'];
}
