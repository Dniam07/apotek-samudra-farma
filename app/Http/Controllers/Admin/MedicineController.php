<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedicineRequest;
use App\Http\Requests\UpdateMedicineRequest;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Http\RedirectResponse;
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

    public function create(): View
    {
        $categories = MedicineCategory::orderBy('name')->get();
        return view('admin.medicines.create', compact('categories'));
    }

    public function store(StoreMedicineRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('medicines', 'public');
        }

        Medicine::create($data);

        return redirect()
            ->route('admin.medicines.index')
            ->with('success', 'Data obat berhasil ditambahkan ke katalog.');
    }

    public function edit(Medicine $medicine): View
    {
        $categories = MedicineCategory::orderBy('name')->get();
        return view('admin.medicines.edit', compact('medicine', 'categories'));
    }

    public function update(UpdateMedicineRequest $request, Medicine $medicine): RedirectResponse
    {
        $data = $request->validated();

        if ($medicine->name !== $data['name']) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $medicine->id);
        }

        $data['is_active'] = $request->boolean('is_active', false);

        if ($request->hasFile('image')) {
            if ($medicine->image && Storage::disk('public')->exists($medicine->image)) {
                Storage::disk('public')->delete($medicine->image);
            }
            $data['image'] = $request->file('image')->store('medicines', 'public');
        }

        $medicine->update($data);

        return redirect()
            ->route('admin.medicines.index')
            ->with('success', 'Data dan stok obat berhasil diperbarui.');
    }

    public function destroy(Medicine $medicine): RedirectResponse
    {
        if ($medicine->image && Storage::disk('public')->exists($medicine->image)) {
            Storage::disk('public')->delete($medicine->image);
        }

        $medicine->delete();

        return redirect()
            ->route('admin.medicines.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Medicine::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}