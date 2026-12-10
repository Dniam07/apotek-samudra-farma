<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class MedicineController extends Controller
{
    private function catalog(): array
    {
        return [
            ['slug' => 'paracetamol-500mg', 'name' => 'Paracetamol', 'full_name' => 'Paracetamol 500mg', 'category' => 'obat-demam', 'category_label' => 'Obat Demam & Nyeri', 'packaging' => 'Kemasan Strip · 10 Kaplet 500mg', 'drug_class' => 'Obat Bebas', 'price' => 6500, 'stock' => 120, 'unit' => 'Strip', 'image' => 'images/med-paracetamol.jpg', 'hero_image' => 'images/med-paracetamol-hero.jpg', 'featured' => true],
            ['slug' => 'antiseptik-cair-60ml', 'name' => 'Antiseptik', 'full_name' => 'Antiseptik Cair 60ml', 'category' => 'p3k-luka', 'category_label' => 'P3K & Pembersih Luka', 'packaging' => 'Kemasan Botol · Cairan 60ml', 'drug_class' => 'Alat & P3K', 'price' => 15000, 'stock' => 52, 'unit' => 'Botol', 'image' => 'images/med-antiseptik.jpg', 'hero_image' => 'images/med-antiseptik.jpg', 'featured' => false],
            ['slug' => 'vitamin-c-1000mg', 'name' => 'Vitamin C', 'full_name' => 'Vitamin C 1000mg', 'category' => 'vitamin', 'category_label' => 'Suplemen Imunitas', 'packaging' => 'Kemasan Tube · 10 Tablet 1000mg', 'drug_class' => 'Suplemen', 'price' => 24000, 'stock' => 64, 'unit' => 'Tube', 'image' => 'images/med-vitamin-c.jpg', 'hero_image' => 'images/med-vitamin-c.jpg', 'featured' => false],
            ['slug' => 'plester-luka-steril', 'name' => 'Plester Luka', 'full_name' => 'Plester Luka Steril', 'category' => 'p3k-luka', 'category_label' => 'P3K & Pelindung Luka', 'packaging' => 'Kemasan Box · 20 Lembar Steril', 'drug_class' => 'Alat Kesehatan', 'price' => 12500, 'stock' => 38, 'unit' => 'Box', 'image' => 'images/med-plester.jpg', 'hero_image' => 'images/med-plester.jpg', 'featured' => false],
            ['slug' => 'sirup-batuk-expectorant', 'name' => 'Sirup Batuk', 'full_name' => 'Sirup Batuk Expectorant 100ml', 'category' => 'obat-demam', 'category_label' => 'Obat Batuk & Tenggorokan', 'packaging' => 'Kemasan Botol · Sirup 100ml', 'drug_class' => 'Obat Bebas Terbatas', 'price' => 19500, 'stock' => 29, 'unit' => 'Botol', 'image' => 'images/med-sirup-batuk.jpg', 'hero_image' => 'images/med-sirup-batuk.jpg', 'featured' => false],
            ['slug' => 'amoxicillin-500mg', 'name' => 'Antibiotik', 'full_name' => 'Amoxicillin 500mg', 'category' => 'obat-demam', 'category_label' => 'Infeksi Bakteri (Wajib Resep)', 'packaging' => 'Kemasan Strip · Amoxicillin 500mg', 'drug_class' => 'Obat Keras', 'price' => 14500, 'stock' => 8, 'unit' => 'Strip', 'image' => 'images/med-antibiotik.jpg', 'hero_image' => 'images/med-antibiotik.jpg', 'featured' => false],
            ['slug' => 'tetes-mata-steril', 'name' => 'Tetes Mata', 'full_name' => 'Tetes Mata Steril 15ml', 'category' => 'p3k-luka', 'category_label' => 'Perawatan Mata Steril', 'packaging' => 'Kemasan Botol · 15ml Isotonis', 'drug_class' => 'Obat Bebas Terbatas', 'price' => 16000, 'stock' => 14, 'unit' => 'Botol', 'image' => 'images/med-tetes-mata.jpg', 'hero_image' => 'images/med-tetes-mata.jpg', 'featured' => false],
            ['slug' => 'antasida-doen', 'name' => 'Antasida', 'full_name' => 'Antasida Doen Tablet Kunyah', 'category' => 'saluran-cerna', 'category_label' => 'Obat Lambung & Maag', 'packaging' => 'Kemasan Strip · 10 Tablet Kunyah', 'drug_class' => 'Obat Bebas', 'price' => 5500, 'stock' => 75, 'unit' => 'Strip', 'image' => 'images/med-antasida.jpg', 'hero_image' => 'images/med-antasida.jpg', 'featured' => false],
        ];
    }

    public function index(): View
    {
        return view('medicines.index', [
            'medicines' => $this->catalog(),
        ]);
    }

    public function show(string $slug): View
    {
        $all = $this->catalog();
        $medicine = collect($all)->firstWhere('slug', $slug) ?? $all[0];

        $variants = [
            ['slug' => 'paracetamol-500mg', 'name' => 'Paracetamol Sirup 120mg', 'sub' => 'Botol 60ml (Anak 2–6 Tahun)', 'image' => 'images/med-sanmol-sirup.jpg'],
            ['slug' => 'paracetamol-500mg', 'name' => 'Paracetamol Forte 650mg', 'sub' => 'Strip 10 Kaplet (Dosis Ekstra)', 'image' => 'images/med-sanmol-forte.jpg'],
            ['slug' => 'paracetamol-500mg', 'name' => 'Paracetamol Drops Bayi', 'sub' => 'Botol Tetes Oral 15ml (Bayi)', 'image' => 'images/med-sanmol-drops.jpg'],
            ['slug' => 'paracetamol-500mg', 'name' => 'Ibuprofen 400mg Tablet', 'sub' => 'Strip 10 Tablet (Anti Nyeri)', 'image' => 'images/med-ibuprofen.jpg'],
        ];

        return view('medicines.show', compact('medicine', 'variants'));
    }
}
