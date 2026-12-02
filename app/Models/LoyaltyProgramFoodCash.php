<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyProgramFoodCash extends Model
{
    protected $table = 'b0098_cash';

    protected $fillable = ['money_title', 'due_on', 'tax_amount', 'paid_amount', 'currency_code', 'late_fee'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
