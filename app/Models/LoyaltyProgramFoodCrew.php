<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyProgramFoodCrew extends Model
{
    protected $table = 'b0098_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'hours_week', 'station_name', 'overtime_ok', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
