<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MembershipPlanController extends Controller
{
    public function index(): View { return view('admin.plans.index', ['plans' => MembershipPlan::latest()->paginate(10)]); }
    public function create(): View { return view('admin.plans.form', ['plan' => new MembershipPlan]); }
    public function store(Request $request): RedirectResponse { MembershipPlan::create($this->validated($request)); return redirect()->route('admin.plans.index')->with('success', 'Paket berhasil ditambahkan.'); }
    public function edit(MembershipPlan $plan): View { return view('admin.plans.form', compact('plan')); }
    public function update(Request $request, MembershipPlan $plan): RedirectResponse { $plan->update($this->validated($request)); return redirect()->route('admin.plans.index')->with('success', 'Paket berhasil diperbarui.'); }
    public function destroy(MembershipPlan $plan): RedirectResponse { $plan->update(['is_active' => false]); return back()->with('success', 'Paket dinonaktifkan. Riwayat langganan tetap tersimpan.'); }
    private function validated(Request $request): array
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255'], 'duration_days' => ['required', 'integer', 'min:1', 'max:3650'], 'schedule_time' => ['required', 'date_format:H:i'], 'price' => ['required', 'numeric', 'min:0', 'max:9999999999'], 'description' => ['nullable', 'string', 'max:2000'], 'features_text' => ['nullable', 'string', 'max:5000'], 'is_active' => ['required', 'boolean']]);
        $data['features'] = collect(preg_split('/\\r\\n|\\r|\\n/', $data['features_text'] ?? ''))->map(fn ($feature) => trim($feature))->filter()->values()->all();
        unset($data['features_text']);

        return $data;
    }
}
