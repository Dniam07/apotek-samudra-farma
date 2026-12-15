<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConsultationResponseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'response_type' => $this->response_type,
            'message' => $this->message,
            'dosage_instruction' => $this->dosage_instruction,
            'attachment_url' => $this->attachment_path ? asset('storage/'.$this->attachment_path) : null,
            'pharmacist' => $this->whenLoaded('pharmacist', fn () => [
                'id' => $this->pharmacist->id,
                'name' => $this->pharmacist->name,
            ]),
            'recommended_medicine' => $this->whenLoaded('recommendedMedicine', fn () => $this->recommendedMedicine ? [
                'id' => $this->recommendedMedicine->id,
                'name' => $this->recommendedMedicine->name,
                'slug' => $this->recommendedMedicine->slug,
                'price' => $this->recommendedMedicine->price,
                'unit' => $this->recommendedMedicine->unit,
            ] : null),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
