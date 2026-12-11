<?php

namespace App\Http\Requests\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreStaffRequest extends FormRequest
{
    protected const STAFF_ROLE_SLUGS = ['admin', 'apoteker'];

    /**
     * Hanya Admin aktif yang diizinkan mengelola akun staf.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->is_active && $user->hasRole('admin');
    }

    /**
     * Aturan validasi untuk penambahan akun staf baru.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return $this->baseRules(null);
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap staf wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 120 karakter.',
            'email.required' => 'Email resmi staf wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 150 karakter.',
            'email.unique' => 'Email tersebut sudah terdaftar pada akun lain.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'role_id.required' => 'Peran staf wajib dipilih.',
            'role_id.in' => 'Peran yang dipilih harus Admin atau Apoteker.',
            'is_active.required' => 'Status akun wajib dipilih.',
            'is_active.boolean' => 'Format status akun tidak valid.',
            'password.required' => 'Kata sandi wajib diisi untuk akun baru.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'stra_number.required' => 'Nomor STRA wajib diisi untuk akun Apoteker.',
            'stra_number.max' => 'Nomor STRA maksimal 80 karakter.',
            'stra_number.unique' => 'Nomor STRA tersebut sudah terdaftar pada Apoteker lain.',
            'shift.max' => 'Jadwal shift maksimal 80 karakter.',
            'experience_label.max' => 'Label pengalaman maksimal 50 karakter.',
            'specialization.max' => 'Spesialisasi maksimal 120 karakter.',
            'is_available.boolean' => 'Format status ketersediaan Apoteker tidak valid.',
        ];
    }

    /**
     * Aturan validasi bersama untuk create dan edit akun staf.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function baseRules(?User $staff): array
    {
        $isUpdate = $staff !== null;
        $staffRoleIds = Role::query()
            ->whereIn('slug', self::STAFF_ROLE_SLUGS)
            ->pluck('id')
            ->all();

        $isApoteker = $this->selectedRole()?->slug === 'apoteker';

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($staff?->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'role_id' => ['required', 'integer', Rule::in($staffRoleIds)],
            'is_active' => ['required', 'boolean'],
            'password' => [
                $isUpdate ? 'nullable' : 'required',
                'confirmed',
                Password::min(8),
            ],
            'stra_number' => [
                Rule::requiredIf($isApoteker),
                'nullable',
                'string',
                'max:80',
                Rule::unique('pharmacist_profiles', 'stra_number')->ignore($staff?->pharmacistProfile?->id),
            ],
            'shift' => ['nullable', 'string', 'max:80'],
            'experience_label' => ['nullable', 'string', 'max:50'],
            'specialization' => ['nullable', 'string', 'max:120'],
            'is_available' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Ambil model Role yang dipilih apabila termasuk role staf yang valid.
     */
    protected function selectedRole(): ?Role
    {
        $roleId = $this->input('role_id');

        if (! is_numeric($roleId)) {
            return null;
        }

        return Role::query()
            ->whereIn('slug', self::STAFF_ROLE_SLUGS)
            ->find((int) $roleId);
    }
}
