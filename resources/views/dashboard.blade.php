@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .welcome-card {
        background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        border-radius: 20px;
        padding: 24px 32px;
        margin-bottom: 24px;
        color: white;
    }
    
    .welcome-card h1 {
        font-size: 1.4rem;
        margin-bottom: 6px;
        font-weight: 600;
    }
    
    .welcome-card p {
        font-size: 0.85rem;
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 32px;
    }
    
    .stat-box {
        background: white;
        border-radius: 16px;
        padding: 18px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        position: relative;
    }
    
    .stat-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    .stat-box.warning-border {
        border-top: 3px solid #f59e0b;
    }
    
    .stat-box.danger-border {
        border-top: 3px solid #ef4444;
    }
    
    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }
    
    .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
    }
    
    .stat-label {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 10px;
    }
    
    .stat-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 600;
    }
    
    .stat-badge.warning {
        background: #fef3c7;
        color: #92400e;
    }
    
    .stat-badge.danger {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .stat-link {
        color: #3b82f6;
        text-decoration: none;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .kanban-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        margin-top: 8px;
    }
    
    .kanban-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1a1a2e;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .kanban-badge {
        background: #e9ecef;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        color: #495057;
    }
    
    .threshold-note {
        background: #f8f9fa;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        color: #6c757d;
    }
    
    .kanban-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 28px;
    }
    
    .kanban-column {
        background: #f8f9fa;
        border-radius: 16px;
        padding: 16px;
        min-height: 400px;
    }
    
    .column-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e9ecef;
    }
    
    .column-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #1a1a2e;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .column-count {
        background: #e9ecef;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .reminder-card {
        background: white;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        border-left: 3px solid;
        transition: all 0.2s;
        cursor: pointer;
    }
    
    .reminder-card:hover {
        transform: translateX(4px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .reminder-card.urgent { border-left-color: #ef4444; }
    .reminder-card.warning { border-left-color: #f59e0b; }
    .reminder-card.info { border-left-color: #3b82f6; }
    
    .card-header-flag {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    
    .card-title {
        font-size: 0.85rem;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 6px;
    }
    
    .card-subtitle {
        font-size: 0.7rem;
        color: #6c757d;
        margin-bottom: 10px;
    }
    
    .card-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #f0f0f0;
    }
    
    .days-left {
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .days-left.urgent { color: #ef4444; }
    .days-left.warning { color: #f59e0b; }
    .days-left.info { color: #3b82f6; }
    
    .type-badge {
        font-size: 0.6rem;
        padding: 2px 8px;
        border-radius: 12px;
    }
    
    .type-badge.perizinan { background: #e0e7ff; color: #4338ca; }
    .type-badge.perjanjian { background: #dcfce7; color: #166534; }
    
    .empty-column {
        text-align: center;
        padding: 40px 16px;
        color: #adb5bd;
    }
    
    .empty-column i {
        font-size: 32px;
        margin-bottom: 10px;
        opacity: 0.5;
    }
    
    .alert-banner {
        background: #fffbeb;
        border-left: 4px solid #f59e0b;
        border-radius: 12px;
        padding: 14px 20px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    
    .alert-content {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    
    .alert-icon {
        width: 38px;
        height: 38px;
        background: #fef3c7;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .alert-icon i {
        color: #f59e0b;
        font-size: 1rem;
    }
    
    .alert-text h5 {
        font-size: 0.85rem;
        font-weight: 700;
        color: #92400e;
        margin-bottom: 2px;
    }
    
    .alert-text p {
        font-size: 0.7rem;
        color: #78350f;
        margin-bottom: 0;
    }
    
    .legend {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.65rem;
    }
    
    @media (max-width: 900px) {
        .kanban-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
    }
    
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        
        .kanban-grid {
            grid-template-columns: 1fr;
        }
        
        .kanban-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }
</style>

<div class="welcome-card">
    <h1>Welcome back, Admin! 👋</h1>
    <p>Kelola perizinan, perjanjian dengan mudah dan cepat.</p>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-box {{ $expiringPerizinan > 0 || $expiredPerizinan > 0 ? ($expiredPerizinan > 0 ? 'danger-border' : 'warning-border') : '' }}">
        <div class="stat-icon" style="background: #dbeafe;">
            <i class="fas fa-id-card" style="color: #3b82f6; font-size: 1.2rem;"></i>
        </div>
        <div class="stat-value">{{ $totalPerizinan }}</div>
        <div class="stat-label">Total Perizinan</div>
        @if($expiringPerizinan > 0 || $expiredPerizinan > 0)
            <span class="stat-badge {{ $expiredPerizinan > 0 ? 'danger' : 'warning' }}">
                {{ $expiredPerizinan > 0 ? $expiredPerizinan.' expired' : $expiringPerizinan.' akan expired' }}
            </span>
        @endif
        <a href="{{ route('perizinan.index') }}" class="stat-link">
            Lihat detail <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    
    <div class="stat-box {{ $expiringPerjanjian > 0 || $expiredPerjanjian > 0 ? ($expiredPerjanjian > 0 ? 'danger-border' : 'warning-border') : '' }}">
        <div class="stat-icon" style="background: #dcfce7;">
            <i class="fas fa-file-signature" style="color: #10b981; font-size: 1.2rem;"></i>
        </div>
        <div class="stat-value">{{ $totalPerjanjian }}</div>
        <div class="stat-label">Total Perjanjian</div>
        @if($expiringPerjanjian > 0 || $expiredPerjanjian > 0)
            <span class="stat-badge {{ $expiredPerjanjian > 0 ? 'danger' : 'warning' }}">
                {{ $expiredPerjanjian > 0 ? $expiredPerjanjian.' terlewat' : $expiringPerjanjian.' segera' }}
            </span>
        @endif
        <a href="{{ route('perjanjian.index') }}" class="stat-link">
            Lihat detail <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    
    <div class="stat-box">
        <div class="stat-icon" style="background: #fef3c7;">
            <i class="fas fa-bell" style="color: #f59e0b; font-size: 1.2rem;"></i>
        </div>
        <div class="stat-value">{{ $totalReminder ?? 0 }}</div>
        <div class="stat-label">Total Critical</div>
    </div>
</div>

<!-- Alert Banner -->
@if(isset($totalUrgent) && $totalUrgent > 0)
<div class="alert-banner">
    <div class="alert-content">
        <div class="alert-icon"><i class="fas fa-bell"></i></div>
        <div class="alert-text">
            <h5>⚠️ {{ $totalUrgent }} item membutuhkan perhatian segera!</h5>
            <p>Dokumen mendekati masa berlaku dalam 30 hari ke depan</p>
        </div>
    </div>
    <div class="legend">
        <span class="legend-item"><span style="color:#ef4444;">🚩</span> Critical (≤30 hr)</span>
        <span class="legend-item"><span style="color:#f59e0b;">⚠️</span> Warning (31-60 hr)</span>
        <span class="legend-item"><span style="color:#3b82f6;">📌</span> Reminder (61-90 hr)</span>
    </div>
</div>
@endif

<!-- KANBAN BOARD REMINDER -->
<div class="kanban-header">
    <div class="kanban-title">
        <i class="fas fa-columns"></i> Board Reminder (90 Days Threshold)
        <span class="kanban-badge">{{ $totalReminderKanban ?? 0 }} Perlu Perhatian</span>
    </div>
    <div class="threshold-note">
        <i class="fas fa-calendar-alt"></i> Menampilkan dokumen dengan sisa waktu ≤90 hari
    </div>
</div>

<div class="kanban-grid">
    <!-- Kolom Critical -->
    <div class="kanban-column">
        <div class="column-header">
            <div class="column-title">
                <span style="color: #ef4444;">🚩</span> Critical
            </div>
            <div class="column-count" style="background: #fee2e2; color: #991b1b;">{{ $totalUrgent ?? 0 }}</div>
        </div>
        @forelse(($urgentItems ?? []) as $item)
        <div class="reminder-card urgent" onclick="window.location='{{ route($item['type'] . '.edit', $item['id']) }}'">
            <div class="card-header-flag">
                <span class="type-badge {{ $item['type'] }}">{{ ucfirst($item['type']) }}</span>
            </div>
            <div class="card-title">{{ Str::limit($item['title'], 30) }}</div>
            <div class="card-subtitle">{{ Str::limit($item['subtitle'], 35) }}</div>
            <div class="card-meta">
                <span class="days-left urgent">{{ $item['days_left'] }} hari lagi</span>
                <i class="fas fa-arrow-right" style="font-size: 0.7rem; color: #adb5bd;"></i>
            </div>
        </div>
        @empty
        <div class="empty-column">
            <i class="fas fa-check-circle" style="color: #10b981;"></i>
            <p style="font-size:0.75rem;">Tidak ada item Critical</p>
        </div>
        @endforelse
    </div>
    
    <!-- Kolom Warning -->
    <div class="kanban-column">
        <div class="column-header">
            <div class="column-title">
                <span style="color: #f59e0b;">⚠️</span> Warning
            </div>
            <div class="column-count" style="background: #fef3c7; color: #92400e;">{{ $totalWarning ?? 0 }}</div>
        </div>
        @forelse(($warningItems ?? []) as $item)
        <div class="reminder-card warning" onclick="window.location='{{ route($item['type'] . '.edit', $item['id']) }}'">
            <div class="card-header-flag">
                <span class="type-badge {{ $item['type'] }}">{{ ucfirst($item['type']) }}</span>
            </div>
            <div class="card-title">{{ Str::limit($item['title'], 30) }}</div>
            <div class="card-subtitle">{{ Str::limit($item['subtitle'], 35) }}</div>
            <div class="card-meta">
                <span class="days-left warning">{{ $item['days_left'] }} hari lagi</span>
                <i class="fas fa-arrow-right" style="font-size: 0.7rem; color: #adb5bd;"></i>
            </div>
        </div>
        @empty
        <div class="empty-column">
            <i class="fas fa-check-circle" style="color: #10b981;"></i>
            <p style="font-size:0.75rem;">Tidak ada item Warning</p>
        </div>
        @endforelse
    </div>
    
    <!-- Kolom Perhatian -->
    <div class="kanban-column">
        <div class="column-header">
            <div class="column-title">
                <span style="color: #3b82f6;">📌</span> Reminder
            </div>
            <div class="column-count" style="background: #dbeafe; color: #1e40af;">{{ $totalInfo ?? 0 }}</div>
        </div>
        @forelse(($infoItems ?? []) as $item)
        <div class="reminder-card info" onclick="window.location='{{ route($item['type'] . '.edit', $item['id']) }}'">
            <div class="card-header-flag">
                <span class="type-badge {{ $item['type'] }}">{{ ucfirst($item['type']) }}</span>
            </div>
            <div class="card-title">{{ Str::limit($item['title'], 30) }}</div>
            <div class="card-subtitle">{{ Str::limit($item['subtitle'], 35) }}</div>
            <div class="card-meta">
                <span class="days-left info">{{ $item['days_left'] }} hari lagi</span>
                <i class="fas fa-arrow-right" style="font-size: 0.7rem; color: #adb5bd;"></i>
            </div>
        </div>
        @empty
        <div class="empty-column">
            <i class="fas fa-check-circle" style="color: #10b981;"></i>
            <p style="font-size:0.75rem;">Tidak ada item perlu perhatian</p>
        </div>
        @endforelse
    </div>
</div>
@endsection