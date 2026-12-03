<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyTransportReviewRecord extends Model
{
    protected $table = 'b0475_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'owner_name', 'location_name', 'quantity_count'];

    protected $casts = ['delivered' => 'boolean'];
}
