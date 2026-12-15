<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipPlan extends Model
{
    protected $fillable = ['name', 'duration_days', 'schedule_time', 'price', 'description', 'features', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean', 'price' => 'decimal:2', 'features' => 'array']; }

    public function subscriptions()
    {
        return $this->hasMany(MembershipSubscription::class);
    }
}
