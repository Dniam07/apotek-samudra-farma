<?php

namespace Tests\Feature;

use App\Models\PharmacistProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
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

    public function test_guest_is_redirected_to_login_on_all_profile_endpoints(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
        $this->put(route('profile.update'), [])->assertRedirect(route('login'));
        $this->put(route('profile.password.update'), [])->assertRedirect(route('login'));
    }

    public function test_inactive_users_and_unpermitted_roles_are_forbidden_on_profile_endpoints(): void
    {
        $inactiveAdmin = $this->createUser($this->adminRole, 'Admin Nonaktif', 'admin.off@samudrafarma.com', null, false);
        $inactiveApoteker = $this->createUser($this->apotekerRole, 'apt. Nonaktif', 'apt.off@samudrafarma.com', null, false);
        $inactivePasien = $this->createUser($this->pasienRole, 'Pasien Nonaktif', 'pasien.off@samudrafarma.com', null, false);

        $unknownRole = Role::create([
            'name' => 'Tamu Khusus',
            'slug' => 'guest-custom',
            'description' => 'Role tidak diizinkan',
        ]);
        $unpermittedUser = $this->createUser($unknownRole, 'User Terlarang', 'other@samudrafarma.com');

        foreach ([$inactiveAdmin, $inactiveApoteker, $inactivePasien, $unpermittedUser] as $user) {
            $this->actingAs($user)->get(route('profile.edit'))->assertForbidden();
            $this->actingAs($user)->put(route('profile.update'), [
                'name' => 'Changed',
                'email' => $user->email,
            ])->assertForbidden();
            $this->actingAs($user)->put(route('profile.password.update'), [
                'current_password' => 'password123',
                'password' => 'newpass123',
                'password_confirmation' => 'newpass123',
            ])->assertForbidden();
        }
    }

    public function test_active_users_see_dynamic_profile_with_role_appropriate_layout(): void
    {
        $admin = $this->createUser($this->adminRole, 'Hanief Admin', 'hanief.admin@samudrafarma.com', '081111111111');
        $apoteker = $this->createUser($this->apotekerRole, 'apt. Budi Santoso', 'apt.budi@samudrafarma.com', '082222222222');
        $pasien = $this->createUser($this->pasienRole, 'Siti Aminah', 'siti@samudrafarma.com', '083333333333');

        // Admin uses layouts.admin
        $this->actingAs($admin)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertViewIs('profile.edit')
            ->assertSee('class="admin-sidebar"', false)
            ->assertSee('value="Hanief Admin"', false)
            ->assertSee('value="hanief.admin@samudrafarma.com"', false)
            ->assertSee('value="081111111111"', false)
            ->assertDontSee('class="site-footer"', false)
            ->assertDontSee('Informasi Profesional Apoteker');

        // Apoteker uses layouts.admin
        $this->actingAs($apoteker)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertViewIs('profile.edit')
            ->assertSee('class="admin-sidebar"', false)
            ->assertSee('value="apt. Budi Santoso"', false)
            ->assertSee('value="apt.budi@samudrafarma.com"', false)
            ->assertDontSee('class="site-footer"', false);

        // Pasien uses layouts.app
        $this->actingAs($pasien)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertViewIs('profile.edit')
            ->assertSee('class="site-navbar"', false)
            ->assertSee('class="site-footer"', false)
            ->assertSee('value="Siti Aminah"', false)
            ->assertSee('value="siti@samudrafarma.com"', false)
            ->assertSee('value="083333333333"', false)
            ->assertDontSee('class="admin-sidebar"', false)
            ->assertDontSee("Deniar Aufan Ni'am", false);
    }

    public function test_apoteker_sees_read_only_professional_profile_and_handles_missing_profile_gracefully(): void
    {
        $apotekerWithProfile = $this->createUser($this->apotekerRole, 'apt. Rina', 'apt.rina@samudrafarma.com');
        PharmacistProfile::create([
            'user_id' => $apotekerWithProfile->id,
            'stra_number' => '19940522/STRA-UGM/2021',
            'shift' => 'Shift Siang (14:00 – 22:00 WIB)',
            'experience_label' => '4+ Tahun',
            'specialization' => 'Konseling Obat & Swamedikasi',
            'is_available' => false,
        ]);

        $this->actingAs($apotekerWithProfile)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Informasi Profesional Apoteker')
            ->assertSee('Read-Only')
            ->assertSee('19940522/STRA-UGM/2021')
            ->assertSee('Shift Siang (14:00 – 22:00 WIB)')
            ->assertSee('4+ Tahun')
            ->assertSee('Konseling Obat &amp; Swamedikasi', false)
            ->assertSee('Tidak Tersedia Sementara')
            ->assertDontSee('name="stra_number"', false)
            ->assertDontSee('name="shift"', false)
            ->assertDontSee('name="experience_label"', false)
            ->assertDontSee('name="specialization"', false)
            ->assertDontSee('name="is_available"', false);

        $apotekerWithoutProfile = $this->createUser($this->apotekerRole, 'apt. Baru', 'apt.baru@samudrafarma.com');

        $this->actingAs($apotekerWithoutProfile)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Informasi Profesional Apoteker')
            ->assertSee('Data profil profesional Apoteker belum tersedia');
    }

    public function test_all_roles_can_update_own_profile_and_blank_phone_becomes_null(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Lama', 'admin@samudrafarma.com', '081234567890');
        $apoteker = $this->createUser($this->apotekerRole, 'apt. Lama', 'apt@samudrafarma.com', '081298765432');
        $pasien = $this->createUser($this->pasienRole, 'Pasien Lama', 'pasien@samudrafarma.com', '085611223344');

        // Admin updates name & phone while keeping own email
        $this->actingAs($admin)
            ->put(route('profile.update'), [
                'name' => 'Admin Baru',
                'email' => 'admin@samudrafarma.com',
                'phone' => '   ',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $admin->refresh();
        $this->assertSame('Admin Baru', $admin->name);
        $this->assertSame('admin@samudrafarma.com', $admin->email);
        $this->assertNull($admin->phone);

        // Apoteker updates profile
        $this->actingAs($apoteker)
            ->put(route('profile.update'), [
                'name' => 'apt. Baru',
                'email' => 'apt.baru@samudrafarma.com',
                'phone' => '089911223344',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success');

        $apoteker->refresh();
        $this->assertSame('apt. Baru', $apoteker->name);
        $this->assertSame('apt.baru@samudrafarma.com', $apoteker->email);
        $this->assertSame('089911223344', $apoteker->phone);

        // Pasien updates profile
        $this->actingAs($pasien)
            ->put(route('profile.update'), [
                'name' => 'Pasien Baru',
                'email' => 'pasien.baru@samudrafarma.com',
                'phone' => '087755667788',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success');

        $pasien->refresh();
        $this->assertSame('Pasien Baru', $pasien->name);
        $this->assertSame('pasien.baru@samudrafarma.com', $pasien->email);
        $this->assertSame('087755667788', $pasien->phone);
    }

    public function test_profile_update_validation_rejects_invalid_inputs_and_duplicate_email(): void
    {
        $user = $this->createUser($this->pasienRole, 'Siti', 'siti@samudrafarma.com', '081200000001');
        $otherUser = $this->createUser($this->adminRole, 'Admin Lain', 'taken@samudrafarma.com', '081200000002');

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'name' => '',
                'email' => 'taken@samudrafarma.com',
                'phone' => str_repeat('8', 21),
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Siti Valid',
                'email' => 'bukan-email-valid',
                'phone' => '081200000001',
            ])
            ->assertSessionHasErrors(['email']);

        $user->refresh();
        $otherUser->refresh();
        $this->assertSame('Siti', $user->name);
        $this->assertSame('siti@samudrafarma.com', $user->email);
        $this->assertSame('taken@samudrafarma.com', $otherUser->email);
    }

    public function test_profile_update_ignores_forbidden_fields_pharmacist_data_and_other_user_id(): void
    {
        $apoteker = $this->createUser($this->apotekerRole, 'apt. Budi', 'apt.budi@samudrafarma.com', '081298765432');
        $profile = PharmacistProfile::create([
            'user_id' => $apoteker->id,
            'stra_number' => 'STRA-IMMUTABLE-01',
            'shift' => 'Shift Pagi',
            'experience_label' => '6+ Tahun',
            'specialization' => 'Farmasi Komunitas',
            'is_available' => true,
        ]);
        $otherUser = $this->createUser($this->pasienRole, 'Target Lain', 'target@samudrafarma.com', '085500000000');

        $this->actingAs($apoteker)
            ->put(route('profile.update'), [
                'id' => $otherUser->id,
                'user_id' => $otherUser->id,
                'name' => 'apt. Budi Edited',
                'email' => 'apt.budi@samudrafarma.com',
                'phone' => '081299990000',
                'role_id' => $this->adminRole->id,
                'is_active' => 0,
                'password' => 'hackedpassword',
                'stra_number' => 'STRA-HACKED',
                'shift' => 'Shift Malam',
                'experience_label' => '99 Tahun',
                'specialization' => 'Hacked',
                'is_available' => 0,
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success');

        $apoteker->refresh();
        $profile->refresh();
        $otherUser->refresh();

        $this->assertSame($this->apotekerRole->id, $apoteker->role_id);
        $this->assertTrue($apoteker->is_active);
        $this->assertTrue(Hash::check('password123', $apoteker->password));

        $this->assertSame('STRA-IMMUTABLE-01', $profile->stra_number);
        $this->assertSame('Shift Pagi', $profile->shift);
        $this->assertSame('6+ Tahun', $profile->experience_label);
        $this->assertSame('Farmasi Komunitas', $profile->specialization);
        $this->assertTrue($profile->is_available);

        // Other user untouched and no user-ID route parameter exists
        $this->assertSame('Target Lain', $otherUser->name);
        $this->assertSame('target@samudrafarma.com', $otherUser->email);
        $this->actingAs($apoteker)->put('/profil/' . $otherUser->id, ['name' => 'Hack'])->assertNotFound();
    }

    public function test_all_roles_can_update_password_with_single_hash_and_valid_current_password(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin', 'admin@samudrafarma.com');
        $apoteker = $this->createUser($this->apotekerRole, 'Apoteker', 'apt@samudrafarma.com');
        $pasien = $this->createUser($this->pasienRole, 'Pasien', 'pasien@samudrafarma.com');

        foreach ([$admin, $apoteker, $pasien] as $index => $user) {
            $newPassword = "newpassword{$index}89";

            $this->actingAs($user)
                ->put(route('profile.password.update'), [
                    'current_password' => 'password123',
                    'password' => $newPassword,
                    'password_confirmation' => $newPassword,
                ])
                ->assertRedirect(route('profile.edit'))
                ->assertSessionHasNoErrors()
                ->assertSessionHas('success');

            $user->refresh();
            $this->assertTrue(Hash::check($newPassword, $user->password));
            $this->assertFalse(Hash::check('password123', $user->password));
        }
    }

    public function test_password_update_rejects_wrong_current_password_short_or_mismatched_password_and_never_flashes_old_input(): void
    {
        $user = $this->createUser($this->pasienRole, 'Pasien', 'pasien@samudrafarma.com');

        // Wrong current password
        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.password.update'), [
                'current_password' => 'salah1234',
                'password' => 'validnewpass123',
                'password_confirmation' => 'validnewpass123',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors(['current_password']);

        $this->assertFalse(session()->hasOldInput('current_password'));
        $this->assertFalse(session()->hasOldInput('password'));
        $this->assertFalse(session()->hasOldInput('password_confirmation'));
        $this->assertTrue(Hash::check('password123', $user->fresh()->password));

        // Short password & mismatched confirmation
        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.password.update'), [
                'current_password' => 'password123',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors(['password']);

        $this->assertFalse(session()->hasOldInput('current_password'));
        $this->assertFalse(session()->hasOldInput('password'));
        $this->assertFalse(session()->hasOldInput('password_confirmation'));
        $this->assertTrue(Hash::check('password123', $user->fresh()->password));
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
            'password' => 'password123',
            'is_active' => $isActive,
        ]);
    }
}
