<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerSalonCrew extends Model
{
    protected $table = 'b0690_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'active_crew', 'station_name', 'overtime_ok', 'badge_code'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
