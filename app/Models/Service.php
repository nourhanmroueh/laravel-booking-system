<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'duration_minutes',
        'price',
        'is_active',
    ];

    /* ================= Relationships ================= */

    public function staff()
    {
        return $this->belongsToMany(
            Staff::class,
            'service_staff',
            'service_id',
            'staff_id'
        );
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
