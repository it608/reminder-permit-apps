<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peringatan Perizinan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f4f7fc;
            padding: 20px;
            line-height: 1.6;
        }
        .container {
            max-width: 650px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }
        /* Header */
        .header {
            padding: 32px 24px;
            text-align: center;
            background: linear-gradient(135deg, #2c7da0 0%, #1a4d63 100%);
        }
        .header.warning {
            background: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.95; }
        }
        .header h1 {
            color: white;
            font-size: 28px;
            margin-bottom: 8px;
        }
        .header p {
            color: rgba(255,255,255,0.9);
            font-size: 16px;
        }
        /* Content */
        .content {
            padding: 32px;
        }
        /* Info Card */
        .info-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        }
        .info-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            width: 140px;
            font-weight: 600;
            color: #2c7da0;
        }
        .info-value {
            flex: 1;
            color: #333;
            font-weight: 500;
        }
        /* Badge */
        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: bold;
        }
        .badge-danger {
            background: #dc3545;
            color: white;
        }
        .badge-warning {
            background: #ffc107;
            color: #856404;
        }
        .badge-info {
            background: #17a2b8;
            color: white;
        }
        /* Alert Box */
        .alert-box {
            background: #fff3cd;
            border-left: 5px solid #ffc107;
            padding: 16px 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .alert-box.warning {
            background: #f8d7da;
            border-left-color: #dc3545;
        }
        .alert-box.warning strong {
            color: #dc3545;
        }
        .countdown {
            font-size: 36px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
        }
        .countdown-number {
            display: inline-block;
            background: #2c7da0;
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 32px;
        }
        .countdown-number.warning {
            background: #dc3545;
            animation: blink 1s infinite;
        }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        /* Button */
        .button {
            display: inline-block;
            background: #2c7da0;
            color: white;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .button:hover {
            background: #1a5f7a;
        }
        .button.warning {
            background: #dc3545;
        }
        .button.warning:hover {
            background: #b02a37;
        }
        /* Status Bar */
        .status-bar {
            background: #f0f0f0;
            border-radius: 10px;
            height: 8px;
            margin: 20px 0;
            overflow: hidden;
        }
        .status-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s;
        }
        .status-fill.warning {
            background: #dc3545;
        }
        .status-fill.warning-medium {
            background: #ffc107;
        }
        .status-fill.safe {
            background: #28a745;
        }
        /* Footer */
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
            border-top: 1px solid #dee2e6;
        }
        @media (max-width: 600px) {
            .info-row {
                flex-direction: column;
                padding: 10px 0;
            }
            .info-label {
                width: 100%;
                margin-bottom: 5px;
            }
            .content {
                padding: 20px;
            }
            .header h1 {
                font-size: 22px;
            }
            .countdown-number {
                font-size: 24px;
                padding: 8px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header {{ $warningLevel === 'warning' ? 'warning' : '' }}">
            @if($warningLevel === 'warning')
                <h1>⚠️ PERINGATAN KERAS ⚠️</h1>
                <p>Perizinan akan berakhir dalam <strong>{{ $daysLeftRounded }}</strong> hari!</p>
            @else
                <h1>📅 PENGINGAT PERIZINAN</h1>
                <p>Segera persiapkan perpanjangan</p>
            @endif
        </div>

        <!-- Content -->
        <div class="content">
            <p style="font-size: 16px; margin-bottom: 16px;">
                Yth. Tim Legal / Manajemen,<br>
            </p>
            <p>Berikut adalah perizinan yang akan segera berakhir:</p>

            <!-- Info Card -->
            <div class="info-card">
                <div class="info-row">
                    <div class="info-label">📑 No Perizinan</div>
                    <div class="info-value"><strong>{{ $perizinan->no_perizinan }}</strong></div>
                </div>
                <div class="info-row">
                    <div class="info-label">🏢 Perusahaan</div>
                    <div class="info-value">{{ $perizinan->perusahaan }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">🔢 KBLI</div>
                    <div class="info-value">{{ $perizinan->kbli }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">🏛 Instansi Penerbit</div>
                    <div class="info-value">{{ $perizinan->instansi_penerbit }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">📅 Tanggal Perizinan</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($perizinan->tgl_perizinan)->format('d F Y') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">⏳ Masa Berlaku Sampai</div>
                    <div class="info-value">
                        <strong>{{ $formattedDate }}</strong>
                    </div>
                </div>
            </div>

            <!-- Status Bar -->
            <div class="status-bar">
                @php
                    $totalDays = 365; // asumsi 1 tahun
                    $percentage = (($totalDays - $daysLeft) / $totalDays) * 100;
                    $percentage = min(100, max(0, $percentage));
                @endphp
                <div class="status-fill 
                    @if($daysLeft <= 30) warning
                    @elseif($daysLeft <= 60) warning-medium
                    @else safe
                    @endif"
                    style="width: {{ $percentage }}%">
                </div>
            </div>

            <!-- Countdown -->
            <div class="countdown">
                <span class="countdown-number {{ $daysLeft <= 30 ? 'warning' : '' }}">
                    {{ $daysLeftRounded }} Hari Lagi
                </span>
            </div>

            <!-- Alert Box -->
            @if($warningLevel === 'warning')
                <div class="alert-box warning">
                    <strong>⚠️ PERHATIAN!</strong><br>
                    Perizinan <strong>{{ $perizinan->no_perizinan }}</strong> akan berakhir dalam 
                    <strong>{{ $daysLeftRounded }} hari</strong> ({{ $formattedDate }})!<br>
                    <span style="color: #dc3545;">Segera lakukan perpanjangan sebelum melewati batas waktu!</span>
                </div>
            @else
                <div class="alert-box">
                    <strong>📢 Pemberitahuan:</strong><br>
                    Perizinan akan berakhir dalam <strong>{{ $daysLeftRounded }} hari</strong>.<br>
                    Mohon persiapkan dokumen perpanjangan dari sekarang.
                </div>
            @endif

            <!-- Action Button -->
            <div style="text-align: center;">
                <a href="{{ url('/perizinan') }}" class="button {{ $daysLeft <= 30 ? 'warning' : '' }}">
                    @if($daysLeft <= 30)
                        🔥 Segera Perpanjang Sekarang →
                    @else
                        🔗 Lihat Detail di Sistem →
                    @endif
                </a>
            </div>

            <!-- Info Tambahan -->
            <div style="margin-top: 30px; padding: 16px; background: #e8f4f8; border-radius: 8px;">
                <p style="font-size: 13px; color: #2c7da0; margin: 0;">
                    💡 <strong>Tips:</strong> Siapkan dokumen berikut untuk perpanjangan:<br>
                    - Salinan izin sebelumnya<br>
                    - Laporan realisasi (jika ada)<br>
                    - Dokumen legal perusahaan terbaru
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                Email ini dikirim secara otomatis oleh <strong>Sistem Perizinan Bumi Pangan Utama</strong><br>
                Jika ada pertanyaan, hubungi tim IT di <a href="mailto:it@bumipanganutama.com">it@bumipanganutama.com</a>
            </p>
            <p>&copy; {{ date('Y') }} Bumi Pangan Utama - All rights reserved.</p>
        </div>
    </div>
</body>
</html>