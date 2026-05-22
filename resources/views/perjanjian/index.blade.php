@extends('layouts.app')

@section('title', 'Data Perjanjian')

@section('content')
<style>
    .page-header {
        margin-bottom: 28px;
    }
    
    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }
    
    .page-subtitle {
        color: #64748b;
        font-size: 0.85rem;
    }
    
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    
    .stat-mini {
        background: white;
        border-radius: 16px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .stat-mini-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stat-mini-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
    }
    
    .stat-mini-label {
        font-size: 0.7rem;
        color: #64748b;
    }
    
    .btn-add {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102,126,234,0.35);
        color: white;
    }
    
    .table-container {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e9ecef;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table th {
        padding: 14px 12px;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 700;
        color: #475569;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .data-table td {
        padding: 14px 12px;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .data-table tr:hover {
        background: #f8fafc;
    }
    
    .lampiran-link {
        background: #e0e7ff;
        color: #4338ca;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.7rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    
    .lampiran-link:hover {
        background: #4338ca;
        color: white;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .status-active { background: #dbeafe; color: #1e40af; }
    .status-warning { background: #fef3c7; color: #92400e; }
    .status-danger { background: #fee2e2; color: #991b1b; }
    
    .action-btns {
        display: flex;
        gap: 8px;
    }
    
    .btn-edit {
        background: #e0e7ff;
        color: #a56840;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.7rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-detail {
        background: #e0e7ff;
        color: #38ca70;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.7rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    .btn-delete {
        background: #fee2e2;
        color: #991b1b;
        border: none;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.7rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    @media (max-width: 1024px) {
        .stats-cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .stats-cards {
            grid-template-columns: 1fr;
        }
        
        .data-table th, .data-table td {
            padding: 10px 8px;
            font-size: 0.75rem;
        }
        
        .action-btns {
            flex-direction: column;
        }
    }
</style>

@php
    $totalPerjanjian = App\Models\Perjanjian::count();
    $aktifPerjanjian = App\Models\Perjanjian::where('deadline_perpanjangan', '>', now())->count();
    $expiring30 = App\Models\Perjanjian::where('deadline_perpanjangan', '<=', now()->addDays(30))
        ->where('deadline_perpanjangan', '>=', now())->count();
    $expired = App\Models\Perjanjian::where('deadline_perpanjangan', '<', now())->count();
@endphp

<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 class="page-title">📄 Data Perjanjian</h1>
            <p class="page-subtitle">Kelola dan pantau semua perjanjian perusahaan</p>
        </div>
        <a href="{{ route('perjanjian.create') }}" class="btn-add">
            <i class="fas fa-plus-circle"></i> Tambah Perjanjian
        </a>
    </div>
</div>

<!-- Mini Stats -->
<div class="stats-cards">
    <div class="stat-mini">
        <div class="stat-mini-icon" style="background: #dbeafe;"><i class="fas fa-file-signature" style="color: #3b82f6;"></i></div>
        <div>
            <div class="stat-mini-value">{{ $totalPerjanjian }}</div>
            <div class="stat-mini-label">Total Perjanjian</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon" style="background: #dcfce7;"><i class="fas fa-check-circle" style="color: #10b981;"></i></div>
        <div>
            <div class="stat-mini-value">{{ $aktifPerjanjian }}</div>
            <div class="stat-mini-label">Aktif</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon" style="background: #fef3c7;"><i class="fas fa-clock" style="color: #f59e0b;"></i></div>
        <div>
            <div class="stat-mini-value">{{ $expiring30 }}</div>
            <div class="stat-mini-label">Akan Expired (30 hr)</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon" style="background: #fee2e2;"><i class="fas fa-times-circle" style="color: #ef4444;"></i></div>
        <div>
            <div class="stat-mini-value">{{ $expired }}</div>
            <div class="stat-mini-label">Expired</div>
        </div>
    </div>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Pihak Pertama</th>
                <th>Pihak Kedua</th>
                <th class="col-obyek">Obyek Perjanjian</th>
                <th>Tgl Perjanjian</th>
                <th>Jangka Waktu</th>
                <th>Deadline</th>
                <th>Status</th>
                <th>Lampiran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($perjanjians as $janji)
            @php
                $deadline = \Carbon\Carbon::parse($janji->deadline_perpanjangan);
                $daysLeft = round(now()->diffInDays($deadline, false)); // ← dibulatkan
                if ($daysLeft < 0) {
                    $statusClass = 'danger';
                    $statusText = 'Expired';
                } elseif ($daysLeft <= 30) {
                    $statusClass = 'warning';
                    $statusText = $daysLeft . ' hari';
                } else {
                    $statusClass = 'active';
                    $statusText = 'Aktif';
                }
            @endphp
            <tr>
                <td><strong>{{ Str::limit($janji->pihak_pertama, 20) }}</strong></td>
                <td>{{ Str::limit($janji->pihak_kedua, 20) }}</td>
                <td class="col-obyek">{{ Str::limit($janji->obyek_perjanjian, 40) }}</td>
                <td>{{ \Carbon\Carbon::parse($janji->tgl_perjanjian)->format('d/m/Y') }}</td>
                <td>{{ $janji->jangka_waktu }}</td>
                <td>{{ \Carbon\Carbon::parse($janji->deadline_perpanjangan)->format('d/m/Y') }}</td>
                <td><span class="status-badge status-{{ $statusClass }}">{{ $statusText }}</span></td>
                <td>
                    @if($janji->lampirans && $janji->lampirans->count() > 0)
                        <a href="{{ route('perjanjian.downloadAll', $janji->id) }}" class="lampiran-link" target="_blank">
                            <i class="fas fa-download"></i> {{ $janji->lampirans->count() }} file
                        </a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    <div class="action-btns">
                        <a href="{{ route('perjanjian.show', $janji->id) }}" class="btn-detail">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                        <a href="{{ route('perjanjian.edit', $janji->id) }}" class="btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('perjanjian.destroy', $janji->id) }}" method="POST" onsubmit="return confirm('Yakin hapus perjanjian ini?')" style="display: none;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align: center; padding: 60px;">
                    <i class="fas fa-folder-open" style="font-size: 48px; color: #cbd5e1;"></i>
                    <h4 style="margin-top: 16px;">Belum Ada Data Perjanjian</h4>
                    <p style="color: #94a3b8;">Mulai dengan menambahkan perjanjian pertama Anda</p>
                    <a href="{{ route('perjanjian.create') }}" class="btn-add" style="display: inline-flex; margin-top: 8px;">
                        <i class="fas fa-plus-circle"></i> Tambah Perjanjian
                    </a>
                </table>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@if($perjanjians->hasPages())
<div style="padding: 16px 20px; background: white; border-top: 1px solid #e9ecef; border-radius: 0 0 20px 20px;">
    {{ $perjanjians->links() }}
</div>
@endif
@endsection
