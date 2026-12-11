<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStaffRequest;
use App\Http\Requests\Admin\UpdateStaffRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
     * Tampilkan form tambah akun staf baru.
     */
    public function create(): View
    {
        return view('admin.staff.create', [
            'roles' => $this->staffRoles(),
        ]);
    }

    /**
     * Simpan akun staf baru beserta profil Apoteker jika peran yang dipilih Apoteker.
     */
    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $role = $this->findStaffRole((int) $validated['role_id']);

        $staff = DB::transaction(function () use ($request, $validated, $role): User {
            $user = User::create([
                'role_id' => $role->id,
                'name' => trim((string) $validated['name']),
                'email' => trim((string) $validated['email']),
                'phone' => $this->nullIfBlank($validated['phone'] ?? null),
                'password' => $validated['password'],
                'is_active' => $request->boolean('is_active'),
            ]);

            if ($role->slug === 'apoteker') {
                $user->pharmacistProfile()->create($this->extractPharmacistData($request));
            }

            return $user;
        });

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Akun staf {$staff->name} berhasil ditambahkan.");
    }

    /**
     * Tampilkan form edit akun staf dan profil Apoteker terkait.
     */
    public function edit(User $staff): View
    {
        $this->ensureStaffUser($staff);
        $staff->load(['role', 'pharmacistProfile']);

        return view('admin.staff.edit', [
            'staff' => $staff,
            'roles' => $this->staffRoles(),
        ]);
    }

    /**
     * Perbarui data akun staf dan sinkronkan profil Apoteker dalam transaksi DB.
     */
    public function update(UpdateStaffRequest $request, User $staff): RedirectResponse
    {
        $this->ensureStaffUser($staff);

        $validated = $request->validated();
        $role = $this->findStaffRole((int) $validated['role_id']);

        DB::transaction(function () use ($request, $staff, $validated, $role): void {
            $userData = [
                'role_id' => $role->id,
                'name' => trim((string) $validated['name']),
                'email' => trim((string) $validated['email']),
                'phone' => $this->nullIfBlank($validated['phone'] ?? null),
                'is_active' => $request->boolean('is_active'),
            ];

            if ($request->filled('password')) {
                $userData['password'] = $validated['password'];
            }

            $staff->update($userData);

            if ($role->slug === 'apoteker') {
                $staff->pharmacistProfile()->updateOrCreate(
                    ['user_id' => $staff->id],
                    $this->extractPharmacistData($request, $staff)
                );
            } else {
                $staff->pharmacistProfile()->delete();
            }
        });

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Data akun staf {$staff->name} berhasil diperbarui.");
    }

    /**
     * Hapus akun staf dengan validasi proteksi relasi dan self-deletion.
     */
    public function destroy(Request $request, User $staff): RedirectResponse
    {
        $this->ensureStaffUser($staff);

        if ($staff->id === $request->user()?->id) {
            return redirect()
                ->route('admin.staff.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang Anda gunakan.');
        }

        if (($blockerMessage = $this->deletionBlockerMessage($staff)) !== null) {
            return redirect()
                ->route('admin.staff.index')
                ->with('error', $blockerMessage);
        }

        $staffName = $staff->name;

        DB::transaction(function () use ($staff): void {
            $staff->pharmacistProfile()->delete();
            $staff->delete();
        });

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Akun staf {$staffName} berhasil dihapus.");
    }

    /**
     * Periksa relasi data yang melarang penghapusan permanen akun staf.
     */
    private function deletionBlockerMessage(User $staff): ?string
    {
        $checks = [
            [
                'exists' => $staff->consultationResponses()->exists(),
                'reason' => 'memiliki riwayat tanggapan konsultasi',
            ],
            [
                'exists' => $staff->articles()->exists(),
                'reason' => 'tercatat sebagai penulis artikel kesehatan',
            ],
            [
                'exists' => $staff->consultations()->exists(),
                'reason' => 'memiliki riwayat konsultasi sebagai pengguna',
            ],
        ];

        foreach ($checks as $check) {
            if ($check['exists']) {
                return "Akun {$staff->name} tidak dapat dihapus karena {$check['reason']}. Nonaktifkan status akun melalui fitur Edit Staf sebagai gantinya.";
            }
        }

        return null;
    }

    /**
     * Ambil daftar role internal staf (Admin dan Apoteker).
     *
     * @return Collection<int, Role>
     */
    private function staffRoles(): Collection
    {
        return Role::query()
            ->whereIn('slug', self::STAFF_ROLE_SLUGS)
            ->orderBy('name')
            ->get();
    }

    /**
     * Cari role staf yang valid berdasarkan ID.
     */
    private function findStaffRole(int $roleId): Role
    {
        return Role::query()
            ->whereIn('slug', self::STAFF_ROLE_SLUGS)
            ->findOrFail($roleId);
    }

    /**
     * Pastikan target User adalah staf (Admin atau Apoteker), bukan Pasien.
     */
    private function ensureStaffUser(User $user): void
    {
        $user->loadMissing('role');

        abort_unless($user->hasRole(...self::STAFF_ROLE_SLUGS), 404);
    }

    /**
     * Susun payload profil Apoteker dari input request dengan default ketersediaan aktif.
     *
     * @return array<string, mixed>
     */
    private function extractPharmacistData(Request $request, ?User $staff = null): array
    {
        $isAvailable = $request->has('is_available')
            ? $request->boolean('is_available')
            : ($staff?->pharmacistProfile?->is_available ?? true);

        return [
            'stra_number' => trim((string) $request->input('stra_number')),
            'shift' => $this->nullIfBlank($request->input('shift')),
            'experience_label' => $this->nullIfBlank($request->input('experience_label')),
            'specialization' => $this->nullIfBlank($request->input('specialization')),
            'is_available' => $isAvailable,
        ];
    }

    /**
     * Konversi nilai string kosong menjadi null sebelum disimpan.
     */
    private function nullIfBlank(mixed $value): ?string
    {
        $trimmed = trim((string) ($value ?? ''));

        return $trimmed === '' ? null : $trimmed;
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
