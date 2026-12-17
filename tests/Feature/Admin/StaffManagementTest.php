<?php

namespace Tests\Feature\Admin;

use App\Models\Consultation;
use App\Models\ConsultationResponse;
use App\Models\ConsultationService;
use App\Models\PharmacistProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffManagementTest extends TestCase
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

    public function test_guest_and_unauthorized_users_cannot_access_create_store_edit_or_update(): void
    {
        $targetStaff = $this->createUser($this->apotekerRole, 'apt. Target', 'target@samudrafarma.com');
        $pasien = $this->createUser($this->pasienRole, 'Pasien', 'pasien@samudrafarma.com');
        $apoteker = $this->createUser($this->apotekerRole, 'Apoteker', 'apoteker@samudrafarma.com');
        $inactiveAdmin = $this->createUser($this->adminRole, 'Admin Nonaktif', 'off@samudrafarma.com', false);

        // Guest redirects to login
        $this->get(route('admin.staff.create'))->assertRedirect(route('login'));
        $this->post(route('admin.staff.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.staff.edit', $targetStaff))->assertRedirect(route('login'));
        $this->put(route('admin.staff.update', $targetStaff), [])->assertRedirect(route('login'));

        foreach ([$pasien, $apoteker, $inactiveAdmin] as $user) {
            $this->actingAs($user)->get(route('admin.staff.create'))->assertForbidden();
            $this->actingAs($user)->post(route('admin.staff.store'), [])->assertForbidden();
            $this->actingAs($user)->get(route('admin.staff.edit', $targetStaff))->assertForbidden();
            $this->actingAs($user)->put(route('admin.staff.update', $targetStaff), [])->assertForbidden();
        }
    }

    public function test_admin_can_create_new_admin_without_mixing_pharmacist_profile(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');

        $this->actingAs($admin)
            ->get(route('admin.staff.create'))
            ->assertOk()
            ->assertSee('Tambah Akun Staf');

        $response = $this->actingAs($admin)->post(route('admin.staff.store'), [
            'name' => 'Hanief Admin Baru',
            'email' => 'hanief.admin@samudrafarma.com',
            'phone' => '081234567899',
            'role_id' => $this->adminRole->id,
            'is_active' => '1',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'stra_number' => 'STRAY-STRA-SHOULD-BE-IGNORED',
        ]);

        $response->assertRedirect(route('admin.staff.index'))
            ->assertSessionHas('success');

        $created = User::where('email', 'hanief.admin@samudrafarma.com')->firstOrFail();

        $this->assertSame($this->adminRole->id, $created->role_id);
        $this->assertTrue($created->is_active);
        $this->assertTrue(Hash::check('secret1234', $created->password));
        $this->assertDatabaseMissing('pharmacist_profiles', ['user_id' => $created->id]);
    }

    public function test_admin_can_create_new_apoteker_with_pharmacist_profile_and_default_availability(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');

        $response = $this->actingAs($admin)->post(route('admin.staff.store'), [
            'name' => 'apt. Sari Lestari, S.Farm.',
            'email' => 'apt.sari@samudrafarma.com',
            'phone' => '081311223344',
            'role_id' => $this->apotekerRole->id,
            'is_active' => '1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'stra_number' => '19960312/STRA-UNPAD/2022',
            'shift' => 'Shift Pagi (07:00 – 14:00 WIB)',
            'experience_label' => '3+ Tahun',
            'specialization' => 'Swamedikasi & Konseling',
        ]);

        $response->assertRedirect(route('admin.staff.index'))
            ->assertSessionHas('success');

        $created = User::with('pharmacistProfile')
            ->where('email', 'apt.sari@samudrafarma.com')
            ->firstOrFail();

        $this->assertSame($this->apotekerRole->id, $created->role_id);
        $this->assertNotNull($created->pharmacistProfile);
        $this->assertSame('19960312/STRA-UNPAD/2022', $created->pharmacistProfile->stra_number);
        $this->assertSame('Shift Pagi (07:00 – 14:00 WIB)', $created->pharmacistProfile->shift);
        $this->assertSame('3+ Tahun', $created->pharmacistProfile->experience_label);
        $this->assertSame('Swamedikasi & Konseling', $created->pharmacistProfile->specialization);
        $this->assertTrue($created->pharmacistProfile->is_available);
    }

    public function test_store_validation_rejects_duplicate_email_weak_password_patient_role_and_invalid_stra(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');
        $existingApt = $this->createUser($this->apotekerRole, 'apt. Existing', 'existing@samudrafarma.com');
        PharmacistProfile::create([
            'user_id' => $existingApt->id,
            'stra_number' => 'STRA-EXIST-001',
            'is_available' => true,
        ]);

        // Duplicate email, short password, mismatched confirmation, patient role
        $this->actingAs($admin)
            ->post(route('admin.staff.store'), [
                'name' => 'Invalid User',
                'email' => 'existing@samudrafarma.com',
                'role_id' => $this->pasienRole->id,
                'is_active' => '1',
                'password' => '123',
                'password_confirmation' => '456',
            ])
            ->assertSessionHasErrors(['email', 'role_id', 'password']);

        // Missing STRA for apoteker
        $this->actingAs($admin)
            ->post(route('admin.staff.store'), [
                'name' => 'Apoteker Tanpa STRA',
                'email' => 'nostra@samudrafarma.com',
                'role_id' => $this->apotekerRole->id,
                'is_active' => '1',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'stra_number' => '',
            ])
            ->assertSessionHasErrors(['stra_number']);

        // Duplicate STRA for apoteker
        $this->actingAs($admin)
            ->post(route('admin.staff.store'), [
                'name' => 'Apoteker Duplikat STRA',
                'email' => 'dupstra@samudrafarma.com',
                'role_id' => $this->apotekerRole->id,
                'is_active' => '1',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'stra_number' => 'STRA-EXIST-001',
            ])
            ->assertSessionHasErrors(['stra_number']);
    }

    public function test_admin_can_edit_staff_ignoring_own_unique_fields_and_preserving_password_when_blank(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');
        $budi = $this->createUser($this->apotekerRole, 'apt. Budi', 'apt.budi@samudrafarma.com');
        PharmacistProfile::create([
            'user_id' => $budi->id,
            'stra_number' => 'STRA-BUDI-01',
            'shift' => 'Shift Pagi',
            'is_available' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.staff.edit', $budi))
            ->assertOk()
            ->assertSee('STRA-BUDI-01');

        // Edit without changing password, keeping own email & STRA
        $this->actingAs($admin)
            ->put(route('admin.staff.update', $budi), [
                'name' => 'apt. Budi Santoso Updated',
                'email' => 'apt.budi@samudrafarma.com',
                'phone' => '089988776655',
                'role_id' => $this->apotekerRole->id,
                'is_active' => '1',
                'password' => '',
                'password_confirmation' => '',
                'stra_number' => 'STRA-BUDI-01',
                'shift' => 'Shift Siang',
                'experience_label' => '7+ Tahun',
                'specialization' => 'Farmasi Klinis',
                'is_available' => '0',
            ])
            ->assertRedirect(route('admin.staff.index'))
            ->assertSessionHas('success');

        $budi->refresh()->load('pharmacistProfile');
        $this->assertSame('apt. Budi Santoso Updated', $budi->name);
        $this->assertSame('089988776655', $budi->phone);
        $this->assertTrue(Hash::check('password123', $budi->password));
        $this->assertSame('Shift Siang', $budi->pharmacistProfile->shift);
        $this->assertSame('7+ Tahun', $budi->pharmacistProfile->experience_label);
        $this->assertSame('Farmasi Klinis', $budi->pharmacistProfile->specialization);
        $this->assertFalse($budi->pharmacistProfile->is_available);

        // Edit with new password (must not double-hash)
        $this->actingAs($admin)
            ->put(route('admin.staff.update', $budi), [
                'name' => 'apt. Budi Santoso Updated',
                'email' => 'apt.budi@samudrafarma.com',
                'role_id' => $this->apotekerRole->id,
                'is_active' => '1',
                'password' => 'newpass1234',
                'password_confirmation' => 'newpass1234',
                'stra_number' => 'STRA-BUDI-01',
                'is_available' => '1',
            ])
            ->assertRedirect(route('admin.staff.index'));

        $this->assertTrue(Hash::check('newpass1234', $budi->fresh()->password));
    }

    public function test_admin_can_change_role_between_admin_and_apoteker_when_no_consultation_history(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');
        $staffAdmin = $this->createUser($this->adminRole, 'Staf Admin', 'staf.admin@samudrafarma.com');

        // Admin -> Apoteker creates pharmacist_profile
        $this->actingAs($admin)
            ->put(route('admin.staff.update', $staffAdmin), [
                'name' => 'apt. Staf Promoted',
                'email' => 'staf.admin@samudrafarma.com',
                'role_id' => $this->apotekerRole->id,
                'is_active' => '1',
                'stra_number' => 'STRA-PROMOTED-01',
                'shift' => 'Shift Sore',
                'is_available' => '1',
            ])
            ->assertRedirect(route('admin.staff.index'));

        $staffAdmin->refresh()->load('role', 'pharmacistProfile');
        $this->assertSame('apoteker', $staffAdmin->role->slug);
        $this->assertNotNull($staffAdmin->pharmacistProfile);
        $this->assertSame('STRA-PROMOTED-01', $staffAdmin->pharmacistProfile->stra_number);

        // Apoteker (without consultation_responses) -> Admin removes pharmacist_profile
        $this->actingAs($admin)
            ->put(route('admin.staff.update', $staffAdmin), [
                'name' => 'Staf Demoted Admin',
                'email' => 'staf.admin@samudrafarma.com',
                'role_id' => $this->adminRole->id,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.staff.index'));

        $staffAdmin->refresh()->load('role');
        $this->assertSame('admin', $staffAdmin->role->slug);
        $this->assertDatabaseMissing('pharmacist_profiles', ['user_id' => $staffAdmin->id]);
    }

    public function test_cannot_change_apoteker_to_admin_if_pharmacist_has_consultation_responses(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');
        $pasien = $this->createUser($this->pasienRole, 'Siti', 'siti@samudrafarma.com');
        $apoteker = $this->createUser($this->apotekerRole, 'apt. Rina', 'apt.rina@samudrafarma.com');
        PharmacistProfile::create([
            'user_id' => $apoteker->id,
            'stra_number' => 'STRA-RINA-01',
            'is_available' => true,
        ]);

        $service = ConsultationService::create([
            'name' => 'Informasi Obat',
            'slug' => 'informasi-obat',
            'requires_screening' => false,
        ]);

        $consultation = Consultation::create([
            'code' => 'KSL-TEST-001',
            'user_id' => $pasien->id,
            'service_id' => $service->id,
            'complaint' => 'Tanya dosis obat',
            'has_red_flag' => false,
            'status' => 'ditanggapi',
        ]);

        ConsultationResponse::create([
            'consultation_id' => $consultation->id,
            'pharmacist_id' => $apoteker->id,
            'response_type' => 'informasi',
            'message' => 'Minum sesuai anjuran.',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.staff.update', $apoteker), [
                'name' => 'apt. Rina',
                'email' => 'apt.rina@samudrafarma.com',
                'role_id' => $this->adminRole->id,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors(['role_id']);

        $apoteker->refresh()->load('role', 'pharmacistProfile');
        $this->assertSame('apoteker', $apoteker->role->slug);
        $this->assertNotNull($apoteker->pharmacistProfile);
    }

    public function test_admin_cannot_self_lockout_and_cannot_edit_patient_via_staff_routes(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');
        $pasien = $this->createUser($this->pasienRole, 'Pasien', 'pasien@samudrafarma.com');

        // Self-lockout attempts blocked
        $this->actingAs($admin)
            ->put(route('admin.staff.update', $admin), [
                'name' => 'Admin Utama',
                'email' => 'admin@samudrafarma.com',
                'role_id' => $this->apotekerRole->id,
                'is_active' => '0',
                'stra_number' => 'STRA-SELF-01',
            ])
            ->assertSessionHasErrors(['is_active', 'role_id']);

        $admin->refresh()->load('role');
        $this->assertTrue($admin->is_active);
        $this->assertSame('admin', $admin->role->slug);

        // Admin CAN update own name, email, phone while staying active Admin
        $this->actingAs($admin)
            ->put(route('admin.staff.update', $admin), [
                'name' => 'Admin Utama Updated',
                'email' => 'admin.baru@samudrafarma.com',
                'phone' => '081122334455',
                'role_id' => $this->adminRole->id,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.staff.index'))
            ->assertSessionHas('success');

        $admin->refresh();
        $this->assertSame('Admin Utama Updated', $admin->name);
        $this->assertSame('admin.baru@samudrafarma.com', $admin->email);
        $this->assertSame('081122334455', $admin->phone);

        // Editing patient via staff endpoints returns 404
        $this->actingAs($admin)->get(route('admin.staff.edit', $pasien))->assertNotFound();
        $this->actingAs($admin)->put(route('admin.staff.update', $pasien), [
            'name' => 'Pasien Hacked',
            'email' => 'pasien@samudrafarma.com',
            'role_id' => $this->adminRole->id,
            'is_active' => '1',
        ])->assertNotFound();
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
