<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyTransportReviewCash extends Model
{
    protected $table = 'b0475_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'net_amount', 'method_name', 'money_note'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2'];
}
