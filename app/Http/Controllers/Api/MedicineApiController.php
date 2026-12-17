<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MedicineApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $medicines = Medicine::with('category:id,name,slug')
            ->where('is_active', true)
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%' . $request->q . '%'))
            ->when($request->filled('category'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->category)))
            ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar katalog obat berhasil diambil',
            'total'   => $medicines->count(),
            'data'    => $medicines,
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $medicine = Medicine::with('category:id,name,slug')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (!$medicine) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data obat tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail obat berhasil diambil',
            'data'    => $medicine,
        ]);
    }
}