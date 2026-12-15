<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('pasien') ?? false;
    }

    public function rules(): array
    {
        return [
            'service_id' => ['required', 'integer', 'exists:consultation_services,id'],
            'medicine_id' => ['nullable', 'integer', 'exists:medicines,id'],
            'patient_age' => ['required', 'integer', 'min:0', 'max:120'],
            'patient_weight_kg' => ['nullable', 'numeric', 'min:1', 'max:300'],
            'allergies' => ['nullable', 'string', 'max:255'],
            'current_medications' => ['nullable', 'string', 'max:255'],
            'complaint' => ['required', 'string', 'min:10', 'max:2000'],
            'red_flags' => ['nullable', 'array'],
            'red_flags.*' => ['integer', 'exists:red_flag_symptoms,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'service_id.required' => 'Jenis pelayanan konsultasi wajib dipilih.',
            'service_id.exists' => 'Jenis pelayanan konsultasi tidak ditemukan.',
            'medicine_id.exists' => 'Obat yang dipilih tidak ditemukan di katalog.',
            'patient_age.required' => 'Usia pasien wajib diisi.',
            'patient_age.integer' => 'Usia pasien harus berupa angka bulat.',
            'patient_age.min' => 'Usia pasien minimal 0 tahun.',
            'patient_age.max' => 'Usia pasien maksimal 120 tahun.',
            'patient_weight_kg.numeric' => 'Berat badan harus berupa angka.',
            'patient_weight_kg.min' => 'Berat badan minimal 1 kg.',
            'patient_weight_kg.max' => 'Berat badan maksimal 300 kg.',
            'complaint.required' => 'Catatan keluhan atau pertanyaan wajib diisi.',
            'complaint.min' => 'Mohon jelaskan keluhan minimal 10 karakter agar apoteker dapat meninjau dengan tepat.',
            'complaint.max' => 'Catatan keluhan maksimal 2000 karakter.',
            'red_flags.*.exists' => 'Pilihan tanda bahaya tidak valid.',
        ];
    }
}
