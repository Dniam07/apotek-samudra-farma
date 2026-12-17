<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $categories = MedicineCategory::withCount([
            'medicines' => fn ($query) => $query->where('is_active', true)
        ])->get();

        $totalActiveMedicines = Medicine::where('is_active', true)->count();

        $medicines = Medicine::with('category')
            ->where('is_active', true)
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas('category', function ($q) use ($request) {
                    $q->where('slug', $request->category);
                });
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->q;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('packaging', 'like', "%{$search}%")
                      ->orWhere('indication', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('medicines.index', compact(
            'medicines',
            'categories',
            'totalActiveMedicines'
        ));
    }

    public function show(string $slug): View
    {
        $medicine = Medicine::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedMedicines = Medicine::with('category')
            ->where('category_id', $medicine->category_id)
            ->where('id', '!=', $medicine->id)
            ->where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        $variants = $relatedMedicines;

        return view('medicines.show', compact('medicine', 'relatedMedicines', 'variants'));
    }
}