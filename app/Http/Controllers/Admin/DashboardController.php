<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Consultation;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalConsultations = Consultation::count();
        $waitingConsultations = Consultation::where('status', 'menunggu')->count();
        $respondedConsultations = Consultation::where('status', 'ditanggapi')->count();
        $referralConsultations = Consultation::where('status', 'rujukan_medis')->count();
        $completedConsultations = Consultation::where('status', 'selesai')->count();

        $handledConsultations = $respondedConsultations + $referralConsultations + $completedConsultations;
        $consultationProgress = $totalConsultations > 0
            ? (int) round(($handledConsultations / $totalConsultations) * 100)
            : 0;

        $activePatients = User::where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('slug', 'pasien'))
            ->count();

        $activePharmacists = User::where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('slug', 'apoteker'))
            ->count();

        $totalMedicines = Medicine::where('is_active', true)->count();
        $totalStockUnits = (int) Medicine::where('is_active', true)->sum('stock');
        $lowStockMedicinesCount = Medicine::where('is_active', true)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();

        $healthyStockProgress = $totalMedicines > 0
            ? (int) round((($totalMedicines - $lowStockMedicinesCount) / $totalMedicines) * 100)
            : 0;

        $publishedArticles = Article::where('is_published', true)->count();
        $totalArticles = Article::count();
        $totalArticleViews = (int) Article::sum('views_count');
        $articleProgress = $totalArticles > 0
            ? (int) round(($publishedArticles / $totalArticles) * 100)
            : 0;

        $recentConsultations = Consultation::with(['patient', 'service', 'redFlags'])
            ->latest()
            ->take(5)
            ->get();

        $lowStockMedicines = Medicine::with('category')
            ->where('is_active', true)
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->take(4)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'total_consultations' => $totalConsultations,
                'waiting_consultations' => $waitingConsultations,
                'responded_consultations' => $respondedConsultations,
                'referral_consultations' => $referralConsultations,
                'consultation_progress' => $consultationProgress,
                'active_patients' => $activePatients,
                'active_pharmacists' => $activePharmacists,
                'total_medicines' => $totalMedicines,
                'total_stock_units' => $totalStockUnits,
                'low_stock_medicines' => $lowStockMedicinesCount,
                'healthy_stock_progress' => $healthyStockProgress,
                'published_articles' => $publishedArticles,
                'total_articles' => $totalArticles,
                'total_article_views' => $totalArticleViews,
                'article_progress' => $articleProgress,
            ],
            'recentConsultations' => $recentConsultations,
            'lowStockMedicines' => $lowStockMedicines,
        ]);
    }
}
