<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyTransportReviewCrew extends Model
{
    protected $table = 'b0475_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'active_crew', 'overtime_ok', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
