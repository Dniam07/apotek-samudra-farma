<?php

namespace Database\Seeders;

use App\Models\Consultation;
use App\Models\ConsultationResponse;
use App\Models\ConsultationService;
use App\Models\Medicine;
use App\Models\RedFlagSymptom;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConsultationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Master 4 Jenis Layanan Konsultasi (sesuai alur Pak Toni)
        $swamed = ConsultationService::updateOrCreate(
            ['slug' => 'swamedikasi'],
            [
                'name' => 'Swamedikasi',
                'description' => 'Rekomendasi obat bebas/terbatas (OTC) untuk keluhan ringan melalui Gateway Screening tanda bahaya.',
                'requires_screening' => true,
            ]
        );

        $pio = ConsultationService::updateOrCreate(
            ['slug' => 'informasi-obat'],
            [
                'name' => 'Informasi Obat (PIO)',
                'description' => 'Pertanyaan seputar dosis (termasuk hitung dosis anak), aturan pakai, penyimpanan, dan efek samping obat.',
                'requires_screening' => false,
            ]
        );

        ConsultationService::updateOrCreate(
            ['slug' => 'konseling'],
            [
                'name' => 'Konseling Obat',
                'description' => 'Pendampingan kepatuhan minum obat kronis, antibiotik, serta pengecekan interaksi antar obat.',
                'requires_screening' => false,
            ]
        );

        ConsultationService::updateOrCreate(
            ['slug' => 'edukasi'],
            [
                'name' => 'Edukasi Kesehatan',
                'description' => 'Edukasi cara pakai sediaan khusus (tetes mata, sirup/pipet, inhaler) dan pencegahan penyakit.',
                'requires_screening' => false,
            ]
        );

        // 2. Master Gejala Tanda Bahaya (Gateway Screening Swamedikasi)
        $redFlags = [
            ['name' => 'Sesak napas berat atau nyeri dada menjalar', 'advice' => 'Segera menuju IGD atau fasilitas kesehatan terdekat untuk evaluasi medis darurat.'],
            ['name' => 'Demam tinggi (> 38.5°C) berlangsung lebih dari 3 hari', 'advice' => 'Perlu pemeriksaan dokter dan cek laboratorium untuk menyingkirkan infeksi serius (DBD/tifus).'],
            ['name' => 'Kejang, kaku kuduk, atau penurunan kesadaran', 'advice' => 'Kondisi darurat medis — segera bawa pasien ke IGD rumah sakit terdekat.'],
            ['name' => 'Reaksi alergi berat (bengkak wajah/bibir atau ruam menyebar cepat)', 'advice' => 'Hentikan obat yang dicurigai dan segera periksa ke dokter/IGD.'],
            ['name' => 'Muntah terus-menerus, diare berdarah, atau tanda dehidrasi berat', 'advice' => 'Memerlukan evaluasi medis langsung dan penanganan cairan oleh dokter.'],
            ['name' => 'Pasien bayi usia < 6 bulan atau ibu hamil dengan keluhan berat', 'advice' => 'Swamedikasi tidak disarankan — konsultasikan langsung ke dokter anak atau dokter kandungan.'],
        ];

        $rfModels = [];
        foreach ($redFlags as $rf) {
            $rfModels[] = RedFlagSymptom::updateOrCreate(['name' => $rf['name']], [
                'advice' => $rf['advice'],
                'is_active' => true,
            ]);
        }

        // 3. Contoh Data Konsultasi (3 status: menunggu, ditanggapi, rujukan_medis)
        $siti = User::where('email', 'pasien@samudrafarma.com')->first();
        $rizky = User::where('email', 'rizky@samudrafarma.com')->first();
        $budi = User::where('email', 'apt.budi@samudrafarma.com')->first();
        $paracetamolSirup = Medicine::where('slug', 'paracetamol-sirup-120mg')->first();
        $paracetamol = Medicine::where('slug', 'paracetamol-500mg')->first();

        // Contoh 1: Ditanggapi Apoteker
        $c1 = Consultation::updateOrCreate(
            ['code' => 'KSL-20261210-001'],
            [
                'user_id' => $siti->id,
                'service_id' => $pio->id,
                'medicine_id' => $paracetamolSirup?->id,
                'patient_age' => 5,
                'patient_weight_kg' => 18.00,
                'allergies' => 'Tidak ada',
                'current_medications' => 'Belum minum obat',
                'complaint' => 'Anak saya usia 5 tahun (BB 18 kg) demam 38°C sejak semalam. Berapa takaran Paracetamol Sirup yang aman?',
                'has_red_flag' => false,
                'status' => 'ditanggapi',
            ]
        );

        ConsultationResponse::updateOrCreate(
            ['consultation_id' => $c1->id],
            [
                'pharmacist_id' => $budi->id,
                'response_type' => 'rekomendasi',
                'message' => 'Berdasarkan berat badan anak 18 kg, dosis aman Paracetamol adalah 180–270 mg per kali minum. Untuk sediaan Paracetamol Sirup 120mg/5ml, Ibu dapat memberikan 7,5 ml (1,5 sendok takar) setiap 4–6 jam bila demam, maksimal 4 kali dalam 24 jam. Pastikan anak cukup minum air putih dan istirahat.',
                'recommended_medicine_id' => $paracetamolSirup?->id,
                'dosage_instruction' => '3–4 kali sehari 7,5 ml (1,5 sendok takar) sesudah makan bila demam.',
            ]
        );

        // Contoh 2: Menunggu Tanggapan Apoteker
        Consultation::updateOrCreate(
            ['code' => 'KSL-20261210-002'],
            [
                'user_id' => $rizky->id,
                'service_id' => $swamed->id,
                'medicine_id' => $paracetamol?->id,
                'patient_age' => 28,
                'patient_weight_kg' => 68.00,
                'allergies' => 'Tidak ada',
                'current_medications' => 'Vitamin C 1000mg',
                'complaint' => 'Pusing dan badan pegal sejak kemarin sore, demam ringan 37.8°C. Apakah aman minum Paracetamol 500mg bersamaan dengan Vitamin C?',
                'has_red_flag' => false,
                'status' => 'menunggu',
            ]
        );

        // Contoh 3: Terdeteksi Tanda Bahaya (Gateway Screening -> Rujukan Medis)
        $c3 = Consultation::updateOrCreate(
            ['code' => 'KSL-20261210-003'],
            [
                'user_id' => $rizky->id,
                'service_id' => $swamed->id,
                'patient_age' => 28,
                'patient_weight_kg' => 68.00,
                'allergies' => 'Tidak ada',
                'complaint' => 'Demam tinggi 39°C sudah masuk hari ke-4 disertai lemas.',
                'has_red_flag' => true,
                'status' => 'rujukan_medis',
            ]
        );
        $c3->redFlags()->sync([$rfModels[1]->id]);
    }
}
