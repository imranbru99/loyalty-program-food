<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyProgramFoodParty extends Model
{
    protected $table = 'b0098_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'house_account', 'tax_amount', 'sequence_no'];

    protected $casts = ['house_account' => 'boolean', 'tax_amount' => 'decimal:2'];
}
