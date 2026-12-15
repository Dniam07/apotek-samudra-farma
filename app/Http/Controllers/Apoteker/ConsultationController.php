<?php

namespace App\Http\Controllers\Apoteker;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreConsultationResponseRequest;
use App\Models\Consultation;
use App\Models\ConsultationResponse;
use App\Models\Medicine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $keyword = trim($request->string('q')->toString());

        $consultations = Consultation::with(['patient', 'service', 'redFlags', 'response.pharmacist'])
            ->when(
                in_array($status, ['menunggu', 'ditanggapi', 'rujukan_medis', 'selesai'], true),
                fn ($q) => $q->where('status', $status)
            )
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('code', 'like', "%{$keyword}%")
                        ->orWhere('complaint', 'like', "%{$keyword}%")
                        ->orWhereHas('patient', fn ($p) => $p->where('name', 'like', "%{$keyword}%"));
                });
            })
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => Consultation::count(),
            'menunggu' => Consultation::where('status', 'menunggu')->count(),
            'ditanggapi' => Consultation::where('status', 'ditanggapi')->count(),
            'rujukan_medis' => Consultation::where('status', 'rujukan_medis')->count(),
        ];

        return view('apoteker.consultations.index', [
            'consultations' => $consultations,
            'activeStatus' => $status ?: 'all',
            'keyword' => $keyword,
            'counts' => $counts,
        ]);
    }

    public function show(string $code): View
    {
        $consultation = Consultation::with([
            'patient',
            'service',
            'medicine',
            'redFlags',
            'response.pharmacist',
            'response.recommendedMedicine',
        ])->where('code', $code)->firstOrFail();

        $medicines = Medicine::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'packaging', 'stock', 'unit', 'price']);

        return view('apoteker.consultations.show', [
            'consultation' => $consultation,
            'medicines' => $medicines,
        ]);
    }

    public function respond(StoreConsultationResponseRequest $request, string $code): RedirectResponse
    {
        $consultation = Consultation::with('response')->where('code', $code)->firstOrFail();
        $data = $request->validated();

        $attachmentPath = $consultation->response?->attachment_path;
        if ($request->hasFile('attachment')) {
            if ($attachmentPath && Storage::disk('public')->exists($attachmentPath)) {
                Storage::disk('public')->delete($attachmentPath);
            }
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        $nextStatus = $data['response_type'] === 'rujukan' ? 'rujukan_medis' : 'ditanggapi';

        DB::transaction(function () use ($consultation, $request, $data, $attachmentPath, $nextStatus) {
            ConsultationResponse::updateOrCreate(
                ['consultation_id' => $consultation->id],
                [
                    'pharmacist_id' => $request->user()->id,
                    'response_type' => $data['response_type'],
                    'message' => $data['message'],
                    'recommended_medicine_id' => $data['recommended_medicine_id'] ?? null,
                    'dosage_instruction' => $data['dosage_instruction'] ?? null,
                    'attachment_path' => $attachmentPath,
                ]
            );

            $consultation->update(['status' => $nextStatus]);
        });

        return redirect()
            ->route('apoteker.consultations.show', $consultation->code)
            ->with('success', 'Tanggapan resmi untuk tiket '.$consultation->code.' berhasil disimpan dan dikirim ke pasien.');
    }

    public function destroy(string $code): RedirectResponse
    {
        $consultation = Consultation::with('response')->where('code', $code)->firstOrFail();
        $attachmentPath = $consultation->response?->attachment_path;

        if ($attachmentPath && Storage::disk('public')->exists($attachmentPath)) {
            Storage::disk('public')->delete($attachmentPath);
        }

        $ticketCode = $consultation->code;
        $consultation->delete();

        return redirect()
            ->route('apoteker.consultations.index')
            ->with('success', 'Data konsultasi '.$ticketCode.' berhasil dihapus.');
    }
}
