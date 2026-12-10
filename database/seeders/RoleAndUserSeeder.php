<?php

namespace Database\Seeders;

use App\Models\PharmacistProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin', 'description' => 'Pengelola data obat, artikel kesehatan, dan akun staf apotek.']
        );

        $apotekerRole = Role::updateOrCreate(
            ['slug' => 'apoteker'],
            ['name' => 'Apoteker', 'description' => 'Tenaga kefarmasian penanggung jawab konsultasi dan edukasi pasien.']
        );

        $pasienRole = Role::updateOrCreate(
            ['slug' => 'pasien'],
            ['name' => 'Pasien', 'description' => 'Pengguna umum yang dapat mengakses katalog, artikel, dan konsultasi online.']
        );

        // Admin
        User::updateOrCreate(
            ['email' => 'admin@samudrafarma.com'],
            [
                'role_id' => $adminRole->id,
                'name' => "Deniar Aufan Ni'am",
                'password' => Hash::make('password123'),
                'phone' => '081234567890',
                'is_active' => true,
            ]
        );

        // Apoteker 1 (sesuai Figma)
        $budi = User::updateOrCreate(
            ['email' => 'apt.budi@samudrafarma.com'],
            [
                'role_id' => $apotekerRole->id,
                'name' => 'apt. Budi Santoso, S.Farm.',
                'password' => Hash::make('password123'),
                'phone' => '081298765432',
                'is_active' => true,
            ]
        );

        PharmacistProfile::updateOrCreate(
            ['user_id' => $budi->id],
            [
                'stra_number' => '19920814/STRA-UI/2020',
                'shift' => 'Shift Pagi (07:00 – 14:00 WIB)',
                'experience_label' => '6+ Tahun',
                'specialization' => 'Farmasi Komunitas & Anak',
                'is_available' => true,
            ]
        );

        // Apoteker 2 (sesuai Figma)
        $rina = User::updateOrCreate(
            ['email' => 'apt.rina@samudrafarma.com'],
            [
                'role_id' => $apotekerRole->id,
                'name' => 'apt. Rina Wijaya, S.Farm.',
                'password' => Hash::make('password123'),
                'phone' => '081355667788',
                'is_active' => true,
            ]
        );

        PharmacistProfile::updateOrCreate(
            ['user_id' => $rina->id],
            [
                'stra_number' => '19940522/STRA-UGM/2021',
                'shift' => 'Shift Siang (14:00 – 22:00 WIB)',
                'experience_label' => '4+ Tahun',
                'specialization' => 'Konseling Obat & Swamedikasi',
                'is_available' => true,
            ]
        );

        // Sample Pasien
        User::updateOrCreate(
            ['email' => 'pasien@samudrafarma.com'],
            [
                'role_id' => $pasienRole->id,
                'name' => 'Siti Aminah',
                'password' => Hash::make('password123'),
                'phone' => '085611223344',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'rizky@samudrafarma.com'],
            [
                'role_id' => $pasienRole->id,
                'name' => 'Rizky Pratama',
                'password' => Hash::make('password123'),
                'phone' => '085799887766',
                'is_active' => true,
            ]
        );
    }
}
