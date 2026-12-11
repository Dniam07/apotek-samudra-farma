<?php

namespace Tests\Feature\Admin;

use App\Models\PharmacistProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffListTest extends TestCase
{
    use RefreshDatabase;

    private Role $adminRole;

    private Role $apotekerRole;

    private Role $pasienRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::create([
            'name' => 'Admin',
            'slug' => 'admin',
            'description' => 'Administrator sistem',
        ]);

        $this->apotekerRole = Role::create([
            'name' => 'Apoteker',
            'slug' => 'apoteker',
            'description' => 'Apoteker klinis',
        ]);

        $this->pasienRole = Role::create([
            'name' => 'Pasien',
            'slug' => 'pasien',
            'description' => 'Pengguna pasien',
        ]);
    }

    public function test_guest_cannot_access_staff_list(): void
    {
        $this->get(route('admin.staff.index'))
            ->assertRedirect(route('login'));
    }

    public function test_non_admin_and_inactive_admin_cannot_access_staff_list(): void
    {
        $pasien = $this->createUser($this->pasienRole, 'Pasien Test', 'pasien@test.com');
        $apoteker = $this->createUser($this->apotekerRole, 'Apoteker Test', 'apoteker@test.com');
        $inactiveAdmin = $this->createUser($this->adminRole, 'Admin Nonaktif', 'inactive@test.com', false);

        $this->actingAs($pasien)->get(route('admin.staff.index'))->assertForbidden();
        $this->actingAs($apoteker)->get(route('admin.staff.index'))->assertForbidden();
        $this->actingAs($inactiveAdmin)->get(route('admin.staff.index'))->assertForbidden();
    }

    public function test_admin_can_view_staff_list_with_dynamic_kpis_and_excludes_patients(): void
    {
        $admin = $this->createUser($this->adminRole, 'Deniar Admin', 'admin@samudrafarma.com', true);
        $budi = $this->createUser($this->apotekerRole, 'apt. Budi Santoso', 'apt.budi@samudrafarma.com', true);
        PharmacistProfile::create([
            'user_id' => $budi->id,
            'stra_number' => '19920814/STRA-UI/2020',
            'shift' => 'Shift Pagi',
            'is_available' => true,
        ]);
        $nonaktif = $this->createUser($this->apotekerRole, 'apt. Nonaktif', 'nonaktif@samudrafarma.com', false);
        PharmacistProfile::create([
            'user_id' => $nonaktif->id,
            'stra_number' => '19950101/STRA-UI/2022',
            'shift' => 'Shift Malam',
            'is_available' => false,
        ]);
        $this->createUser($this->pasienRole, 'Pasien Rahasia', 'pasien.rahasia@samudrafarma.com', true);

        $response = $this->actingAs($admin)->get(route('admin.staff.index'));

        $response->assertOk()
            ->assertSee('3 Staf')
            ->assertSee('2 Apoteker · 1 Admin operasional')
            ->assertSee('2 Aktif')
            ->assertSee('1 Nonaktif · 1 Apoteker siaga')
            ->assertSee('Deniar Admin')
            ->assertSee('apt. Budi Santoso')
            ->assertSee('19920814/STRA-UI/2020')
            ->assertSee('apt. Nonaktif')
            ->assertDontSee('Pasien Rahasia');
    }

    public function test_staff_list_supports_search_role_and_status_filters(): void
    {
        $admin = $this->createUser($this->adminRole, 'Hanief Admin', 'hanief@samudrafarma.com', true);
        $budi = $this->createUser($this->apotekerRole, 'apt. Budi Santoso', 'apt.budi@samudrafarma.com', true);
        PharmacistProfile::create([
            'user_id' => $budi->id,
            'stra_number' => 'STRA-001',
            'is_available' => true,
        ]);
        $rina = $this->createUser($this->apotekerRole, 'apt. Rina Wijaya', 'apt.rina@samudrafarma.com', false);
        PharmacistProfile::create([
            'user_id' => $rina->id,
            'stra_number' => 'STRA-002',
            'is_available' => false,
        ]);

        // Filter search by email
        $this->actingAs($admin)
            ->get(route('admin.staff.index', ['search' => 'apt.rina']))
            ->assertOk()
            ->assertSee('apt. Rina Wijaya')
            ->assertDontSee('apt. Budi Santoso')
            ->assertDontSee('Hanief Admin');

        // Filter role = admin
        $this->actingAs($admin)
            ->get(route('admin.staff.index', ['role' => 'admin']))
            ->assertOk()
            ->assertSee('Hanief Admin')
            ->assertDontSee('apt. Budi Santoso');

        // Filter role = apoteker + status = 1 (aktif)
        $this->actingAs($admin)
            ->get(route('admin.staff.index', ['role' => 'apoteker', 'status' => '1']))
            ->assertOk()
            ->assertSee('apt. Budi Santoso')
            ->assertDontSee('apt. Rina Wijaya')
            ->assertDontSee('Hanief Admin');

        // Empty state
        $this->actingAs($admin)
            ->get(route('admin.staff.index', ['search' => 'tidak-ada-staf']))
            ->assertOk()
            ->assertSee('Tidak ada akun staf ditemukan');
    }

    public function test_staff_list_paginates_and_preserves_filter_query_string(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin.utama@samudrafarma.com', true);

        for ($i = 1; $i <= 12; $i++) {
            $apoteker = $this->createUser(
                $this->apotekerRole,
                sprintf('apt. Staf %02d', $i),
                "staf{$i}@samudrafarma.com",
                true
            );
            PharmacistProfile::create([
                'user_id' => $apoteker->id,
                'stra_number' => "STRA-PAGE-{$i}",
                'is_available' => true,
            ]);
        }

        $pageOne = $this->actingAs($admin)->get(route('admin.staff.index', ['role' => 'apoteker']));
        $pageOne->assertOk()
            ->assertSee('apt. Staf 01')
            ->assertSee('apt. Staf 10')
            ->assertDontSee('apt. Staf 11')
            ->assertSee('role=apoteker&amp;page=2', false);

        $pageTwo = $this->actingAs($admin)->get(route('admin.staff.index', ['role' => 'apoteker', 'page' => 2]));
        $pageTwo->assertOk()
            ->assertSee('apt. Staf 11')
            ->assertSee('apt. Staf 12')
            ->assertDontSee('apt. Staf 01');
    }

    private function createUser(Role $role, string $name, string $email, bool $isActive = true): User
    {
        return User::create([
            'role_id' => $role->id,
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password123'),
            'is_active' => $isActive,
        ]);
    }
}
