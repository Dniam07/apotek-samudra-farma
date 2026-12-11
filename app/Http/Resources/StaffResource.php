<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StaffResource extends JsonResource
{
    /**
     * Transformasikan akun staf (Admin/Apoteker) menjadi representasi JSON REST yang aman.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $role = $this->relationLoaded('role') ? $this->role : null;
        $profile = $this->relationLoaded('pharmacistProfile') ? $this->pharmacistProfile : null;
        $isApoteker = $role?->slug === 'apoteker';

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'is_active' => (bool) $this->is_active,
            'role' => $role !== null ? [
                'id' => $role->id,
                'name' => $role->name,
                'slug' => $role->slug,
            ] : null,
            'pharmacist_profile' => $isApoteker && $profile !== null ? [
                'stra_number' => $profile->stra_number,
                'shift' => $profile->shift,
                'experience_label' => $profile->experience_label,
                'specialization' => $profile->specialization,
                'is_available' => (bool) $profile->is_available,
            ] : null,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
