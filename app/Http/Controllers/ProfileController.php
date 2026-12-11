<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil dan ganti kata sandi milik pengguna yang sedang login.
     */
    public function edit(Request $request): View
    {
        $user = $request->user()->load(['role', 'pharmacistProfile']);

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Perbarui nama, email, dan nomor telepon milik pengguna yang sedang login.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $request->user()->update([
            'name' => trim((string) $validated['name']),
            'email' => trim((string) $validated['email']),
            'phone' => $this->nullIfBlank($validated['phone'] ?? null),
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Informasi profil akun berhasil diperbarui.');
    }

    /**
     * Perbarui kata sandi milik pengguna yang sedang login menggunakan cast hashed model User.
     */
    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Kata sandi Anda berhasil diperbarui.');
    }

    /**
     * Konversi string kosong pada input opsional menjadi null.
     */
    private function nullIfBlank(mixed $value): ?string
    {
        $trimmed = trim((string) ($value ?? ''));

        return $trimmed === '' ? null : $trimmed;
    }
}
