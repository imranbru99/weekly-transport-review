<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyTransportReviewDiary extends Model
{
    protected $table = 'b0475_diary';

    protected $fillable = ['entry_title', 'happened_on', 'follow_up_on', 'closed_flag', 'public_flag', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
