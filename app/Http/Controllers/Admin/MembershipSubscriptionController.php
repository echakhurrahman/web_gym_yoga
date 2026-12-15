<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipSubscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MembershipSubscriptionController extends Controller
{
    public function index(): View
    {
        MembershipSubscription::where('status', 'active')->where('ends_at', '<=', now())->update(['status' => 'expired']);

        return view('admin.subscriptions.index', [
            'subscriptions' => MembershipSubscription::with(['member', 'plan'])->latest('applied_at')->paginate(15),
        ]);
    }

    public function updateStatus(Request $request, MembershipSubscription $subscription): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:active,rejected']]);

        DB::transaction(function () use ($subscription, $data): void {
            $subscription->refresh();
            if ($subscription->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Hanya pengajuan yang menunggu yang dapat diproses.']);
            }

            if ($data['status'] === 'active') {
                User::whereKey($subscription->member_id)->lockForUpdate()->firstOrFail();
                $hasCurrent = MembershipSubscription::where('member_id', $subscription->member_id)
                    ->where('id', '!=', $subscription->id)->current()->exists();
                if ($hasCurrent) {
                    throw ValidationException::withMessages(['status' => 'Member masih memiliki langganan aktif.']);
                }

                $startsAt = now();
                $subscription->update([
                    'status' => 'active',
                    'starts_at' => $startsAt,
                    'ends_at' => $startsAt->copy()->addDays($subscription->plan->duration_days),
                ]);
                return;
            }

            $subscription->update(['status' => 'rejected']);
        });

        return back()->with('success', 'Status pengajuan langganan berhasil diperbarui.');
    }
}
