<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $this->currentUser($request)]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $this->currentUser($request);
        $username = trim((string) $request->input('username', ''));
        $request->merge([
            'username' => preg_replace('/\s+/', '-', $username),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('users', 'username')->ignore($user)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'current_password' => ['required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        unset($data['current_password']);
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return to_route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $user = $this->currentUser($request);
        $data = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $previousPhoto = $user->profile_photo_path;
        $photoPath = $data['photo']->store('profile-photos', 'public');
        if ($photoPath === false || ! Storage::disk('public')->exists($photoPath)) {
            throw new \RuntimeException('Foto profil gagal disimpan.');
        }

        $user->update(['profile_photo_path' => $photoPath]);

        if ($previousPhoto) {
            Storage::disk('public')->delete($previousPhoto);
        }

        return to_route('profile.edit')->with('success', 'Foto profil berhasil diperbarui.');
    }

    private function currentUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
