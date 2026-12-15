<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'schedule_id',
        'status',
        'booked_at',
        'attendance_status',
    ];

    protected function casts(): array
    {
        return ['booked_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function getDisplayStatusAttribute(): string
    {
        if ($this->status === 'confirmed' && $this->schedule?->ends_at?->isPast()) {
            return 'completed';
        }

        return $this->status;
    }
}
