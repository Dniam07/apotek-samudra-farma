<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    private const STAFF_ROLE_SLUGS = ['admin', 'apoteker'];

    /**
     * Tampilkan daftar akun staf (Admin & Apoteker) beserta KPI dan filter.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $roleFilter = (string) $request->query('role', '');
        $statusFilter = (string) $request->query('status', '');

        if (! in_array($roleFilter, self::STAFF_ROLE_SLUGS, true)) {
            $roleFilter = '';
        }

        if (! in_array($statusFilter, ['1', '0'], true)) {
            $statusFilter = '';
        }

        $stats = $this->buildStaffStats();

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
            ->paginate(10)
            ->withQueryString();

        return view('admin.staff.index', [
            'staffMembers' => $staffMembers,
            'stats' => $stats,
            'filters' => [
                'search' => $search,
                'role' => $roleFilter,
                'status' => $statusFilter,
            ],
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
     * Hitung ringkasan KPI staf secara dinamis dari database.
     *
     * @return array<string, int>
     */
    private function buildStaffStats(): array
    {
        $total = $this->staffBaseQuery()->count();
        $apoteker = $this->staffBaseQuery()
            ->whereHas('role', fn (Builder $query) => $query->where('slug', 'apoteker'))
            ->count();
        $admin = $total - $apoteker;
        $active = $this->staffBaseQuery()->where('is_active', true)->count();
        $inactive = $total - $active;
        $availablePharmacists = $this->staffBaseQuery()
            ->where('is_active', true)
            ->whereHas('role', fn (Builder $query) => $query->where('slug', 'apoteker'))
            ->whereHas('pharmacistProfile', fn (Builder $query) => $query->where('is_available', true))
            ->count();

        return [
            'total' => $total,
            'apoteker' => $apoteker,
            'admin' => $admin,
            'active' => $active,
            'inactive' => $inactive,
            'available_pharmacists' => $availablePharmacists,
            'pharmacist_rate' => $total > 0 ? (int) round(($apoteker / $total) * 100) : 0,
            'active_rate' => $total > 0 ? (int) round(($active / $total) * 100) : 0,
        ];
    }
}
