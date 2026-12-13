<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GymClass;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GymClassController extends Controller
{
    public function index(): View
    {
        return view('admin.classes.index', [
            'classes' => GymClass::withCount('schedules')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.classes.form', ['gymClass' => new GymClass()]);
    }

    public function store(Request $request): RedirectResponse
    {
        GymClass::create($this->validated($request));

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(GymClass $class): View
    {
        return view('admin.classes.form', ['gymClass' => $class]);
    }

    public function update(Request $request, GymClass $class): RedirectResponse
    {
        $class->update($this->validated($request));

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(GymClass $class): RedirectResponse
    {
        $class->delete();

        return back()->with('success', 'Kelas berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Yoga,Gym'],
            'level' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
            'duration' => ['required', 'integer', 'min:15', 'max:240'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
