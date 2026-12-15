<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationRequest;
use App\Http\Requests\UpdateConsultationRequest;
use App\Models\Consultation;
use App\Models\ConsultationService;
use App\Models\Medicine;
use App\Models\RedFlagSymptom;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function create(Request $request): View
    {
        $services = ConsultationService::orderBy('id')->get();
        $redFlags = RedFlagSymptom::where('is_active', true)->orderBy('id')->get();
        $medicines = Medicine::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug', 'packaging']);
        $featuredPharmacist = User::with('pharmacistProfile')
            ->where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('slug', 'apoteker'))
            ->first();

        $selectedMedicineId = null;
        if ($request->filled('obat')) {
            $selectedMedicineId = Medicine::where('slug', $request->string('obat')->toString())->value('id');
        }

        return view('consultations.create', [
            'services' => $services,
            'redFlags' => $redFlags,
            'medicines' => $medicines,
            'featuredPharmacist' => $featuredPharmacist,
            'selectedMedicineId' => $selectedMedicineId,
        ]);
    }

    public function store(StoreConsultationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $service = ConsultationService::findOrFail($data['service_id']);
        $selectedRedFlags = $service->requires_screening ? ($data['red_flags'] ?? []) : [];
        $hasRedFlag = count($selectedRedFlags) > 0;

        $consultation = DB::transaction(function () use ($request, $data, $selectedRedFlags, $hasRedFlag) {
            $consultation = Consultation::create([
                'code' => $this->generateTicketCode(),
                'user_id' => $request->user()->id,
                'service_id' => $data['service_id'],
                'medicine_id' => $data['medicine_id'] ?? null,
                'patient_age' => $data['patient_age'],
                'patient_weight_kg' => $data['patient_weight_kg'] ?? null,
                'allergies' => ($data['allergies'] ?? null) ?: 'Tidak ada',
                'current_medications' => ($data['current_medications'] ?? null) ?: 'Belum minum obat',
                'complaint' => $data['complaint'],
                'has_red_flag' => $hasRedFlag,
                'status' => $hasRedFlag ? 'rujukan_medis' : 'menunggu',
            ]);

            if ($hasRedFlag) {
                $consultation->redFlags()->sync($selectedRedFlags);
            }

            return $consultation;
        });

        if ($hasRedFlag) {
            return redirect()
                ->route('consultations.show', $consultation->code)
                ->with('error', 'Gateway Screening mendeteksi tanda bahaya. Mohon segera ikuti arahan rujukan medis.');
        }

        return redirect()
            ->route('consultations.show', $consultation->code)
            ->with('success', 'Permintaan konsultasi '.$consultation->code.' berhasil dikirim dan masuk antrean Apoteker.');
    }

    public function index(Request $request): View
    {
        $userId = $request->user()->id;
        $status = $request->string('status')->toString();

        $consultations = Consultation::with(['service', 'response.pharmacist', 'redFlags'])
            ->where('user_id', $userId)
            ->when(
                in_array($status, ['menunggu', 'ditanggapi', 'rujukan_medis', 'selesai'], true),
                fn ($q) => $q->where('status', $status)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => Consultation::where('user_id', $userId)->count(),
            'menunggu' => Consultation::where('user_id', $userId)->where('status', 'menunggu')->count(),
            'ditanggapi' => Consultation::where('user_id', $userId)->where('status', 'ditanggapi')->count(),
            'rujukan_medis' => Consultation::where('user_id', $userId)->where('status', 'rujukan_medis')->count(),
        ];

        return view('consultations.index', [
            'consultations' => $consultations,
            'activeStatus' => $status ?: 'all',
            'counts' => $counts,
        ]);
    }

    public function show(Request $request, string $code): View
    {
        $consultation = Consultation::with([
            'patient',
            'service',
            'medicine',
            'redFlags',
            'response.pharmacist.pharmacistProfile',
            'response.recommendedMedicine',
        ])->where('code', $code)->firstOrFail();

        $user = $request->user();
        if ($consultation->user_id !== $user->id && ! $user->hasRole('admin', 'apoteker')) {
            abort(403, 'Anda tidak memiliki akses untuk melihat riwayat konsultasi ini.');
        }

        return view('consultations.show', [
            'consultation' => $consultation,
        ]);
    }

    public function edit(Request $request, string $code): View|RedirectResponse
    {
        $consultation = Consultation::with('redFlags')->where('code', $code)->firstOrFail();

        if ($consultation->user_id !== $request->user()->id) {
            abort(403, 'Anda hanya dapat mengubah permintaan konsultasi milik Anda sendiri.');
        }

        if ($consultation->status !== 'menunggu') {
            return redirect()
                ->route('consultations.show', $consultation->code)
                ->with('error', 'Permintaan konsultasi yang sudah ditanggapi atau berstatus rujukan tidak dapat diubah.');
        }

        return view('consultations.edit', [
            'consultation' => $consultation,
            'services' => ConsultationService::orderBy('id')->get(),
            'redFlags' => RedFlagSymptom::where('is_active', true)->orderBy('id')->get(),
            'medicines' => Medicine::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug', 'packaging']),
        ]);
    }

    public function update(UpdateConsultationRequest $request, string $code): RedirectResponse
    {
        $consultation = Consultation::where('code', $code)->firstOrFail();

        if ($consultation->user_id !== $request->user()->id) {
            abort(403, 'Anda hanya dapat mengubah permintaan konsultasi milik Anda sendiri.');
        }

        if ($consultation->status !== 'menunggu') {
            return redirect()
                ->route('consultations.show', $consultation->code)
                ->with('error', 'Permintaan konsultasi tidak dapat diubah karena sudah diproses.');
        }

        $data = $request->validated();
        $service = ConsultationService::findOrFail($data['service_id']);
        $selectedRedFlags = $service->requires_screening ? ($data['red_flags'] ?? []) : [];
        $hasRedFlag = count($selectedRedFlags) > 0;

        DB::transaction(function () use ($consultation, $data, $selectedRedFlags, $hasRedFlag) {
            $consultation->update([
                'service_id' => $data['service_id'],
                'medicine_id' => $data['medicine_id'] ?? null,
                'patient_age' => $data['patient_age'],
                'patient_weight_kg' => $data['patient_weight_kg'] ?? null,
                'allergies' => ($data['allergies'] ?? null) ?: 'Tidak ada',
                'current_medications' => ($data['current_medications'] ?? null) ?: 'Belum minum obat',
                'complaint' => $data['complaint'],
                'has_red_flag' => $hasRedFlag,
                'status' => $hasRedFlag ? 'rujukan_medis' : 'menunggu',
            ]);

            $consultation->redFlags()->sync($selectedRedFlags);
        });

        $message = $hasRedFlag
            ? 'Pembaruan disimpan. Gateway Screening mendeteksi tanda bahaya dan mengarahkan ke rujukan medis.'
            : 'Permintaan konsultasi '.$consultation->code.' berhasil diperbarui.';

        return redirect()
            ->route('consultations.show', $consultation->code)
            ->with($hasRedFlag ? 'error' : 'success', $message);
    }

    public function destroy(Request $request, string $code): RedirectResponse
    {
        $consultation = Consultation::where('code', $code)->firstOrFail();

        if ($consultation->user_id !== $request->user()->id) {
            abort(403, 'Anda hanya dapat menghapus permintaan konsultasi milik Anda sendiri.');
        }

        if (! in_array($consultation->status, ['menunggu', 'rujukan_medis'], true)) {
            return redirect()
                ->route('consultations.show', $consultation->code)
                ->with('error', 'Konsultasi yang sudah ditanggapi Apoteker tidak dapat dihapus agar riwayat medis tetap terjaga.');
        }

        $ticketCode = $consultation->code;
        $consultation->delete();

        return redirect()
            ->route('consultations.index')
            ->with('success', 'Permintaan konsultasi '.$ticketCode.' berhasil dibatalkan dan dihapus.');
    }

    private function generateTicketCode(): string
    {
        $datePrefix = 'KSL-'.now()->format('Ymd').'-';
        $lastCode = Consultation::where('code', 'like', $datePrefix.'%')
            ->orderByDesc('code')
            ->value('code');

        $nextNumber = $lastCode
            ? ((int) substr($lastCode, -3)) + 1
            : 1;

        return $datePrefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
