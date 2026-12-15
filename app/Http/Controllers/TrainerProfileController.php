<?php

namespace App\Http\Controllers;

use App\Models\TrainerProfile;
use App\Models\TrainerReview;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TrainerProfileController extends Controller
{
    public function index(): View
    {
        return view('trainers.index', ['trainers' => User::where('role', 'trainer')->where('is_active', true)->with('trainerProfile')->withAvg('trainerReviews', 'rating')->latest()->paginate(12)]);
    }

    public function show(User $trainer, Request $request): View
    {
        abort_unless($trainer->isTrainer() && $trainer->is_active, 404);
        $trainer->load(['trainerProfile', 'trainerReviews.member', 'trainerReviews.schedule.gymClass']);
        $member = $request->user();
        $eligibleSchedules = $member?->isMember()
            ? Booking::with('schedule.gymClass')->where('user_id', $member->id)->where('status', 'confirmed')
                ->whereHas('schedule', fn ($query) => $query->where('trainer_id', $trainer->id))
                ->latest('booked_at')->get()->pluck('schedule')->filter()->unique('id')->values()
            : collect();

        return view('trainers.show', [
            'trainer' => $trainer,
            'myReview' => $member?->reviewsWritten()->where('trainer_id', $trainer->id)->first(),
            'eligibleSchedules' => $eligibleSchedules,
        ]);
    }

    public function edit(Request $request): View
    {
        return view('trainer.profile', ['profile' => $request->user()->trainerProfile ?? new TrainerProfile]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'certificate' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'current_password' => ['required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'specialization' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:80'],
            'certification' => ['nullable', 'string', 'max:1000'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'availability_status' => ['required', 'in:available,full,leave'],
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        unset($data['current_password']);

        $userData = array_intersect_key($data, array_flip(['name', 'email', 'phone', 'password']));
        $profileData = array_intersect_key($data, array_flip(['specialization', 'experience_years', 'certification', 'bio', 'availability_status']));
        $oldFiles = [];
        foreach (['avatar' => 'avatars', 'certificate' => 'certificates'] as $field => $directory) {
            if ($request->hasFile($field)) {
                $column = $field === 'certificate' ? 'certificate_path' : 'avatar';
                if ($user->{$column} && str_starts_with($user->{$column}, $directory.'/')) {
                    $oldFiles[] = $user->{$column};
                }
                $userData[$column] = $request->file($field)->store($directory, 'public');
            }
        }

        $user->update($userData);
        $user->trainerProfile()->updateOrCreate([], $profileData);
        foreach ($oldFiles as $oldFile) {
            Storage::disk('public')->delete($oldFile);
        }

        return back()->with('success', 'Profil instruktur berhasil diperbarui.');
    }

    public function review(Request $request, User $trainer): RedirectResponse
    {
        abort_unless($trainer->isTrainer() && $trainer->is_active, 404);
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'review_text' => ['nullable', 'string', 'max:2000'],
            'schedule_id' => ['nullable', 'integer', 'exists:schedules,id'],
        ]);

        if (! empty($data['schedule_id'])) {
            $eligibleBooking = Booking::where('user_id', $request->user()->id)
                ->where('schedule_id', $data['schedule_id'])
                ->where('status', 'confirmed')
                ->whereHas('schedule', fn ($query) => $query->where('trainer_id', $trainer->id))
                ->exists();

            if (! $eligibleBooking) {
                throw ValidationException::withMessages(['schedule_id' => 'Pilih kelas trainer yang pernah Anda booking.']);
            }
        }

        TrainerReview::updateOrCreate(['trainer_id' => $trainer->id, 'member_id' => $request->user()->id], $data);
        return back()->with('success', 'Ulasan Anda berhasil disimpan.');
    }
}
