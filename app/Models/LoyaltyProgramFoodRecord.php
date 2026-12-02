<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyProgramFoodRecord extends Model
{
    protected $table = 'b0098_record';

    protected $fillable = ['member_code', 'points_balance', 'tier_name', 'reward_ready', 'opened_on', 'due_on'];

    protected $casts = ['reward_ready' => 'boolean', 'opened_on' => 'date', 'due_on' => 'date'];
}
