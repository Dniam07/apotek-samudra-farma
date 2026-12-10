<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori Obat (sesuai filter chip Katalog Figma)
        $catDemam = MedicineCategory::updateOrCreate(['slug' => 'obat-demam'], ['name' => 'Obat Demam']);
        $catVitamin = MedicineCategory::updateOrCreate(['slug' => 'vitamin'], ['name' => 'Vitamin']);
        $catCerna = MedicineCategory::updateOrCreate(['slug' => 'saluran-cerna'], ['name' => 'Saluran Cerna']);
        $catP3k = MedicineCategory::updateOrCreate(['slug' => 'p3k-luka'], ['name' => 'P3K & Luka']);
        $catAntibiotik = MedicineCategory::updateOrCreate(['slug' => 'antibiotik'], ['name' => 'Antibiotik']);

        // 2. Data Obat (sesuai 8 produk utama + varian di Figma)
        $medicines = [
            [
                'category_id' => $catDemam->id,
                'name' => 'Paracetamol 500mg',
                'slug' => 'paracetamol-500mg',
                'drug_class' => 'Obat Bebas',
                'packaging' => 'Strip 10 Kaplet 500mg',
                'unit' => 'Strip',
                'price' => 6500,
                'stock' => 120,
                'min_stock' => 25,
                'rack_location' => 'Rak A1 (Demam & Nyeri)',
                'indication' => 'Meredakan nyeri ringan hingga sedang (sakit kepala, sakit gigi) dan menurunkan demam.',
                'dosage' => "Dewasa: 1–2 kaplet, diminum 3–4 kali sehari sesudah makan.\nAnak (6–12 Thn): 1/2–1 kaplet, 3–4 kali sehari sesuai anjuran Apoteker.",
                'warning' => 'Hubungi dokter/apoteker bila demam tidak turun setelah 3 hari penggunaan. Jangan gabungkan dengan obat flu lain yang mengandung Paracetamol.',
            ],
            [
                'category_id' => $catDemam->id,
                'name' => 'Paracetamol Sirup 120mg/5ml',
                'slug' => 'paracetamol-sirup-120mg',
                'drug_class' => 'Obat Bebas',
                'packaging' => 'Botol 60ml (Anak 2–6 Tahun)',
                'unit' => 'Botol',
                'price' => 18000,
                'stock' => 45,
                'min_stock' => 15,
                'rack_location' => 'Rak A1 (Demam & Nyeri)',
                'indication' => 'Menurunkan demam dan meredakan nyeri ringan pada anak-anak.',
                'dosage' => 'Dosis standar anak 10–15 mg/kg berat badan setiap 4–6 jam (maksimal 4 kali sehari). Gunakan sendok takar resmi.',
                'warning' => 'Kocok botol sebelum digunakan. Simpan pada suhu ruang terhindar dari sinar matahari langsung.',
            ],
            [
                'category_id' => $catP3k->id,
                'name' => 'Antiseptik Cair 60ml',
                'slug' => 'antiseptik-cair-60ml',
                'drug_class' => 'Alat & P3K',
                'packaging' => 'Botol Cairan 60ml',
                'unit' => 'Botol',
                'price' => 15000,
                'stock' => 52,
                'min_stock' => 15,
                'rack_location' => 'Rak C1 (P3K & Luka)',
                'indication' => 'Membersihkan luka gores, luka lecet, dan membantu mencegah infeksi pada luka ringan.',
                'dosage' => 'Oleskan atau teteskan secukupnya pada area luka yang sudah dibersihkan 2–3 kali sehari.',
                'warning' => 'Hanya untuk pemakaian luar. Hindari kontak langsung dengan mata.',
            ],
            [
                'category_id' => $catVitamin->id,
                'name' => 'Vitamin C 1000mg',
                'slug' => 'vitamin-c-1000mg',
                'drug_class' => 'Suplemen',
                'packaging' => 'Tube 10 Tablet 1000mg',
                'unit' => 'Tube',
                'price' => 24000,
                'stock' => 64,
                'min_stock' => 20,
                'rack_location' => 'Rak B1 (Vitamin)',
                'indication' => 'Membantu memelihara daya tahan tubuh dan memenuhi kebutuhan vitamin C harian.',
                'dosage' => 'Dewasa: 1 tablet sehari sesudah makan.',
                'warning' => 'Hati-hati bagi penderita gangguan lambung sensitif; konsumsi sesudah makan.',
            ],
            [
                'category_id' => $catP3k->id,
                'name' => 'Plester Luka Steril',
                'slug' => 'plester-luka-steril',
                'drug_class' => 'Alat Kesehatan',
                'packaging' => 'Box 20 Lembar Steril',
                'unit' => 'Box',
                'price' => 12500,
                'stock' => 38,
                'min_stock' => 10,
                'rack_location' => 'Rak C1 (P3K & Luka)',
                'indication' => 'Melindungi luka ringan dari kotoran dan bakteri agar mempercepat penyembuhan.',
                'dosage' => 'Tempelkan pada kulit yang bersih dan kering. Ganti plester setiap hari atau bila basah.',
                'warning' => 'Hentikan pemakaian bila timbul iritasi kulit.',
            ],
            [
                'category_id' => $catDemam->id,
                'name' => 'Sirup Batuk Expectorant 100ml',
                'slug' => 'sirup-batuk-expectorant-100ml',
                'drug_class' => 'Obat Bebas Terbatas',
                'packaging' => 'Botol Sirup 100ml',
                'unit' => 'Botol',
                'price' => 19500,
                'stock' => 29,
                'min_stock' => 10,
                'rack_location' => 'Rak A2 (Batuk & Flu)',
                'indication' => 'Membantu mengencerkan dahak dan meredakan batuk berdahak.',
                'dosage' => 'Dewasa: 3 kali sehari 1 sendok takar (5ml) sesudah makan.',
                'warning' => 'Dapat menyebabkan kantuk ringan. Jangan mengemudi setelah mengonsumsi obat ini.',
            ],
            [
                'category_id' => $catAntibiotik->id,
                'name' => 'Amoxicillin 500mg',
                'slug' => 'amoxicillin-500mg',
                'drug_class' => 'Obat Keras (Wajib Resep)',
                'packaging' => 'Strip 10 Kaplet 500mg',
                'unit' => 'Strip',
                'price' => 14500,
                'stock' => 8,
                'min_stock' => 25,
                'rack_location' => 'Rak B2 (Antibiotik)',
                'indication' => 'Antibiotik golongan penisilin untuk infeksi bakteri tertentu sesuai resep dokter.',
                'dosage' => 'Wajib sesuai resep dokter. Umumnya diminum tiap 8 jam dan harus dihabiskan.',
                'warning' => 'Obat keras wajib resep dokter. Laporkan riwayat alergi penisilin sebelum konsumsi.',
            ],
            [
                'category_id' => $catP3k->id,
                'name' => 'Tetes Mata Steril 15ml',
                'slug' => 'tetes-mata-steril-15ml',
                'drug_class' => 'Obat Bebas Terbatas',
                'packaging' => 'Botol 15ml Isotonis',
                'unit' => 'Botol',
                'price' => 16000,
                'stock' => 14,
                'min_stock' => 15,
                'rack_location' => 'Rak C2 (Perawatan Mata)',
                'indication' => 'Meredakan mata kering, lelah, dan iritasi ringan akibat debu atau layar.',
                'dosage' => 'Teteskan 1–2 tetes pada masing-masing mata, 3–4 kali sehari bila diperlukan.',
                'warning' => 'Jangan gunakan lebih dari 30 hari setelah segel botol dibuka.',
            ],
            [
                'category_id' => $catCerna->id,
                'name' => 'Antasida Doen Tablet Kunyah',
                'slug' => 'antasida-doen-tablet-kunyah',
                'drug_class' => 'Obat Bebas',
                'packaging' => 'Strip 10 Tablet Kunyah',
                'unit' => 'Strip',
                'price' => 5500,
                'stock' => 75,
                'min_stock' => 20,
                'rack_location' => 'Rak D1 (Saluran Cerna)',
                'indication' => 'Meredakan gejala kelebihan asam lambung, nyeri ulu hati, mual, dan kembung.',
                'dosage' => 'Dewasa: 1–2 tablet dikunyah, diminum 1 jam sebelum makan atau 2 jam sesudah makan.',
                'warning' => 'Beri jeda minimal 2 jam bila dikonsumsi bersamaan dengan obat lain.',
            ],
        ];

        $medMap = [];
        foreach ($medicines as $med) {
            $m = Medicine::updateOrCreate(['slug' => $med['slug']], $med);
            $medMap[$med['slug']] = $m;
        }

        // 3. Kategori Artikel & 3 Artikel Kesehatan (sesuai Figma)
        $artCatDosis = ArticleCategory::updateOrCreate(['slug' => 'panduan-obat-dosis'], ['name' => 'Panduan Obat & Dosis']);
        $artCatFarmasi = ArticleCategory::updateOrCreate(['slug' => 'edukasi-farmasi'], ['name' => 'Edukasi Farmasi']);
        $artCatKeluarga = ArticleCategory::updateOrCreate(['slug' => 'tips-kesehatan-keluarga'], ['name' => 'Tips Kesehatan Keluarga']);

        $budi = User::where('email', 'apt.budi@samudrafarma.com')->first();

        $articles = [
            [
                'article_category_id' => $artCatDosis->id,
                'author_id' => $budi->id,
                'related_medicine_id' => $medMap['paracetamol-500mg']->id,
                'title' => 'Panduan Dosis Paracetamol yang Tepat untuk Anak & Dewasa',
                'slug' => 'panduan-dosis-paracetamol-anak-dewasa',
                'excerpt' => 'Pelajari cara menentukan takaran obat penurun demam berdasarkan berat badan anak serta jadwal pemberian obat yang aman agar terhindar dari overdosis.',
                'content' => "Paracetamol adalah obat penurun demam (antipiretik) dan pereda nyeri (analgesik) yang paling umum dan aman bagi anak maupun dewasa jika dikonsumsi sesuai aturan.\n\n1. Hitungan Dosis Individual: Dosis standar anak adalah 10 hingga 15 mg per kg berat badan setiap minum (Contoh: anak BB 12 kg membutuhkan 120–180 mg per kali minum).\n2. Frekuensi & Batas Harian: Berikan jeda waktu 4 sampai 6 jam bila demam kembali naik. Jangan berikan lebih dari 4 kali dalam 24 jam.\n3. Gunakan Sendok Takar Mililiter (ml): Selalu gunakan sendok obat atau pipet tetes resmi dari kemasan apotek.",
                'warning_note' => 'Jangan menggabungkan dengan obat batuk/flu lain yang sudah mengandung paracetamol untuk mencegah overdosis ganda. Segera hubungi dokter/apoteker bila demam tidak turun setelah 3 hari.',
                'read_time' => 5,
                'views_count' => 620,
                'reviewed_at' => '2026-10-30',
                'is_published' => true,
            ],
            [
                'article_category_id' => $artCatFarmasi->id,
                'author_id' => $budi->id,
                'related_medicine_id' => $medMap['amoxicillin-500mg']->id,
                'title' => 'Mengapa Antibiotik Harus Dihabiskan & Wajib Menggunakan Resep Dokter?',
                'slug' => 'mengapa-antibiotik-harus-dihabiskan',
                'excerpt' => 'Pahami risiko resistensi bakteri akibat menghentikan konsumsi antibiotik terlalu dini serta perbedaan antara infeksi bakteri dan virus biasa.',
                'content' => "Antibiotik hanya efektif untuk mengatasi infeksi yang disebabkan oleh bakteri, bukan virus seperti flu biasa.\n\nMenghentikan antibiotik sebelum waktunya karena merasa sudah sembuh dapat menyisakan bakteri yang lebih kuat dan memicu resistensi antibiotik (AMR). Selalu habiskan antibiotik sesuai durasi resep dokter dan patuhi jam minumnya.",
                'warning_note' => 'Antibiotik termasuk Obat Keras yang tidak boleh dibeli atau dikonsumsi tanpa resep dokter.',
                'read_time' => 4,
                'views_count' => 380,
                'reviewed_at' => '2026-11-05',
                'is_published' => true,
            ],
            [
                'article_category_id' => $artCatKeluarga->id,
                'author_id' => $budi->id,
                'related_medicine_id' => $medMap['antiseptik-cair-60ml']->id,
                'title' => 'Daftar Obat & Perlengkapan P3K Wajib di Rumah Saat Darurat',
                'slug' => 'daftar-obat-perlengkapan-p3k-wajib-rumah',
                'excerpt' => 'Pastikan kotak P3K di rumah Anda selalu memiliki antiseptik cair, plester luka steril, paracetamol, antasida, dan obat tetes mata steril yang belum kedaluwarsa.',
                'content' => "Kotak P3K rumah tangga membantu penanganan pertama sebelum mendapatkan perawatan medis lebih lanjut.\n\nIsi minimal yang disarankan: antiseptik cair, kasa & plester luka steril, termometer, paracetamol penurun demam, antasida untuk keluhan maag mendadak, dan oralit. Periksa tanggal kedaluwarsa secara berkala setiap 6 bulan.",
                'warning_note' => 'Simpan kotak P3K di tempat sejuk, kering, dan jauh dari jangkauan anak-anak.',
                'read_time' => 6,
                'views_count' => 240,
                'reviewed_at' => '2026-11-12',
                'is_published' => true,
            ],
        ];

        foreach ($articles as $art) {
            Article::updateOrCreate(['slug' => $art['slug']], $art);
        }
    }
}
