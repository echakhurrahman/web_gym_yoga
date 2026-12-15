<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'gym_class_id',
        'trainer_id',
        'starts_at',
        'ends_at',
        'location',
        'capacity',
        'status',
        'session_focus',
        'equipment_required',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function gymClass()
    {
        return $this->belongsTo(GymClass::class);
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function confirmedBookings()
    {
        return $this->hasMany(Booking::class)->where('status', 'confirmed');
    }

    public function getAvailableSlotsAttribute(): int
    {
        return max(0, $this->capacity - $this->confirmedBookings()->count());
    }
}
