<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use App\Models\MembershipSubscription;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MemberSubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        return $this->catalog($request);
    }

    public function catalog(Request $request): View
    {
        $member = $request->user()?->isMember() ? $request->user() : null;
        if ($member) {
            $member->membershipSubscriptions()->where('status', 'active')->where('ends_at', '<=', now())->update(['status' => 'expired']);
        }

        return view('plans.index', [
            'plans' => MembershipPlan::where('is_active', true)->orderBy('price')->get(),
            'subscriptions' => $member?->membershipSubscriptions()->with('plan')->latest('applied_at')->paginate(10),
            'hasPendingOrActive' => $member ? $member->membershipSubscriptions()->where(fn ($query) => $query->where('status', 'pending')->orWhere(fn ($current) => $current->current()))->exists() : false,
        ]);
    }

    public function apply(Request $request, MembershipPlan $plan): RedirectResponse
    {
        abort_unless($plan->is_active, 404);
        $member = $request->user();

        DB::transaction(function () use ($member, $plan): void {
            User::whereKey($member->id)->lockForUpdate()->firstOrFail();
            $member->membershipSubscriptions()->where('status', 'active')->where('ends_at', '<=', now())->update(['status' => 'expired']);
            $hasOpenSubscription = $member->membershipSubscriptions()
                ->where(fn ($query) => $query->where('status', 'pending')->orWhere(fn ($current) => $current->current()))
                ->lockForUpdate()
                ->exists();

            if ($hasOpenSubscription) {
                throw ValidationException::withMessages(['subscription' => 'Anda sudah memiliki pengajuan atau langganan aktif.']);
            }

            $member->membershipSubscriptions()->create([
                'membership_plan_id' => $plan->id,
                'status' => 'pending',
                'applied_at' => now(),
            ]);
        });

        return redirect()->route('member.subscriptions.index')->with('success', 'Pengajuan paket berhasil dikirim dan menunggu konfirmasi admin.');
    }
}
