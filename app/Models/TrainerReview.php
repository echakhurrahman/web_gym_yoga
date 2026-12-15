<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainerReview extends Model
{
    protected $fillable = ['trainer_id', 'member_id', 'schedule_id', 'rating', 'review_text'];

    public function trainer() { return $this->belongsTo(User::class, 'trainer_id'); }
    public function member() { return $this->belongsTo(User::class, 'member_id'); }
    public function schedule() { return $this->belongsTo(Schedule::class); }
}
