<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ConsultationResource;
use App\Models\Consultation;
use App\Models\ConsultationService;
use App\Models\RedFlagSymptom;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class ConsultationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::in(['menunggu', 'ditanggapi', 'rujukan_medis', 'selesai'])],
            'service' => ['nullable', 'string', 'exists:consultation_services,slug'],
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $consultations = Consultation::query()
            ->with(['patient', 'service', 'medicine', 'redFlags', 'response.pharmacist', 'response.recommendedMedicine'])
            ->when(! empty($validated['status']), fn ($q) => $q->where('status', $validated['status']))
            ->when(! empty($validated['service']), fn ($q) => $q->whereHas('service', fn ($s) => $s->where('slug', $validated['service'])))
            ->when(! empty($validated['q']), function ($q) use ($validated) {
                $keyword = $validated['q'];
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('code', 'like', "%{$keyword}%")
                        ->orWhere('complaint', 'like', "%{$keyword}%");
                });
            })
            ->latest()
            ->paginate($validated['per_page'] ?? 10)
            ->withQueryString();

        return ConsultationResource::collection($consultations);
    }

    public function show(string $code): ConsultationResource
    {
        $consultation = Consultation::with([
            'patient',
            'service',
            'medicine',
            'redFlags',
            'response.pharmacist',
            'response.recommendedMedicine',
        ])->where('code', $code)->firstOrFail();

        return new ConsultationResource($consultation);
    }

    public function services(): JsonResponse
    {
        return response()->json([
            'data' => ConsultationService::query()
                ->orderBy('id')
                ->get(['id', 'name', 'slug', 'description', 'requires_screening']),
        ]);
    }

    public function redFlags(): JsonResponse
    {
        return response()->json([
            'data' => RedFlagSymptom::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->get(['id', 'name', 'advice']),
        ]);
    }
}
