<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GymClass;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        return view('admin.schedules.index', [
            'schedules' => Schedule::with(['gymClass', 'trainer'])
                ->withCount('confirmedBookings')
                ->latest('starts_at')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.schedules.form', [
            'schedule' => new Schedule(),
            'classes' => GymClass::where('is_active', true)->orderBy('name')->get(),
            'trainers' => User::where('role', 'trainer')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Schedule::create($this->validated($request));

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule): View
    {
        return view('admin.schedules.form', [
            'schedule' => $schedule,
            'classes' => GymClass::where('is_active', true)->orderBy('name')->get(),
            'trainers' => User::where('role', 'trainer')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $schedule->update($this->validated($request));

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return back()->with('success', 'Jadwal berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'gym_class_id' => ['required', 'exists:gym_classes,id'],
            'trainer_id' => ['required', 'exists:users,id'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'location' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', 'in:scheduled,cancelled,completed'],
        ]);
    }
}
