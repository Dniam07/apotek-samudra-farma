<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedicineRequest;
use App\Http\Requests\UpdateMedicineRequest;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $totalProducts = Medicine::count();
        $lowStockCount = Medicine::whereColumn('stock', '<=', 'min_stock')->count();
        $safeStockCount = $totalProducts - $lowStockCount;
        $totalUnits = Medicine::sum('stock');

        $medicines = Medicine::with('category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->q;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('drug_class', 'like', "%{$search}%")
                      ->orWhere('rack_location', 'like', "%{$search}%");
                });
            })
            ->when($request->boolean('low_stock'), function ($query) {
                $query->whereColumn('stock', '<=', 'min_stock');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.medicines.index', compact(
            'medicines',
            'totalProducts',
            'lowStockCount',
            'safeStockCount',
            'totalUnits'
        ));
    }
}