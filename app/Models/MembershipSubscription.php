<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipSubscription extends Model
{
    protected $fillable = ['member_id', 'membership_plan_id', 'status', 'applied_at', 'starts_at', 'ends_at'];

    protected function casts(): array
    {
        return ['applied_at' => 'datetime', 'starts_at' => 'datetime', 'ends_at' => 'datetime'];
    }

    public function member() { return $this->belongsTo(User::class, 'member_id'); }
    public function plan() { return $this->belongsTo(MembershipPlan::class, 'membership_plan_id'); }
    public function scopeCurrent($query) { return $query->where('status', 'active')->where('ends_at', '>', now()); }
}
