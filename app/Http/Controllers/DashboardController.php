<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\GymClass;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return view('dashboards.admin', [
                'stats' => [
                    'members' => User::where('role', 'member')->count(),
                    'trainers' => User::where('role', 'trainer')->count(),
                    'classes' => GymClass::where('is_active', true)->count(),
                    'bookings' => Booking::where('status', 'confirmed')->count(),
                ],
                'upcomingSchedules' => Schedule::with(['gymClass', 'trainer'])
                    ->where('starts_at', '>=', now())
                    ->orderBy('starts_at')
                    ->take(5)
                    ->get(),
            ]);
        }

        if ($user->isTrainer()) {
            $reviews = $user->trainerReviews()->with(['member', 'schedule.gymClass'])->latest()->paginate(8, ['*'], 'reviews');

            return view('dashboards.trainer', [
                'schedules' => Schedule::with(['gymClass', 'confirmedBookings.user'])
                    ->where('trainer_id', $user->id)
                    ->orderByDesc('starts_at')
                    ->paginate(8, ['*'], 'schedules'),
                'averageRating' => $user->trainerReviews()->avg('rating'),
                'reviews' => $reviews,
            ]);
        }

        return view('dashboards.member', [
            'schedules' => Schedule::with(['gymClass', 'trainer'])
                ->withCount(['confirmedBookings'])
                ->where('starts_at', '>=', now())
                ->where('status', 'scheduled')
                ->orderBy('starts_at')
                ->take(6)
                ->get(),
            'bookings' => $user->bookings()->with(['schedule.gymClass', 'schedule.trainer'])
                ->latest('booked_at')
                ->take(5)
                ->get(),
        ]);
    }
}
