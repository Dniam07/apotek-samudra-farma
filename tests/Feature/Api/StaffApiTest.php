<?php

namespace Tests\Feature\Api;

use App\Models\PharmacistProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffApiTest extends TestCase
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

    public function test_guest_receives_401_json_on_staff_api_endpoints(): void
    {
        $staff = $this->createUser($this->adminRole, 'Admin Target', 'target@samudrafarma.com');

        $this->getJson(route('api.staff.index'))
            ->assertUnauthorized()
            ->assertJsonStructure(['message']);

        $this->getJson(route('api.staff.show', $staff))
            ->assertUnauthorized()
            ->assertJsonStructure(['message']);
    }

    public function test_non_admin_and_inactive_admin_receive_403_json_on_staff_api_endpoints(): void
    {
        $target = $this->createUser($this->apotekerRole, 'apt. Target', 'target@samudrafarma.com');
        $pasien = $this->createUser($this->pasienRole, 'Pasien', 'pasien@samudrafarma.com');
        $apoteker = $this->createUser($this->apotekerRole, 'apt. Aktif', 'apt@samudrafarma.com');
        $inactiveAdmin = $this->createUser($this->adminRole, 'Admin Nonaktif', 'admin.off@samudrafarma.com', null, false);

        foreach ([$pasien, $apoteker, $inactiveAdmin] as $user) {
            $this->actingAs($user)
                ->getJson(route('api.staff.index'))
                ->assertForbidden()
                ->assertJsonStructure(['message']);

            $this->actingAs($user)
                ->getJson(route('api.staff.show', $target))
                ->assertForbidden()
                ->assertJsonStructure(['message']);
        }
    }

    public function test_admin_can_fetch_staff_collection_excluding_patients_and_sensitive_fields(): void
    {
        $admin = $this->createUser($this->adminRole, 'Deniar Admin', 'admin@samudrafarma.com', '081234567890', true);
        $budi = $this->createUser($this->apotekerRole, 'apt. Budi Santoso', 'apt.budi@samudrafarma.com', '081298765432', true);
        PharmacistProfile::create([
            'user_id' => $budi->id,
            'stra_number' => '19920814/STRA-UI/2020',
            'shift' => 'Shift Pagi',
            'experience_label' => '6+ Tahun',
            'specialization' => 'Farmasi Komunitas',
            'is_available' => true,
        ]);
        $inactiveApt = $this->createUser($this->apotekerRole, 'apt. Nonaktif', 'nonaktif@samudrafarma.com', null, false);
        PharmacistProfile::create([
            'user_id' => $inactiveApt->id,
            'stra_number' => '19950101/STRA-UI/2022',
            'is_available' => false,
        ]);
        $this->createUser($this->pasienRole, 'Siti Pasien', 'pasien@samudrafarma.com', '085611223344', true);

        $response = $this->actingAs($admin)->getJson(route('api.staff.index'));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.total', 3)
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonCount(3, 'data')
            ->assertJsonMissingPath('data.data')
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'email',
                        'phone',
                        'is_active',
                        'role' => ['id', 'name', 'slug'],
                        'pharmacist_profile',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total', 'from', 'to', 'filters'],
            ]);

        // Ordering: active first (alphabetical: Deniar Admin, apt. Budi Santoso), then inactive (apt. Nonaktif)
        $data = $response->json('data');
        $this->assertSame(['Deniar Admin', 'apt. Budi Santoso', 'apt. Nonaktif'], array_column($data, 'name'));
        $this->assertNull($data[0]['pharmacist_profile']);
        $this->assertSame('19920814/STRA-UI/2020', $data[1]['pharmacist_profile']['stra_number']);

        // Ensure patient and sensitive attributes are never exposed
        $emails = array_column($data, 'email');
        $this->assertNotContains('pasien@samudrafarma.com', $emails);
        foreach ($data as $item) {
            $this->assertArrayNotHasKey('password', $item);
            $this->assertArrayNotHasKey('remember_token', $item);
        }
    }

    public function test_staff_api_supports_search_role_status_combined_filters_and_pagination(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin.utama@samudrafarma.com', null, true);

        for ($i = 1; $i <= 11; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $apt = $this->createUser(
                $this->apotekerRole,
                "apt. Staf {$num}",
                "staf{$num}@samudrafarma.com",
                null,
                $i !== 11
            );
            PharmacistProfile::create([
                'user_id' => $apt->id,
                'stra_number' => "STRA-API-{$num}",
                'is_available' => $i !== 11,
            ]);
        }

        // Default pagination (10 per page, total 12 staff)
        $this->actingAs($admin)
            ->getJson(route('api.staff.index'))
            ->assertOk()
            ->assertJsonPath('meta.total', 12)
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.last_page', 2)
            ->assertJsonCount(10, 'data');

        // Custom per_page & page=2
        $this->actingAs($admin)
            ->getJson(route('api.staff.index', ['per_page' => 5, 'page' => 2]))
            ->assertOk()
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonPath('meta.per_page', 5)
            ->assertJsonPath('meta.last_page', 3)
            ->assertJsonCount(5, 'data');

        // Search by name & email
        $this->actingAs($admin)
            ->getJson(route('api.staff.index', ['search' => 'Staf 05']))
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.email', 'staf05@samudrafarma.com');

        $this->actingAs($admin)
            ->getJson(route('api.staff.index', ['search' => 'staf07@']))
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.name', 'apt. Staf 07');

        // Filter role=admin & role=apoteker
        $this->actingAs($admin)
            ->getJson(route('api.staff.index', ['role' => 'admin']))
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.role.slug', 'admin');

        // Combined filter: role=apoteker & status=0 & search=staf11
        $this->actingAs($admin)
            ->getJson(route('api.staff.index', ['role' => 'apoteker', 'status' => '0', 'search' => 'staf11']))
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.email', 'staf11@samudrafarma.com')
            ->assertJsonPath('data.0.is_active', false);
    }

    public function test_staff_api_returns_422_json_for_invalid_query_parameters(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');

        $this->actingAs($admin)
            ->getJson(route('api.staff.index', [
                'search' => str_repeat('a', 121),
                'role' => 'pasien',
                'status' => 'aktif',
                'per_page' => 51,
                'page' => 0,
            ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['search', 'role', 'status', 'per_page', 'page']);

        $this->actingAs($admin)
            ->getJson(route('api.staff.index', ['per_page' => 0, 'status' => '2']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['per_page', 'status']);
    }

    public function test_admin_can_fetch_staff_detail_and_receives_404_for_patient_or_missing_id(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com', '081200000001');
        $apoteker = $this->createUser($this->apotekerRole, 'apt. Rina', 'apt.rina@samudrafarma.com', '081200000002');
        PharmacistProfile::create([
            'user_id' => $apoteker->id,
            'stra_number' => '19940522/STRA-UGM/2021',
            'shift' => 'Shift Siang',
            'experience_label' => '4+ Tahun',
            'specialization' => 'Konseling Obat',
            'is_available' => true,
        ]);
        $pasien = $this->createUser($this->pasienRole, 'Siti Pasien', 'pasien@samudrafarma.com');

        // Admin detail
        $adminResp = $this->actingAs($admin)->getJson(route('api.staff.show', $admin));
        $adminResp->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $admin->id)
            ->assertJsonPath('data.role.slug', 'admin')
            ->assertJsonPath('data.pharmacist_profile', null)
            ->assertJsonMissingPath('data.data');
        $this->assertArrayNotHasKey('password', $adminResp->json('data'));
        $this->assertArrayNotHasKey('remember_token', $adminResp->json('data'));

        // Apoteker detail
        $aptResp = $this->actingAs($admin)->getJson(route('api.staff.show', $apoteker));
        $aptResp->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $apoteker->id)
            ->assertJsonPath('data.role.slug', 'apoteker')
            ->assertJsonPath('data.pharmacist_profile.stra_number', '19940522/STRA-UGM/2021')
            ->assertJsonPath('data.pharmacist_profile.shift', 'Shift Siang')
            ->assertJsonPath('data.pharmacist_profile.is_available', true);
        $this->assertArrayNotHasKey('password', $aptResp->json('data'));
        $this->assertArrayNotHasKey('remember_token', $aptResp->json('data'));

        // Patient ID & missing ID must return 404 JSON
        $this->actingAs($admin)
            ->getJson(route('api.staff.show', $pasien))
            ->assertNotFound()
            ->assertJsonStructure(['message']);

        $this->actingAs($admin)
            ->getJson('/api/staf/999999')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    private function createUser(
        Role $role,
        string $name,
        string $email,
        ?string $phone = null,
        bool $isActive = true
    ): User {
        return User::create([
            'role_id' => $role->id,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => Hash::make('password123'),
            'is_active' => $isActive,
        ]);
    }
}
