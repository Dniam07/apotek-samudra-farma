<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ArticleController extends Controller
{
    private function articles(): array
    {
        return [
            [
                'slug' => 'panduan-dosis-paracetamol-anak-dewasa',
                'category' => 'PANDUAN OBAT & DOSIS · DITINJAU APOTEKER',
                'title' => 'Panduan Dosis Paracetamol yang Tepat untuk Anak & Dewasa',
                'excerpt' => 'Pelajari cara menentukan takaran obat penurun demam berdasarkan berat badan anak serta jadwal pemberian obat yang aman agar terhindar dari overdosis.',
                'meta' => '5 Menit Baca · apt. Budi Santoso, S.Farm.',
                'image' => 'images/med-sanmol-sirup.jpg',
                'featured' => true,
            ],
            [
                'slug' => 'mengapa-antibiotik-harus-dihabiskan',
                'category' => 'EDUKASI FARMASI · KEAMANAN OBAT',
                'title' => 'Mengapa Antibiotik Harus Dihabiskan & Wajib Menggunakan Resep Dokter?',
                'excerpt' => 'Pahami risiko resistensi bakteri akibat menghentikan konsumsi antibiotik terlalu dini serta perbedaan antara infeksi bakteri dan virus biasa.',
                'meta' => '4 Menit Baca · Tim Farmasi Samudra Farma',
                'image' => 'images/med-antibiotik.jpg',
                'featured' => false,
            ],
            [
                'slug' => 'daftar-obat-perlengkapan-p3k-wajib-rumah',
                'category' => 'TIPS KESEHATAN KELUARGA · PERTOLONGAN PERTAMA',
                'title' => 'Daftar Obat & Perlengkapan P3K Wajib di Rumah Saat Darurat',
                'excerpt' => 'Pastikan kotak P3K di rumah Anda selalu memiliki antiseptik cair, plester luka steril, paracetamol, antasida, dan obat tetes mata steril yang belum kedaluwarsa.',
                'meta' => '6 Menit Baca · Edukasi Apotek Samudra Farma',
                'image' => 'images/art-p3k.jpg',
                'featured' => false,
            ],
        ];
    }

    public function index(): View
    {
        return view('articles.index', ['articles' => $this->articles()]);
    }

    public function show(string $slug): View
    {
        $all = $this->articles();
        $article = collect($all)->firstWhere('slug', $slug) ?? $all[0];

        return view('articles.show', compact('article'));
    }
}
