<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use App\Models\User;

class ProfileController extends Controller
{
    public function edit(Request $request): View { return view('profile.edit', ['user' => $request->user()]); }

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
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        unset($data['current_password']);

        $oldFiles = [];
        foreach (['avatar' => 'avatars', 'certificate' => 'certificates'] as $field => $directory) {
            if ($request->hasFile($field)) {
                $column = $field === 'certificate' ? 'certificate_path' : 'avatar';
                if ($user->{$column} && str_starts_with($user->{$column}, $directory.'/')) {
                    $oldFiles[] = $user->{$column};
                }
                $data[$column] = $request->file($field)->store($directory, 'public');
            }
        }

        $user->update($data);
        foreach ($oldFiles as $oldFile) {
            Storage::disk('public')->delete($oldFile);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function certificate(Request $request)
    {
        $path = $request->user()->certificate_path;
        abort_unless($path && Storage::disk('public')->exists($path), 404);

        $fileName = 'sertifikat-'.$request->user()->id.'.'.pathinfo($path, PATHINFO_EXTENSION);

        if ($request->boolean('download')) {
            return Storage::disk('public')->download($path, $fileName);
        }

        return Storage::disk('public')->response($path, $fileName, [], 'inline');
    }

    public function avatar(User $user)
    {
        $path = $user->avatar;
        abort_unless($path && str_starts_with($path, 'avatars/') && Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path);
    }
}
