<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConsultationResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('apoteker', 'admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'response_type' => ['required', Rule::in(['informasi', 'edukasi', 'rekomendasi', 'rujukan'])],
            'recommended_medicine_id' => ['nullable', 'integer', 'exists:medicines,id'],
            'dosage_instruction' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'response_type.required' => 'Jenis tanggapan apoteker wajib dipilih.',
            'response_type.in' => 'Jenis tanggapan harus berupa Informasi, Edukasi, Rekomendasi, atau Rujukan.',
            'recommended_medicine_id.exists' => 'Obat rekomendasi tidak ditemukan di katalog.',
            'dosage_instruction.max' => 'Instruksi dosis maksimal 255 karakter.',
            'message.required' => 'Penjelasan dan tanggapan resmi apoteker wajib diisi.',
            'message.min' => 'Penjelasan apoteker minimal 10 karakter.',
            'message.max' => 'Penjelasan apoteker maksimal 3000 karakter.',
            'attachment.file' => 'Lampiran harus berupa berkas yang valid.',
            'attachment.mimes' => 'Format lampiran yang didukung: PDF, JPG, JPEG, PNG, atau WEBP.',
            'attachment.max' => 'Ukuran berkas lampiran maksimal 2 MB.',
        ];
    }
}
