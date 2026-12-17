<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StaffResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffApiController extends Controller
{
    private const STAFF_ROLE_SLUGS = ['admin', 'apoteker'];

    /**
     * Ambil daftar akun staf (Admin & Apoteker) dengan filter ketat dan pagination JSON.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'role' => ['nullable', 'string', Rule::in(self::STAFF_ROLE_SLUGS)],
            'status' => ['nullable', 'string', Rule::in(['0', '1'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'page' => ['nullable', 'integer', 'min:1'],
        ], [
            'search.string' => 'Kata kunci pencarian harus berupa teks.',
            'search.max' => 'Kata kunci pencarian maksimal 120 karakter.',
            'role.in' => 'Filter peran hanya mendukung admin atau apoteker.',
            'status.in' => 'Filter status hanya mendukung nilai 0 atau 1.',
            'per_page.integer' => 'Jumlah data per halaman harus berupa angka.',
            'per_page.min' => 'Jumlah data per halaman minimal 1.',
            'per_page.max' => 'Jumlah data per halaman maksimal 50.',
            'page.integer' => 'Nomor halaman harus berupa angka.',
            'page.min' => 'Nomor halaman minimal 1.',
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $roleFilter = (string) ($validated['role'] ?? '');
        $statusFilter = isset($validated['status']) ? (string) $validated['status'] : '';
        $perPage = (int) ($validated['per_page'] ?? 10);

        $staffMembers = $this->staffBaseQuery()
            ->with(['role', 'pharmacistProfile'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($roleFilter !== '', function (Builder $query) use ($roleFilter): void {
                $query->whereHas('role', fn (Builder $q) => $q->where('slug', $roleFilter));
            })
            ->when($statusFilter !== '', function (Builder $query) use ($statusFilter): void {
                $query->where('is_active', $statusFilter === '1');
            })
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'Daftar akun staf berhasil diambil.',
            'data' => StaffResource::collection($staffMembers)->resolve($request),
            'meta' => [
                'current_page' => $staffMembers->currentPage(),
                'last_page' => $staffMembers->lastPage(),
                'per_page' => $staffMembers->perPage(),
                'total' => $staffMembers->total(),
                'from' => $staffMembers->firstItem(),
                'to' => $staffMembers->lastItem(),
                'filters' => [
                    'search' => $search,
                    'role' => $roleFilter,
                    'status' => $statusFilter,
                ],
            ],
        ]);
    }

    /**
     * Ambil detail satu akun staf (Admin atau Apoteker).
     */
    public function show(Request $request, User $staff): JsonResponse
    {
        $this->ensureStaffUser($staff);
        $staff->load(['role', 'pharmacistProfile']);

        return response()->json([
            'success' => true,
            'message' => 'Detail akun staf berhasil diambil.',
            'data' => (new StaffResource($staff))->resolve($request),
        ]);
    }

    /**
     * Query dasar untuk membatasi cakupan hanya akun Admin dan Apoteker.
     */
    private function staffBaseQuery(): Builder
    {
        return User::query()->whereHas('role', function (Builder $query): void {
            $query->whereIn('slug', self::STAFF_ROLE_SLUGS);
        });
    }

    /**
     * Pastikan target User merupakan staf (Admin atau Apoteker), bukan Pasien.
     */
    private function ensureStaffUser(User $user): void
    {
        $user->loadMissing('role');

        abort_unless($user->hasRole(...self::STAFF_ROLE_SLUGS), 404);
    }
}
