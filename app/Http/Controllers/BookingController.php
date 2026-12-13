<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'category' => ['nullable', 'in:Yoga,Gym'],
            'date' => ['nullable', 'date'],
        ]);

        $schedules = Schedule::with(['gymClass', 'trainer'])
            ->withCount('confirmedBookings')
            ->where('starts_at', '>=', now())
            ->where('status', 'scheduled')
            ->when($validated['category'] ?? null, function ($query, $category) {
                $query->whereHas('gymClass', fn ($classQuery) => $classQuery->where('category', $category));
            })
            ->when($validated['date'] ?? null, function ($query, $date) {
                $query->whereDate('starts_at', $date);
            })
            ->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString();

        return view('member.schedule', [
            'schedules' => $schedules,
            'bookedIds' => $request->user()->bookings()->where('status', 'confirmed')->pluck('schedule_id'),
            'filters' => $validated,
        ]);
    }

    public function history(Request $request): View
    {
        return view('member.history', [
            'bookings' => $request->user()->bookings()
                ->with(['schedule.gymClass', 'schedule.trainer'])
                ->latest('booked_at')
                ->paginate(10),
        ]);
    }

    public function store(Request $request, Schedule $schedule): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($schedule, $user): void {
            $schedule = Schedule::whereKey($schedule->id)->lockForUpdate()->firstOrFail();

            if ($schedule->status !== 'scheduled' || $schedule->starts_at->isPast()) {
                throw ValidationException::withMessages(['booking' => 'Kelas ini tidak tersedia untuk dibooking.']);
            }

            $existingBooking = Booking::where('schedule_id', $schedule->id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if ($existingBooking?->status === 'confirmed') {
                throw ValidationException::withMessages(['booking' => 'Anda sudah membooking kelas ini.']);
            }

            if ($schedule->available_slots < 1) {
                throw ValidationException::withMessages(['booking' => 'Kapasitas kelas sudah penuh.']);
            }

            if ($existingBooking) {
                $existingBooking->update([
                    'status' => 'confirmed',
                    'booked_at' => now(),
                ]);
            } else {
                Booking::create([
                    'user_id' => $user->id,
                    'schedule_id' => $schedule->id,
                    'status' => 'confirmed',
                    'booked_at' => now(),
                ]);
            }
        });

        return redirect()->route('member.history')->with('success', 'Booking berhasil. Sampai jumpa di kelas!');
    }

    public function destroy(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless($booking->status === 'confirmed', 403);

        DB::transaction(function () use ($booking): void {
            $schedule = $booking->schedule()->lockForUpdate()->firstOrFail();

            if ($schedule->starts_at->isPast() || $schedule->starts_at->isToday()) {
                throw ValidationException::withMessages([
                    'booking' => 'Booking tidak dapat dibatalkan karena kelas sudah dimulai atau berlangsung hari ini.',
                ]);
            }

            $booking->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
