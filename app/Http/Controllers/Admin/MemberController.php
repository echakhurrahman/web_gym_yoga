<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        return view('admin.members.index', [
            'members' => User::where('role', 'member')->withCount('bookings')->latest()->paginate(10),
        ]);
    }

    public function update(Request $request, User $member): RedirectResponse
    {
        abort_unless($member->isMember(), 404);

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $member->update($validated);

        return back()->with('success', 'Status member berhasil diperbarui.');
    }
}
