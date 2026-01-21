<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'date',
        'start_time',
        'end_time',
        'is_available',
    ];

    /* ================= Relationships ================= */

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function booking()
    {
        return $this->hasOne(Booking::class);
    }
}
