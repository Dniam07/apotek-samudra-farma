<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMedicineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:150'],
            'category_id'   => ['required', 'exists:medicine_categories,id'],
            'drug_class'    => ['required', 'in:Obat Bebas,Obat Bebas Terbatas,Obat Keras,Suplemen,Alat Kesehatan'],
            'packaging'     => ['required', 'string', 'max:100'],
            'unit'          => ['required', 'string', 'max:30'],
            'price'         => ['required', 'integer', 'min:0'],
            'stock'         => ['required', 'integer', 'min:0'],
            'min_stock'     => ['required', 'integer', 'min:0'],
            'rack_location' => ['nullable', 'string', 'max:50'],
            'indication'    => ['required', 'string'],
            'dosage'        => ['required', 'string'],
            'warning'       => ['nullable', 'string'],
            'image'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active'     => ['nullable', 'boolean'],
        ];
    }
}