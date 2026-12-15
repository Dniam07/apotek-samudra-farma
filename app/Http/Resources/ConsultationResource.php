<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConsultationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'status' => $this->status,
            'has_red_flag' => $this->has_red_flag,
            'patient' => $this->whenLoaded('patient', fn () => [
                'id' => $this->patient->id,
                'name' => $this->patient->name,
            ]),
            'service' => $this->whenLoaded('service', fn () => [
                'id' => $this->service->id,
                'name' => $this->service->name,
                'slug' => $this->service->slug,
                'requires_screening' => $this->service->requires_screening,
            ]),
            'medicine' => $this->whenLoaded('medicine', fn () => $this->medicine ? [
                'id' => $this->medicine->id,
                'name' => $this->medicine->name,
                'slug' => $this->medicine->slug,
            ] : null),
            'patient_age' => $this->patient_age,
            'patient_weight_kg' => $this->patient_weight_kg !== null ? (float) $this->patient_weight_kg : null,
            'allergies' => $this->allergies,
            'current_medications' => $this->current_medications,
            'complaint' => $this->complaint,
            'red_flags' => $this->whenLoaded('redFlags', fn () => $this->redFlags->map(fn ($rf) => [
                'id' => $rf->id,
                'name' => $rf->name,
                'advice' => $rf->advice,
            ])->values()),
            'response' => new ConsultationResponseResource($this->whenLoaded('response')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
