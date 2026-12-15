<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainerProfile extends Model
{
    protected $fillable = ['user_id', 'specialization', 'experience_years', 'certification', 'bio', 'availability_status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
