<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function attendance(Request $request, Schedule $schedule, Booking $booking): RedirectResponse
    {
        abort_unless((int) $schedule->trainer_id === (int) $request->user()->id, 403);
        abort_unless($booking->schedule_id === $schedule->id && $booking->status === 'confirmed', 404);

        $data = $request->validate([
            'attendance_status' => ['required', 'in:present,absent,excused'],
        ]);

        $booking->update($data);

        return back()->with('success', 'Kehadiran peserta berhasil diperbarui.');
    }

    public function updateNotes(Request $request, Schedule $schedule): RedirectResponse
    {
        abort_unless((int) $schedule->trainer_id === (int) $request->user()->id, 403);

        $data = $request->validate([
            'session_focus' => ['nullable', 'string', 'max:5000'],
            'equipment_required' => ['nullable', 'string', 'max:3000'],
        ]);

        $schedule->update($data);

        return back()->with('success', 'Catatan kelas berhasil disimpan.');
    }
}
