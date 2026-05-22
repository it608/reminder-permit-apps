@extends('layouts.app')

@section('title', 'Detail Perizinan')

@section('content')
<style>
    /* Full Width Layout */
    .detail-full {
        max-width: 100%;
        padding: 0;
        margin: -20px -20px 0 -20px;
    }
    
    .detail-card {
        background: white;
        border-radius: 0;
        box-shadow: none;
        overflow: hidden;
    }
    
    .detail-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        padding: 32px 40px;
        color: white;
    }
    
    .detail-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .detail-header p {
        font-size: 1rem;
        opacity: 0.92;
        margin-bottom: 0;
    }
    
    .detail-body {
        padding: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 28px;
    }
    
    .form-group {
        margin-bottom: 0;
    }
    
    .form-group-full {
        grid-column: 1 / -1;
    }
    
    .form-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .form-label i {
        color: #10b981;
        font-size: 1rem;
        width: 20px;
    }
    
    .form-control {
        width: 100%;
        padding: 14px 18px;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        font-size: 0.95rem;
        background: #f8fafc;
        color: #1e293b;
    }
    
    .readonly-value {
        width: 100%;
        padding: 14px 18px;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        font-size: 0.95rem;
        background: #f8fafc;
        color: #1e293b;
    }
    
    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    .status-active {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .status-warning {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-danger {
        background: #fee2e2;
        color: #991b1b;
    }
    
    /* Lampiran Section */
    .existing-lampiran {
        margin-bottom: 32px;
    }
    
    .existing-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 8px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .existing-title i {
        color: #10b981;
    }
    
    .lampiran-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 16px;
    }
    
    .lampiran-item {
        background: #f8fafc;
        border-radius: 14px;
        padding: 14px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }
    
    .lampiran-item:hover {
        background: #f1f5f9;
        transform: translateX(4px);
    }
    
    .lampiran-info {
        display: flex;
        align-items: center;
        gap: 14px;
        flex: 1;
        min-width: 0;
    }
    
    .lampiran-info i {
        font-size: 28px;
        flex-shrink: 0;
    }
    
    .lampiran-info i.fa-image { color: #3b82f6; }
    .lampiran-info i.fa-file-pdf { color: #ef4444; }
    .lampiran-info i.fa-file-word { color: #2563eb; }
    
    .lampiran-details {
        flex: 1;
        min-width: 0;
    }
    
    .lampiran-name {
        font-size: 0.85rem;
        font-weight: 500;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .lampiran-size {
        font-size: 0.7rem;
        color: #94a3b8;
        margin-top: 2px;
    }
    
    .btn-download {
        background: #e0e7ff;
        color: #4338ca;
        border: none;
        padding: 8px 14px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        font-size: 0.75rem;
    }
    
    .btn-download:hover {
        background: #4338ca;
        color: white;
    }
    
    .empty-lampiran {
        text-align: center;
        padding: 40px 20px;
        background: #f8fafc;
        border-radius: 16px;
        border: 1px dashed #cbd5e1;
    }
    
    .empty-lampiran i {
        font-size: 48px;
        color: #94a3b8;
        margin-bottom: 12px;
    }
    
    /* Action Buttons */
    .form-actions {
        display: flex;
        gap: 20px;
        margin-top: 48px;
        padding-top: 32px;
        border-top: 1.5px solid #e2e8f0;
    }
    
    .btn-back {
        background: #f1f5f9;
        color: #64748b;
        border: none;
        padding: 16px 36px;
        border-radius: 16px;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .btn-back:hover {
        background: #e2e8f0;
        color: #475569;
        transform: translateY(-2px);
    }
    
    .btn-edit {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        border: none;
        padding: 16px 36px;
        border-radius: 16px;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(245,158,11,0.3);
        color: white;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .detail-header {
            padding: 24px 28px;
        }
        
        .detail-header h1 {
            font-size: 1.4rem;
        }
        
        .detail-body {
            padding: 24px;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .lampiran-grid {
            grid-template-columns: 1fr;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-back, .btn-edit {
            justify-content: center;
        }
    }
</style>

@php
    $expiry = \Carbon\Carbon::parse($perizinan->masa_berlaku_sampai);
    $daysLeft = now()->diffInDays($expiry, false);
    if ($daysLeft < 0) {
        $statusClass = 'danger';
        $statusText = 'Expired';
        $statusIcon = 'fa-times-circle';
    } elseif ($daysLeft <= 30) {
        $statusClass = 'warning';
        $statusText = $daysLeft . ' hari lagi';
        $statusIcon = 'fa-clock';
    } else {
        $statusClass = 'active';
        $statusText = 'Aktif';
        $statusIcon = 'fa-check-circle';
    }
@endphp

<div class="detail-full">
    <div class="detail-card">
        <div class="detail-header">
            <h1><i class="fas fa-info-circle me-2"></i>Detail Perizinan</h1>
            <p>Informasi lengkap data perizinan dan dokumen lampiran</p>
        </div>
        
        <div class="detail-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-code"></i> KBLI
                    </label>
                    <div class="readonly-value">{{ $perizinan->kbli }}</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-building"></i> Perusahaan
                    </label>
                    <div class="readonly-value">{{ $perizinan->perusahaan }}</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-hashtag"></i> No Perizinan
                    </label>
                    <div class="readonly-value"><code>{{ $perizinan->no_perizinan }}</code></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-building-columns"></i> Instansi Penerbit
                    </label>
                    <div class="readonly-value">{{ $perizinan->instansi_penerbit }}</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-calendar-alt"></i> Tanggal Perizinan
                    </label>
                    <div class="readonly-value">{{ \Carbon\Carbon::parse($perizinan->tgl_perizinan)->translatedFormat('d / m / Y') }}</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-calendar-check"></i> Masa Berlaku Sampai
                    </label>
                    <div class="readonly-value">{{ \Carbon\Carbon::parse($perizinan->masa_berlaku_sampai)->translatedFormat('d / m / Y') }}</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-calendar-exclamation"></i> Deadline Perpanjangan
                    </label>
                    <div class="readonly-value">{{ \Carbon\Carbon::parse($perizinan->deadline_perpanjangan)->translatedFormat('d / m / Y') }}</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-flag-checkered"></i> Status
                    </label>
                    <div class="readonly-value">
                        <span class="status-badge status-{{ $statusClass }}">
                            <i class="fas {{ $statusIcon }}"></i> {{ $statusText }}
                        </span>
                    </div>
                </div>
                
                <!-- Existing Lampiran -->
                @if($perizinan->lampirans && $perizinan->lampirans->count() > 0)
                    <div class="form-group form-group-full existing-lampiran">
                        <div class="existing-title">
                            <i class="fas fa-paperclip"></i>
                            <span>Dokumen Lampiran ({{ $perizinan->lampirans->count() }} file)</span>
                        </div>
                        <div class="lampiran-grid">
                            @foreach($perizinan->lampirans as $lampiran)
                            @php
                                $ext = pathinfo($lampiran->nama_file, PATHINFO_EXTENSION);
                                $icon = 'fa-file';
                                $iconColor = '#64748b';
                                if (in_array($ext, ['jpg','jpeg','png'])) {
                                    $icon = 'fa-image';
                                    $iconColor = '#3b82f6';
                                } elseif ($ext == 'pdf') {
                                    $icon = 'fa-file-pdf';
                                    $iconColor = '#ef4444';
                                } elseif (in_array($ext, ['doc','docx'])) {
                                    $icon = 'fa-file-word';
                                    $iconColor = '#2563eb';
                                }
                                $sizeKB = round($lampiran->ukuran_file / 1024, 1);
                                $sizeLabel = $sizeKB > 1024 ? round($sizeKB / 1024, 1) . ' MB' : $sizeKB . ' KB';
                            @endphp
                            <div class="lampiran-item">
                                <div class="lampiran-info">
                                    <i class="fas {{ $icon }}" style="color: {{ $iconColor }}"></i>
                                    <div class="lampiran-details">
                                        <div class="lampiran-name">{{ $lampiran->nama_file }}</div>
                                        <div class="lampiran-size">{{ $sizeLabel }}</div>
                                    </div>
                                </div>
                                <!-- GANTI: Tombol Download menjadi Preview -->
                                <a href="{{ asset('storage/' . $lampiran->path_file) }}" class="btn-preview" target="_blank">
                                    <i class="fas fa-eye"></i> Preview
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="form-group form-group-full existing-lampiran">
                        <div class="existing-title">
                            <i class="fas fa-paperclip"></i>
                            <span>Dokumen Lampiran</span>
                        </div>
                        <div class="empty-lampiran">
                            <i class="fas fa-folder-open"></i>
                            <p>Belum ada dokumen lampiran</p>
                        </div>
                    </div>
                @endif
                
                <div class="form-group form-group-full">
                    <label class="form-label">
                        <i class="fas fa-info-circle"></i> Keterangan
                    </label>
                    <div class="readonly-value" style="min-height: 80px;">{{ $perizinan->keterangan ?: '-' }}</div>
                </div>
            </div>
            
            <div class="form-actions">
                <a href="{{ route('perizinan.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('perizinan.edit', $perizinan->id) }}" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit Perizinan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection