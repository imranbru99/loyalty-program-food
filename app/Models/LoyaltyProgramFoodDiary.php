<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyProgramFoodDiary extends Model
{
    protected $table = 'b0098_diary';

    protected $fillable = ['entry_title', 'location_name', 'follow_up_on', 'witness_name', 'minutes_spent', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date'];
}
