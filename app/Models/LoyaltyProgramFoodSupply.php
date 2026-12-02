<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyProgramFoodSupply extends Model
{
    protected $table = 'b0098_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'contact_name', 'warehouse_name', 'supply_note', 'currency_code'];

    protected $casts = [];
}
