<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class TrainerController extends Controller
{
    public function index(): View
    {
        return view('admin.trainers.index', [
            'trainers' => User::where('role', 'trainer')->withCount('schedules')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.trainers.form', ['trainer' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'in:images/yogacwe.jpeg,images/yogacwo.jpeg'],
            'password' => ['required', Password::min(8)],
        ]);

        User::create([
            ...$validated,
            'password' => Hash::make($validated['password']),
            'role' => 'trainer',
        ]);

        return redirect()->route('admin.trainers.index')->with('success', 'Instruktur berhasil ditambahkan.');
    }

    public function edit(User $trainer): View
    {
        abort_unless($trainer->isTrainer(), 404);

        return view('admin.trainers.form', ['trainer' => $trainer]);
    }

    public function update(Request $request, User $trainer): RedirectResponse
    {
        abort_unless($trainer->isTrainer(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$trainer->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'in:images/yogacwe.jpeg,images/yogacwo.jpeg'],
            'password' => ['nullable', Password::min(8)],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $trainer->update($validated);

        return redirect()->route('admin.trainers.index')->with('success', 'Instruktur berhasil diperbarui.');
    }

    public function destroy(User $trainer): RedirectResponse
    {
        abort_unless($trainer->isTrainer(), 404);
        $trainer->update(['is_active' => false]);

        return back()->with('success', 'Akun instruktur dinonaktifkan. Data dan relasinya tetap tersimpan.');
    }
}
