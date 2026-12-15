@extends('layouts.admin')

@section('title', auth()->user()?->hasRole('apoteker') ? 'Dashboard Apoteker' : 'Dashboard Admin')

@section('content')
    @php
        $isAdmin = auth()->user()?->hasRole('admin');
    @endphp

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">TOTAL KONSULTASI</span>
                <span class="kpi-icon"><i data-lucide="stethoscope"></i></span>
            </div>
            <div class="kpi-value">{{ $stats['total_consultations'] }} Sesi</div>
            <div class="kpi-bar"><div class="kpi-bar-fill green" style="width:{{ $stats['consultation_progress'] }}%;"></div></div>
            <div class="kpi-sub">
                {{ $stats['responded_consultations'] }} Ditanggapi ·
                {{ $stats['waiting_consultations'] }} Menunggu ·
                {{ $stats['referral_consultations'] }} Rujukan Medis
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">PASIEN &amp; APOTEKER AKTIF</span>
                <span class="kpi-icon"><i data-lucide="users"></i></span>
            </div>
            <div class="kpi-value">{{ $stats['active_patients'] }} Pasien</div>
            <div class="kpi-bar"><div class="kpi-bar-fill" style="width:{{ $stats['active_patients'] > 0 ? 100 : 0 }}%;"></div></div>
            <div class="kpi-sub">
                {{ $stats['active_pharmacists'] }} Apoteker siaga ·
                {{ $stats['waiting_consultations'] }} antrean menunggu tanggapan
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">KATALOG &amp; STOK OBAT</span>
                <span class="kpi-icon"><i data-lucide="pill"></i></span>
            </div>
            <div class="kpi-value">{{ $stats['total_medicines'] }} Produk</div>
            <div class="kpi-bar"><div class="kpi-bar-fill" style="width:{{ $stats['healthy_stock_progress'] }}%;"></div></div>
            <div class="kpi-sub">
                {{ number_format($stats['total_stock_units'], 0, ',', '.') }} unit tersedia ·
                {{ $stats['low_stock_medicines'] }} produk perlu restok
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">ARTIKEL KESEHATAN</span>
                <span class="kpi-icon"><i data-lucide="file-text"></i></span>
            </div>
            <div class="kpi-value">{{ $stats['published_articles'] }} Terbit</div>
            <div class="kpi-bar"><div class="kpi-bar-fill green" style="width:{{ $stats['article_progress'] }}%;"></div></div>
            <div class="kpi-sub">
                Dari {{ $stats['total_articles'] }} total artikel ·
                {{ number_format($stats['total_article_views'], 0, ',', '.') }} kali dibaca
            </div>
        </div>
    </div>

    <section class="panel-card">
        <div class="panel-head">
            <h2>Antrean Konsultasi Pasien</h2>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <span class="badge badge-mint">● Live Queue ({{ $recentConsultations->count() }} Permintaan Terbaru)</span>
                <a href="{{ route('apoteker.consultations.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
            </div>
        </div>

        <div class="list-stack">
            @forelse ($recentConsultations as $item)
                @php
                    $statusMeta = match ($item->status) {
                        'menunggu' => ['label' => 'Menunggu', 'class' => 'badge-warning', 'action' => 'Tinjau', 'btn' => 'btn-edit'],
                        'ditanggapi' => ['label' => 'Ditanggapi', 'class' => 'badge-success', 'action' => 'Detail', 'btn' => 'btn-outline btn-sm'],
                        'rujukan_medis' => ['label' => 'Rujukan Medis', 'class' => 'badge-danger', 'action' => 'Log', 'btn' => 'btn-outline btn-sm'],
                        default => ['label' => 'Selesai', 'class' => 'badge-mint', 'action' => 'Detail', 'btn' => 'btn-outline btn-sm'],
                    };
                @endphp
                <div class="list-row">
                    <div class="list-row-left">
                        <div class="row-avatar">
                            @if ($item->has_red_flag)
                                <i data-lucide="shield-alert" style="color:var(--danger-txt);"></i>
                            @else
                                <i data-lucide="user"></i>
                            @endif
                        </div>
                        <div class="list-row-info">
                            <strong>
                                {{ $item->patient?->name ?? 'Pasien' }} ·
                                {{ $item->service?->name ?? 'Konsultasi' }}
                                @if ($item->patient_age)
                                    ({{ $item->patient_age }} Thn{{ $item->patient_weight_kg ? ', BB '.rtrim(rtrim((string) $item->patient_weight_kg, '0'), '.').' kg' : '' }})
                                @endif
                            </strong>
                            <span>
                                @if ($item->has_red_flag && $item->redFlags->isNotEmpty())
                                    Gateway Screening: {{ $item->redFlags->first()->name }} · Otomatis diarahkan ke Rujukan Medis
                                @else
                                    Keluhan: {{ \Illuminate\Support\Str::limit($item->complaint, 110) }}
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="list-row-actions">
                        <span class="badge {{ $statusMeta['class'] }}">{{ $statusMeta['label'] }}</span>
                        <a href="{{ route('apoteker.consultations.show', $item->code) }}" class="btn {{ $statusMeta['btn'] }}">
                            {{ $statusMeta['action'] }}
                        </a>
                    </div>
                </div>
            @empty
                <div class="list-row">
                    <div class="list-row-info">
                        <strong>Belum ada permintaan konsultasi</strong>
                        <span>Permintaan konsultasi pasien akan muncul secara otomatis di sini.</span>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    @if ($isAdmin && $lowStockMedicines->isNotEmpty())
        <section class="panel-card" style="margin-top:20px;">
            <div class="panel-head">
                <h2>Peringatan Stok Obat Menipis</h2>
                <a href="{{ route('admin.medicines.index') }}" class="btn btn-outline btn-sm">Kelola Stok Obat</a>
            </div>
            <div class="list-stack">
                @foreach ($lowStockMedicines as $med)
                    <div class="list-row">
                        <div class="list-row-left">
                            <div class="row-avatar"><i data-lucide="pill" style="color:var(--danger-txt);"></i></div>
                            <div class="list-row-info">
                                <strong>{{ $med->name }} · {{ $med->category?->name ?? 'Umum' }}</strong>
                                <span>
                                    Stok Tersisa: {{ $med->stock }} {{ $med->unit }} ·
                                    Min. Stok: {{ $med->min_stock }} {{ $med->unit }} ·
                                    Rak {{ $med->rack_location ?? '-' }}
                                </span>
                            </div>
                        </div>
                        <div class="list-row-actions">
                            <span class="badge badge-danger">Perlu Restok</span>
                            <a href="{{ route('admin.medicines.index') }}" class="btn btn-edit">Cek Stok</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
