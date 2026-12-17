<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Validation\Validator;

class UpdateStaffRequest extends StoreStaffRequest
{
    /**
     * Pastikan pemanggil adalah Admin aktif dan target merupakan akun staf (bukan pasien).
     */
    public function authorize(): bool
    {
        if (! parent::authorize()) {
            return false;
        }

        $staff = $this->targetStaff();

        abort_unless($staff !== null && $staff->hasRole(...self::STAFF_ROLE_SLUGS), 404);

        return true;
    }

    /**
     * Aturan validasi untuk pembaruan akun staf.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return $this->baseRules($this->targetStaff());
    }

    /**
     * Validasi aturan bisnis tambahan (self-lockout & riwayat konsultasi Apoteker).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $staff = $this->targetStaff();
            $selectedRole = $this->selectedRole();

            if ($staff === null || $selectedRole === null) {
                return;
            }

            // Proteksi self-lockout pada akun yang sedang dipakai Admin login.
            if ($this->user() && $staff->id === $this->user()->id) {
                if (! $this->boolean('is_active')) {
                    $validator->errors()->add('is_active', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
                }

                if ($selectedRole->slug !== 'admin') {
                    $validator->errors()->add('role_id', 'Anda tidak dapat menurunkan peran akun Anda sendiri menjadi Apoteker.');
                }
            }

            // Cegah perubahan Apoteker -> Admin jika sudah memiliki riwayat tanggapan konsultasi.
            if (
                $staff->hasRole('apoteker')
                && $selectedRole->slug === 'admin'
                && $staff->consultationResponses()->exists()
            ) {
                $validator->errors()->add(
                    'role_id',
                    'Perubahan peran dari Apoteker ke Admin tidak dapat dilakukan karena terdapat riwayat aktivitas konsultasi sebagai Apoteker.'
                );
            }
        });
    }

    /**
     * Ambil instance User target yang sedang diedit beserta profil Apoteker-nya.
     */
    private function targetStaff(): ?User
    {
        $staff = $this->route('staff');

        if (! $staff instanceof User) {
            return null;
        }

        return $staff->loadMissing(['role', 'pharmacistProfile']);
    }
}
