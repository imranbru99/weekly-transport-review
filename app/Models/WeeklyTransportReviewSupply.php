<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyTransportReviewSupply extends Model
{
    protected $table = 'b0475_supply';

    protected $fillable = ['supplier_name', 'item_name', 'last_cost', 'next_delivery', 'contract_until', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date'];
}
