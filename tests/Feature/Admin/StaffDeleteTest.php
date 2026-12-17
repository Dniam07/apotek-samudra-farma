<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Consultation;
use App\Models\ConsultationResponse;
use App\Models\ConsultationService;
use App\Models\PharmacistProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffDeleteTest extends TestCase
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

    public function test_guest_and_unauthorized_users_cannot_delete_staff(): void
    {
        $target = $this->createUser($this->apotekerRole, 'apt. Target', 'target@samudrafarma.com');
        $pasien = $this->createUser($this->pasienRole, 'Pasien', 'pasien@samudrafarma.com');
        $apoteker = $this->createUser($this->apotekerRole, 'apt. Lain', 'apt.lain@samudrafarma.com');
        $inactiveAdmin = $this->createUser($this->adminRole, 'Admin Nonaktif', 'admin.off@samudrafarma.com', false);

        // 1. Guest ditolak
        $this->delete(route('admin.staff.destroy', $target))
            ->assertRedirect(route('login'));

        // 2-4. Pasien, Apoteker, Admin nonaktif ditolak
        $this->actingAs($pasien)->delete(route('admin.staff.destroy', $target))->assertForbidden();
        $this->actingAs($apoteker)->delete(route('admin.staff.destroy', $target))->assertForbidden();
        $this->actingAs($inactiveAdmin)->delete(route('admin.staff.destroy', $target))->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_admin_can_delete_another_admin_without_protected_relations(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');
        $otherAdmin = $this->createUser($this->adminRole, 'Admin Kedua', 'admin2@samudrafarma.com');

        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);

        $this->actingAs($admin)
            ->delete(route('admin.staff.destroy', $otherAdmin))
            ->assertRedirect(route('admin.staff.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $otherAdmin->id]);
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_delete_apoteker_without_protected_relations_and_cleans_pharmacist_profile(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');
        $apoteker = $this->createUser($this->apotekerRole, 'apt. Baru', 'apt.baru@samudrafarma.com');
        $profile = PharmacistProfile::create([
            'user_id' => $apoteker->id,
            'stra_number' => 'STRA-DEL-001',
            'shift' => 'Shift Pagi',
            'is_available' => true,
        ]);

        $this->assertDatabaseHas('users', ['id' => $apoteker->id]);
        $this->assertDatabaseHas('pharmacist_profiles', ['id' => $profile->id, 'user_id' => $apoteker->id]);

        $this->actingAs($admin)
            ->delete(route('admin.staff.destroy', $apoteker))
            ->assertRedirect(route('admin.staff.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $apoteker->id]);
        $this->assertDatabaseMissing('pharmacist_profiles', ['id' => $profile->id]);
        $this->assertDatabaseMissing('pharmacist_profiles', ['user_id' => $apoteker->id]);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)
            ->delete(route('admin.staff.destroy', $admin))
            ->assertRedirect(route('admin.staff.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'is_active' => true]);
    }

    public function test_deleting_patient_account_via_staff_endpoint_returns_404_and_preserves_data(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');
        $pasien = $this->createUser($this->pasienRole, 'Siti Pasien', 'siti@samudrafarma.com');

        $this->assertDatabaseHas('users', ['id' => $pasien->id]);

        $this->actingAs($admin)
            ->delete(route('admin.staff.destroy', $pasien))
            ->assertNotFound();

        $this->assertDatabaseHas('users', ['id' => $pasien->id]);
    }

    public function test_cannot_delete_apoteker_with_consultation_responses(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');
        $pasien = $this->createUser($this->pasienRole, 'Siti Pasien', 'siti@samudrafarma.com');
        $apoteker = $this->createUser($this->apotekerRole, 'apt. Budi', 'apt.budi@samudrafarma.com');
        $profile = PharmacistProfile::create([
            'user_id' => $apoteker->id,
            'stra_number' => 'STRA-RESP-001',
            'is_available' => true,
        ]);

        $service = ConsultationService::create([
            'name' => 'Informasi Obat',
            'slug' => 'informasi-obat',
            'requires_screening' => false,
        ]);

        $consultation = Consultation::create([
            'code' => 'KSL-DEL-001',
            'user_id' => $pasien->id,
            'service_id' => $service->id,
            'complaint' => 'Tanya dosis obat',
            'has_red_flag' => false,
            'status' => 'ditanggapi',
        ]);

        $responseRecord = ConsultationResponse::create([
            'consultation_id' => $consultation->id,
            'pharmacist_id' => $apoteker->id,
            'response_type' => 'informasi',
            'message' => 'Gunakan sesuai takaran.',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.staff.destroy', $apoteker))
            ->assertRedirect(route('admin.staff.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $apoteker->id]);
        $this->assertDatabaseHas('pharmacist_profiles', ['id' => $profile->id]);
        $this->assertDatabaseHas('consultation_responses', ['id' => $responseRecord->id, 'pharmacist_id' => $apoteker->id]);
    }

    public function test_cannot_delete_staff_who_authored_articles(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');
        $apoteker = $this->createUser($this->apotekerRole, 'apt. Penulis', 'apt.penulis@samudrafarma.com');
        $profile = PharmacistProfile::create([
            'user_id' => $apoteker->id,
            'stra_number' => 'STRA-ART-001',
            'is_available' => true,
        ]);

        $category = ArticleCategory::create([
            'name' => 'Edukasi Farmasi',
            'slug' => 'edukasi-farmasi',
        ]);

        $article = Article::create([
            'article_category_id' => $category->id,
            'author_id' => $apoteker->id,
            'title' => 'Panduan Obat Aman',
            'slug' => 'panduan-obat-aman',
            'excerpt' => 'Ringkasan panduan obat.',
            'content' => 'Konten lengkap panduan obat.',
            'read_time' => 5,
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.staff.destroy', $apoteker))
            ->assertRedirect(route('admin.staff.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $apoteker->id]);
        $this->assertDatabaseHas('pharmacist_profiles', ['id' => $profile->id]);
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'author_id' => $apoteker->id]);
    }

    public function test_cannot_delete_staff_who_submitted_consultations(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Utama', 'admin@samudrafarma.com');
        $staffAdmin = $this->createUser($this->adminRole, 'Admin Uji', 'admin.uji@samudrafarma.com');

        $service = ConsultationService::create([
            'name' => 'Swamedikasi',
            'slug' => 'swamedikasi',
            'requires_screening' => true,
        ]);

        $consultation = Consultation::create([
            'code' => 'KSL-DEL-002',
            'user_id' => $staffAdmin->id,
            'service_id' => $service->id,
            'complaint' => 'Keluhan uji konsultasi oleh staf',
            'has_red_flag' => false,
            'status' => 'menunggu',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.staff.destroy', $staffAdmin))
            ->assertRedirect(route('admin.staff.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $staffAdmin->id]);
        $this->assertDatabaseHas('consultations', ['id' => $consultation->id, 'user_id' => $staffAdmin->id]);
    }

    public function test_index_renders_dynamic_delete_form_and_hides_delete_button_for_self(): void
    {
        $admin = $this->createUser($this->adminRole, 'Admin Login', 'admin.login@samudrafarma.com');
        $otherAdmin = $this->createUser($this->adminRole, 'Admin Lain', 'admin.lain@samudrafarma.com');

        $destroyUrlForOther = route('admin.staff.destroy', $otherAdmin);
        $destroyUrlForSelf = route('admin.staff.destroy', $admin);

        $this->actingAs($admin)
            ->get(route('admin.staff.index'))
            ->assertOk()
            ->assertSee('id="form-confirm-delete"', false)
            ->assertSee('data-delete-url="' . $destroyUrlForOther . '"', false)
            ->assertDontSee('data-delete-url="' . $destroyUrlForSelf . '"', false);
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
