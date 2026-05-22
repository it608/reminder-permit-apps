@extends('layouts.app')

@section('title', 'Matrix Pelaporan')

@section('content')
<style>
    /* HEADER GROUP */
    .frekuensi-header {
        font-size: 0.78rem !important;
        font-weight: 700 !important;
        color: white !important;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-align: center;
        border-right: 2px solid rgba(255,255,255,0.15);
    }

    /* WARNA PER FREKUENSI */
    .frekuensi-bulanan {
        background: #3b82f6 !important;
    }

    .frekuensi-triwulan {
        background: #10b981 !important;
    }

    .frekuensi-semester {
        background: #f59e0b !important;
    }

    .frekuensi-tahunan {
        background: #8b5cf6 !important;
    }

    .matrix-table thead th {
        background: white;
    }

    /* STICKY HEADER */
    .matrix-table thead tr:first-child th {
        position: sticky;
        top: 0;
        z-index: 6;
    }

    /* HEADER BARIS FILTER */
    .matrix-table thead tr:nth-child(2) th {
        position: sticky;
        top: 48px; /* tinggi header pertama */
        z-index: 5;
    }

    /* HEADER JENIS LAPORAN */
    .matrix-table thead tr:nth-child(3) th {
        position: sticky;
        top: 96px;
        z-index: 5;
    }

    .period-filter-cell {
        padding: 8px 12px !important;
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0;
    }

    .period-filter-select {
        width: 100%;
        min-width: 130px;
        height: 34px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: white;
        color: #0f172a;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0 10px;
        outline: none;
    }

    /* STICKY KOLOM PERUSAHAAN */
    .matrix-table th:first-child,
    .company-cell {
        position: sticky;
        left: 0;
        background: white;
        z-index: 4;
    }

    /* HOVER ROW */
    .matrix-table tbody tr:hover {
        background: #f8fafc;
    }

    /* MATRIX CONTAINER */
    .matrix-container {
        max-height: 700px;
        overflow: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .matrix-container::-webkit-scrollbar {
        width: 0;
        height: 8px;
    }

    .matrix-container::-webkit-scrollbar:vertical {
        display: none;
    }

    .stat-card-modern {
        background: white;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.04);
    }
    
    .stat-card-modern:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    
    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

        
    .stat-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
        color: #6c757d;
    }
    
    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stat-number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 4px;
    }
    
    .stat-unit {
        font-size: 0.7rem;
        color: #94a3b8;
    }

    .page-header-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 24px 32px;
        margin-bottom: 28px;
        color: white;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 28px;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
    }
    
    .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1e293b;
    }
    
    .stat-label {
        font-size: 0.75rem;
        color: #6c757d;
        text-transform: uppercase;
    }
    
    .matrix-container {
        background: white;
        border-radius: 20px;
        overflow-x: auto;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    
    .matrix-table {
        width: 100%;
        min-width: 1000px;
        border-collapse: collapse;
        font-size: 0.75rem;
    }
    
    .matrix-table th {
        padding: 14px 8px;
        background: #f8fafc;
        font-weight: 700;
        font-size: 0.7rem;
        text-align: center;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .matrix-table td {
        padding: 12px 6px;
        text-align: center;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .company-cell {
        text-align: left;
    }
    
    .company-name {
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .company-kbli {
        font-size: 0.65rem;
        color: #64748b;
        font-family: monospace;
    }

    .kbli-cell {
        min-width: 90px;
        font-size: 0.7rem;
        font-weight: 700;
        color: #065f46;
        background: #f8fafc;
        border-left: 0;
        font-family: monospace;
        letter-spacing: 0.2px;
    }

    .kbli-code {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 62px;
        padding: 5px 10px;
        border: 1px solid #bbf7d0;
        border-radius: 999px;
        background: #f0fdf4;
        color: #166534;
        font-family: monospace;
        font-size: 0.72rem;
        font-weight: 800;
        line-height: 1;
    }

    .matrix-empty-cell {
        background: #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }

    .company-report-list {
        display: none;
    }

    .company-report-list-disabled {
        display: grid;
        gap: 18px;
    }

    .company-report-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .company-report-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .company-report-title {
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
    }

    .report-section {
        padding: 18px 20px;
        border-bottom: 1px solid #edf2f7;
    }

    .report-section:last-child {
        border-bottom: none;
    }

    .report-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 12px;
    }

    .report-section-title {
        font-size: 0.78rem;
        font-weight: 800;
        color: #334155;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }

    .report-frequency-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 14px;
    }

    .report-frequency-block {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .report-frequency-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        color: white;
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.6px;
        text-transform: uppercase;
    }

    .report-inline-select {
        min-width: 128px;
        height: 32px;
        border: 1px solid rgba(255,255,255,0.65);
        border-radius: 6px;
        background: white;
        color: #0f172a;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 0 8px;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.76rem;
    }

    .report-table th,
    .report-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #edf2f7;
        text-align: left;
        vertical-align: middle;
    }

    .report-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .report-table tr:last-child td {
        border-bottom: none;
    }

    .report-table .status-cell {
        width: 140px;
        text-align: right;
    }

    .kbli-report-table .kbli-column {
        width: 110px;
        font-family: monospace;
        font-weight: 800;
        color: #065f46;
        background: #f8fafc;
        border-left: 0;
    }

    .company-start-row td {
        border-top: 3px solid #e2e8f0 !important;
    }

    .company-start-row .company-cell {
        border-top: 3px solid #e2e8f0 !important;
        background: #ffffff;
        box-shadow: none;
    }

    .company-kbli-row td {
        border-top-color: #e5e7eb !important;
    }

    .matrix-table tbody tr.company-start-row:hover,
    .matrix-table tbody tr.company-kbli-row:hover {
        background: inherit;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        min-width: 85px;
    }
    
    .status-badge:hover {
        transform: scale(1.03);
    }

    .status-actions {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 5px 10px;
        border-radius: 999px;
        background: #e0e7ff;
        color: #4338ca;
        font-size: 0.68rem;
        font-weight: 700;
        line-height: 1;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-detail:hover {
        background: #c7d2fe;
        color: #3730a3;
        transform: scale(1.03);
    }
    
    .status-sudah {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .status-belum {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-terlewat {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .btn-primary-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 8px 18px;
        border-radius: 10px;
        font-size: 0.8rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        cursor: pointer;
    }
    
    .legend {
        display: flex;
        gap: 24px;
        justify-content: flex-end;
        margin-top: 20px;
        padding: 12px 24px;
        background: #f8fafc;
        border-radius: 12px;
    }

    .matrix-filter-bar {
        display: grid;
        grid-template-columns: 180px minmax(260px, 1fr) 220px 110px;
        gap: 14px;
        align-items: end;
        margin: 0 0 10px;
        padding: 14px 18px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }

    .matrix-filter-group label {
        display: block;
        margin-bottom: 6px;
        color: #64748b;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }

    .matrix-filter-control {
        width: 100%;
        height: 38px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: white;
        color: #0f172a;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0 10px;
    }

    .matrix-filter-reset {
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        background: #f1f5f9;
        color: #334155;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
    }
    
    .dynamic-field {
        margin-bottom: 20px;
    }
    
    .dynamic-field label {
        font-weight: 600;
        font-size: 0.8rem;
        margin-bottom: 8px;
        display: block;
        color: #1e293b;
    }
    
    .dynamic-field label .required {
        color: #ef4444;
        margin-left: 4px;
    }
    
    .dynamic-field input,
    .dynamic-field select,
    .dynamic-field textarea {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.85rem;
        transition: all 0.2s;
    }
    
    .dynamic-field input:focus,
    .dynamic-field select:focus,
    .dynamic-field textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
    }
    
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .legend {
            flex-wrap: wrap;
            justify-content: center;
        }

        .matrix-filter-bar {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $totalPerusahaan = $perusahaan->count();
    $totalJenisLaporan = $jenisLaporan->count();
    $totalSudah = App\Models\PelaporanDetail::where('status', 'sudah')->count();
@endphp

<div class="container-fluid px-4 py-3">
    <div class="page-header-modern">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1><i class="fas fa-chart-line me-2"></i>Matrix Pelaporan</h1>
                <p>Monitoring pelaporan perusahaan per jenis laporan</p>
            </div>
            <a href="{{ route('pelaporan.perusahaan') }}" class="btn-primary-custom">
                <i class="fas fa-building"></i> Kelola Perusahaan
            </a>
        </div>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card-modern">
            <div class="stat-header">
                <span class="stat-label">Total Perusahaan</span>
                <div class="stat-icon" style="background: #dbeafe;"><i class="fas fa-building" style="color: #3b82f6;"></i></div>
            </div>
            <div class="stat-number">{{ $totalPerusahaan }}</div>
            <div class="stat-unit">Perusahaan terdaftar</div>
        </div>
        <div class="stat-card-modern">
            <div class="stat-header">
                <span class="stat-label">Jenis Laporan</span>
                <div class="stat-icon" style="background: #dcfce7;"><i class="fas fa-file-alt" style="color: #10b981;"></i></div>
            </div>
            <div class="stat-number">{{ $totalJenisLaporan }}</div>
            <div class="stat-unit">Jenis pelaporan</div>
        </div>
        <div class="stat-card-modern">
            <div class="stat-header">
                <span class="stat-label">Sudah Lapor</span>
                <div class="stat-icon" style="background: #dbeafe;"><i class="fas fa-check-circle" style="color: #1e40af;"></i></div>
            </div>
            <div class="stat-number">{{ $totalSudah }}</div>
            <div class="stat-unit">Laporan terisi</div>
        </div>
        <div class="stat-card-modern">
            <div class="stat-header">
                <span class="stat-label">Periode</span>
                <div class="stat-icon" style="background: #fef3c7;"><i class="fas fa-calendar" style="color: #f59e0b;"></i></div>
            </div>
            <div class="stat-number">{{ $tahun }}</div>
            <div class="stat-unit">Tahun berjalan</div>
        </div>
    </div>
    
@php
    $frekuensiOrder = ['bulanan', 'triwulan', 'semester', 'tahunan'];
    $filterOptions = [
        'bulanan' => [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ],
        'triwulan' => ['TW 1', 'TW 2', 'TW 3', 'TW 4'],
        'semester' => ['Semester 1', 'Semester 2'],
        'tahunan' => ['2025', '2026'],
    ];
    $filterNames = [
        'bulanan' => 'bulan',
        'triwulan' => 'triwulan',
        'semester' => 'semester',
        'tahunan' => 'tahun',
    ];
    $groupedLaporan = $jenisLaporan
        ->groupBy('frekuensi')
        ->sortBy(fn ($items, $frekuensi) => array_search(strtolower($frekuensi), $frekuensiOrder));
    $companyLevelGroups = $groupedLaporan->filter(fn ($items, $frekuensi) => strtolower($frekuensi) !== 'triwulan');
    $triwulanLaporan = $groupedLaporan->get('triwulan', collect());
    $hasTriwulan = $groupedLaporan->has('triwulan');
    $hasCompanyLevelLaporan = $groupedLaporan
        ->keys()
        ->contains(fn ($frekuensi) => strtolower($frekuensi) !== 'triwulan');
    $totalMatrixColumns = $totalJenisLaporan + 1 + ($hasTriwulan ? 1 : 0);
@endphp

    <form method="GET" id="matrixFilters" class="matrix-filter-bar">
        <div class="matrix-filter-group">
            <label for="statusFilter">Status</label>
            <select id="statusFilter"
                    name="status"
                    class="matrix-filter-control"
                    onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="belum" {{ ($filters['status'] ?? '') == 'belum' ? 'selected' : '' }}>Belum</option>
                <option value="sudah" {{ ($filters['status'] ?? '') == 'sudah' ? 'selected' : '' }}>Terbuat</option>
            </select>
        </div>

        <div class="matrix-filter-group">
            <label for="perusahaanFilter">Perusahaan</label>
            <select id="perusahaanFilter"
                    name="company_id"
                    class="matrix-filter-control"
                    onchange="this.form.submit()">
                <option value="">Semua Perusahaan</option>
                @foreach($perusahaanOptions as $option)
                    <option value="{{ $option->id }}" {{ ($filters['company_id'] ?? '') == $option->id ? 'selected' : '' }}>
                        {{ $option->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="matrix-filter-group">
            <label for="periodePelaporanFilter">Periode Pelaporan</label>
            <select id="periodePelaporanFilter"
                    name="periode_pelaporan"
                    class="matrix-filter-control"
                    onchange="this.form.submit()">
                <option value="">Semua Periode</option>
                <option value="bulanan" {{ ($filters['periode_pelaporan'] ?? '') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                <option value="triwulan" {{ ($filters['periode_pelaporan'] ?? '') == 'triwulan' ? 'selected' : '' }}>Triwulan</option>
                <option value="semester" {{ ($filters['periode_pelaporan'] ?? '') == 'semester' ? 'selected' : '' }}>Semester</option>
                <option value="tahunan" {{ ($filters['periode_pelaporan'] ?? '') == 'tahunan' ? 'selected' : '' }}>Tahun</option>
            </select>
        </div>

        <a href="{{ route('pelaporan.matrix') }}" class="matrix-filter-reset">Reset</a>
    </form>

    <div class="company-report-list">
        @forelse($perusahaan as $item)
            <div class="company-report-card">
                <div class="company-report-header">
                    <div class="company-report-title">{{ $item->nama }}</div>
                </div>

                @if($companyLevelGroups->isNotEmpty())
                    <div class="report-section">
                        <div class="report-section-header">
                            <div class="report-section-title">Laporan Umum (Non-KBLI)</div>
                        </div>

                        <div class="report-frequency-grid">
                            @foreach($companyLevelGroups as $frekuensi => $items)
                                @php
                                    $frekuensiKey = strtolower($frekuensi);
                                    $filterName = $filterNames[$frekuensiKey] ?? $frekuensiKey;
                                    $selectedValue = $selectedPeriods[$frekuensiKey] ?? null;
                                @endphp

                                <div class="report-frequency-block">
                                    <div class="report-frequency-title frekuensi-{{ $frekuensiKey }}">
                                        <span>{{ strtoupper($frekuensi) }}</span>
                                        <select name="{{ $filterName }}"
                                                class="report-inline-select"
                                                form="matrixFilters"
                                                onchange="this.form.submit()">
                                            @foreach(($filterOptions[$frekuensiKey] ?? []) as $option)
                                                <option value="{{ $option }}" {{ $selectedValue == $option ? 'selected' : '' }}>
                                                    {{ $option }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <table class="report-table">
                                        <thead>
                                            <tr>
                                                <th>Jenis Laporan</th>
                                                <th class="status-cell">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($items as $jl)
                                                @php
                                                    $periodeAktif = $selectedPeriods[strtolower($jl->frekuensi)] ?? null;
                                                    $detail = $item->company_pelaporan->pelaporanDetails->first(function ($detail) use ($jl, $periodeAktif) {
                                                        return $detail->jenis_laporan_id == $jl->id
                                                            && $detail->periode == $periodeAktif;
                                                    });
                                                    $status = $detail ? $detail->status : 'belum';
                                                    $detailId = $detail ? $detail->id : null;
                                                @endphp

                                                <tr>
                                                    <td>{{ $jl->nama_laporan }}</td>
                                                    <td class="status-cell">
                                                        <a href="{{ route('pelaporan.input', [$item->company_pelaporan->id, $jl->id, 'periode' => $periodeAktif]) }}"
                                                           class="status-badge status-{{ $status }}"
                                                           style="text-decoration:none;">
                                                            @if($status == 'sudah')
                                                                <i class="fas fa-check-circle"></i> Sudah
                                                            @elseif($status == 'belum')
                                                                <i class="fas fa-clock"></i> Belum
                                                            @else
                                                                <i class="fas fa-times-circle"></i> Terlewat
                                                            @endif
                                                        </a>

                                                        @if($detailId)
                                                            <a href="/pelaporan/detail/{{ $detailId }}"
                                                               class="btn-detail"
                                                               title="Lihat Detail"
                                                               style="font-size:0.6rem;padding:2px 8px;background:#e0e7ff;color:#4338ca;border-radius:15px;text-decoration:none;display:inline-block;margin-top:4px;">
                                                                <i class="fas fa-eye"></i> Detail
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($triwulanLaporan->isNotEmpty())
                    <div class="report-section">
                        <div class="report-section-header">
                            <div class="report-section-title">Laporan Per KBLI (Triwulan)</div>
                            <select name="triwulan"
                                    class="matrix-filter-control"
                                    style="max-width: 180px;"
                                    form="matrixFilters"
                                    onchange="this.form.submit()">
                                @foreach($filterOptions['triwulan'] as $option)
                                    <option value="{{ $option }}" {{ $selectedPeriods['triwulan'] == $option ? 'selected' : '' }}>
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <table class="report-table kbli-report-table">
                            <thead>
                                <tr>
                                    <th class="kbli-column">KBLI</th>
                                    @foreach($triwulanLaporan as $jl)
                                        <th>{{ Str::limit($jl->nama_laporan, 24) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($item->kbli_pelaporans as $kbliRow)
                                    <tr>
                                        <td class="kbli-column"><span class="kbli-code">{{ $kbliRow->kbli }}</span></td>
                                        @foreach($triwulanLaporan as $jl)
                                            @php
                                                $periodeAktif = $selectedPeriods['triwulan'] ?? null;
                                                $detail = $kbliRow->pelaporan->pelaporanDetails->first(function ($detail) use ($jl, $periodeAktif) {
                                                    return $detail->jenis_laporan_id == $jl->id
                                                        && $detail->periode == $periodeAktif;
                                                });
                                                $status = $detail ? $detail->status : 'belum';
                                                $detailId = $detail ? $detail->id : null;
                                            @endphp

                                            <td>
                                                <a href="{{ route('pelaporan.input', [$kbliRow->pelaporan->id, $jl->id, 'periode' => $periodeAktif]) }}"
                                                   class="status-badge status-{{ $status }}"
                                                   style="text-decoration:none;">
                                                    @if($status == 'sudah')
                                                        <i class="fas fa-check-circle"></i> Sudah
                                                    @elseif($status == 'belum')
                                                        <i class="fas fa-clock"></i> Belum
                                                    @else
                                                        <i class="fas fa-times-circle"></i> Terlewat
                                                    @endif
                                                </a>

                                                @if($detailId)
                                                    <a href="/pelaporan/detail/{{ $detailId }}"
                                                       class="btn-detail"
                                                       title="Lihat Detail"
                                                       style="font-size:0.6rem;padding:2px 8px;background:#e0e7ff;color:#4338ca;border-radius:15px;text-decoration:none;display:inline-block;margin-top:4px;">
                                                        <i class="fas fa-eye"></i> Detail
                                                    </a>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @empty
            <div class="company-report-card">
                <div class="report-section text-center py-5">
                    <i class="fas fa-building fa-3x text-muted mb-3 d-block"></i>
                    <h5>Belum Ada Data Perusahaan</h5>
                    <a href="{{ route('pelaporan.perusahaan') }}" class="btn-primary-custom mt-2">
                        Tambah Perusahaan
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="matrix-container">
        <table class="matrix-table">

            <thead>

                {{-- HEADER GROUP FREKUENSI --}}
                <tr>
                    <th rowspan="3" style="min-width: 220px;">
                        Perusahaan
                    </th>

                    @foreach($groupedLaporan as $frekuensi => $items)
                        @php
                            $frekuensiKey = strtolower($frekuensi);
                            $colspan = $items->count() + ($frekuensiKey === 'triwulan' ? 1 : 0);
                        @endphp

                        <th colspan="{{ $colspan }}"
                            class="frekuensi-header frekuensi-{{ strtolower($frekuensi) }}">
                            {{ strtoupper($frekuensi) }}
                        </th>
                    @endforeach
                </tr>

                {{-- FILTER PERIODE --}}
                <tr>
                    @foreach($groupedLaporan as $frekuensi => $items)
                        @php
                            $frekuensiKey = strtolower($frekuensi);
                            $filterName = $filterNames[$frekuensiKey] ?? $frekuensiKey;
                            $selectedValue = $selectedPeriods[$frekuensiKey] ?? null;
                        @endphp

                        @php
                            $colspan = $items->count() + ($frekuensiKey === 'triwulan' ? 1 : 0);
                        @endphp

                        <th colspan="{{ $colspan }}" class="period-filter-cell">
                            <select name="{{ $filterName }}"
                                    class="period-filter-select"
                                    form="matrixFilters"
                                    onchange="this.form.submit()">
                                @foreach(($filterOptions[$frekuensiKey] ?? []) as $option)
                                    <option value="{{ $option }}" {{ $selectedValue == $option ? 'selected' : '' }}>
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                        </th>
                    @endforeach
                </tr>

                {{-- HEADER JENIS LAPORAN --}}
                <tr>
                    @foreach($groupedLaporan as $frekuensi => $items)
                        @if(strtolower($frekuensi) === 'triwulan')
                            <th>KBLI</th>
                        @endif

                        @foreach($items as $jl)
                            <th>
                                {{ Str::limit($jl->nama_laporan, 18) }}
                            </th>
                        @endforeach
                    @endforeach
                </tr>

            </thead>

            <tbody>

                @forelse($perusahaan as $item)

                    @php
                        $kbliRows = $item->kbli_pelaporans->isNotEmpty()
                            ? $item->kbli_pelaporans
                            : collect([(object) ['kbli' => '-', 'pelaporan' => $item->company_pelaporan]]);
                        $visibleKbliRows = $hasTriwulan
                            ? $kbliRows
                            : collect([$kbliRows->first()]);
                        $kbliRowspan = $visibleKbliRows->count();
                        $companyRowspan = $kbliRowspan + ($hasCompanyLevelLaporan ? 1 : 0);
                    @endphp

                    @if($hasCompanyLevelLaporan)
                        <tr class="company-start-row">
                            <td class="company-cell" rowspan="{{ $companyRowspan }}">
                                <div class="company-name">
                                    {{ Str::limit($item->nama, 35) }}
                                </div>
                            </td>

                            @foreach($groupedLaporan as $frekuensi => $items)
                                @php
                                    $frekuensiKey = strtolower($frekuensi);
                                @endphp

                                @if($frekuensiKey === 'triwulan')
                                    <td class="matrix-empty-cell" colspan="{{ $items->count() + 1 }}"></td>
                                @else
                                    @foreach($items as $jl)
                                        @php
                                            $periodeAktif = $selectedPeriods[strtolower($jl->frekuensi)] ?? null;
                                            $detail = $item->company_pelaporan->pelaporanDetails->first(function ($detail) use ($jl, $periodeAktif) {
                                                return $detail->jenis_laporan_id == $jl->id
                                                    && $detail->periode == $periodeAktif;
                                            });

                                            $status = $detail
                                                ? $detail->status
                                                : 'belum';

                                            $detailId = $detail
                                                ? $detail->id
                                                : null;
                                        @endphp

                                        <td>
                                            <div class="status-actions">
                                                <a href="{{ route('pelaporan.input', [$item->company_pelaporan->id, $jl->id, 'periode' => $periodeAktif]) }}"
                                                class="status-badge status-{{ $status }}"
                                                style="text-decoration:none;">
                                                    @if($status == 'sudah')
                                                        <i class="fas fa-check-circle"></i> Sudah
                                                    @elseif($status == 'belum')
                                                        <i class="fas fa-clock"></i> Belum
                                                    @else
                                                        <i class="fas fa-times-circle"></i> Terlewat
                                                    @endif
                                                </a>

                                                @if($detailId)
                                                    <a href="/pelaporan/detail/{{ $detailId }}"
                                                        class="btn-detail"
                                                        title="Lihat Detail">
                                                        <i class="fas fa-eye"></i>
                                                        Detail
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    @endforeach
                                @endif
                            @endforeach
                        </tr>
                    @endif

                    @foreach($visibleKbliRows as $kbliIndex => $kbliRow)
                        <tr class="{{ $hasCompanyLevelLaporan || $kbliIndex > 0 ? 'company-kbli-row' : 'company-start-row' }}">

                            @if(!$hasCompanyLevelLaporan && $kbliIndex === 0)
                                {{-- PERUSAHAAN --}}
                                <td class="company-cell" rowspan="{{ $kbliRowspan }}">
                                    <div class="company-name">
                                        {{ Str::limit($item->nama, 35) }}
                                    </div>
                                </td>
                            @endif

                            {{-- LOOP BERDASARKAN GROUP --}}
                            @foreach($groupedLaporan as $frekuensi => $items)

                                @php
                                    $frekuensiKey = strtolower($frekuensi);
                                    $isTriwulan = $frekuensiKey === 'triwulan';
                                    $sourcePelaporan = $isTriwulan
                                        ? $kbliRow->pelaporan
                                        : $item->company_pelaporan;
                                @endphp

                                @if(!$isTriwulan)
                                    <td class="matrix-empty-cell" colspan="{{ $items->count() }}"></td>
                                @elseif($isTriwulan)
                                    <td class="kbli-cell">
                                        <span class="kbli-code">{{ $kbliRow->kbli }}</span>
                                    </td>

                                    @foreach($items as $jl)

                                        @php
                                            $periodeAktif = $selectedPeriods[strtolower($jl->frekuensi)] ?? null;
                                            $detail = $sourcePelaporan->pelaporanDetails->first(function ($detail) use ($jl, $periodeAktif) {
                                                return $detail->jenis_laporan_id == $jl->id
                                                    && $detail->periode == $periodeAktif;
                                            });

                                            $status = $detail
                                                ? $detail->status
                                                : 'belum';

                                            $detailId = $detail
                                                ? $detail->id
                                                : null;
                                        @endphp

                                        <td>
                                            <div class="status-actions">
                                                <a href="{{ route('pelaporan.input', [$sourcePelaporan->id, $jl->id, 'periode' => $periodeAktif]) }}"
                                                class="status-badge status-{{ $status }}"
                                                style="text-decoration:none;">

                                                    @if($status == 'sudah')
                                                        <i class="fas fa-check-circle"></i> Sudah

                                                    @elseif($status == 'belum')
                                                        <i class="fas fa-clock"></i> Belum

                                                    @else
                                                        <i class="fas fa-times-circle"></i> Terlewat
                                                    @endif

                                                </a>

                                                @if($detailId)
                                                    <a href="/pelaporan/detail/{{ $detailId }}"
                                                        class="btn-detail"
                                                        title="Lihat Detail">
                                                        <i class="fas fa-eye"></i>
                                                        Detail
                                                    </a>
                                                @endif
                                            </div>

                                        </td>

                                    @endforeach
                                @endif

                            @endforeach

                        </tr>
                    @endforeach

                @empty

                    <tr>

                        <td colspan="{{ $totalMatrixColumns }}"
                            class="text-center py-5">

                            <i class="fas fa-building fa-3x text-muted mb-3 d-block"></i>

                            <h5>Belum Ada Data Perusahaan</h5>

                            <a href="{{ route('pelaporan.perusahaan') }}"
                                class="btn-primary-custom mt-2">

                                Tambah Perusahaan

                            </a>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>
    
    <div class="legend">
        <span><i class="fas fa-check-circle" style="color:#1e40af;"></i> Sudah Lapor</span>
        <span><i class="fas fa-clock" style="color:#92400e;"></i> Belum Lapor</span>
        <span><i class="fas fa-times-circle" style="color:#991b1b;"></i> Terlewat</span>
        <span><i class="fas fa-mouse-pointer"></i> Klik untuk input</span>
    </div>
</div>


<script>
    let currentJenisLaporanId = null;
    
    document.addEventListener('DOMContentLoaded', function() {
        const pelaporanForm = document.getElementById('pelaporanForm');
        if (pelaporanForm) {
            pelaporanForm.addEventListener('submit', function(e) {
                console.log('Form submitted');
            });
        }
    });
    
    
    function loadDynamicForm(jenisLaporanId) {
        const container = document.getElementById('dynamicFieldsContainer');
        container.innerHTML = '<div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Memuat form...</div>';
        
        fetch('/pelaporan/form/' + jenisLaporanId, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            container.innerHTML = '';
            if (data.form_fields && data.form_fields.length > 0) {
                data.form_fields.forEach(field => {
                    const div = document.createElement('div');
                    div.className = 'dynamic-field';
                    let requiredHtml = field.required ? '<span class="required">*</span>' : '';
                    div.innerHTML = `<label>${field.label} ${requiredHtml}</label>`;
                    
                    if (field.type === 'select') {
                        let options = '';
                        if (field.options) {
                            field.options.forEach(opt => {
                                options += `<option value="${opt}">${opt}</option>`;
                            });
                        }
                        div.innerHTML += `<select name="${field.name}" class="form-control" ${field.required ? 'required' : ''}>${options}</select>`;
                    } else if (field.type === 'textarea') {
                        div.innerHTML += `<textarea name="${field.name}" class="form-control" rows="3" ${field.required ? 'required' : ''} placeholder="Isi ${field.label.toLowerCase()}..."></textarea>`;
                    } else if (field.type === 'file') {
                        div.innerHTML += `<input type="file" name="${field.name}" class="form-control" accept=".pdf,.doc,.docx,.xlsx,.jpg,.jpeg,.png" ${field.required ? 'required' : ''}>`;
                        div.innerHTML += `<small class="text-muted">Format: PDF, DOC, DOCX, XLSX, JPG, PNG (Max 5MB)</small>`;
                    } else {
                        div.innerHTML += `<input type="${field.type}" name="${field.name}" class="form-control" placeholder="Isi ${field.label.toLowerCase()}" ${field.required ? 'required' : ''}>`;
                    }
                    
                    container.appendChild(div);
                });
            } else {
                container.innerHTML = `
                    <div class="dynamic-field">
                        <label>Tanggal Lapor <span class="required">*</span></label>
                        <input type="date" name="tanggal_lapor" class="form-control" required>
                    </div>
                    <div class="dynamic-field">
                        <label>File Lampiran</label>
                        <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.xlsx,.jpg,.jpeg,.png">
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            container.innerHTML = '<div class="alert alert-danger">Gagal memuat form. Silakan refresh halaman.</div>';
        });
    }

</script>
@endsection
