<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyTransportReviewParty extends Model
{
    protected $table = 'b0475_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'opened_on', 'channel_name', 'external_ref'];

    protected $casts = ['credit_ok' => 'boolean', 'opened_on' => 'date'];
}
