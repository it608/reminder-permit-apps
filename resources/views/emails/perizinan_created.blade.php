<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Notifikasi Perizinan Baru</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #2c7da0, #1f5068);
            color: white;
            padding: 25px 20px;
            text-align: center;
        }
        .header h2 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px 25px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .info-table td {
            padding: 12px 8px;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-table td:first-child {
            font-weight: bold;
            width: 35%;
            background-color: #f8f9fa;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #856404;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
            border-top: 1px solid #dee2e6;
        }
        .alert {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 12px;
            margin: 20px 0;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📄 Notifikasi Perizinan Baru</h2>
            <p>Sistem Manajemen Perizinan</p>
        </div>

        <div class="content">
            <p>Yth. Tim IT,</p>
            <p>Berikut adalah data perizinan baru yang telah ditambahkan ke dalam sistem:</p>

            <table class="info-table">
                <tr>
                    <td>🏢 Perusahaan</td>
                    <td><strong>{{ $perizinan->perusahaan }}</strong></td>
                </tr>
                <tr>
                    <td>🔢 KBLI</td>
                    <td>{{ $perizinan->kbli }}</td>
                </tr>
                <tr>
                    <td>📑 No Perizinan</td>
                    <td><strong>{{ $perizinan->no_perizinan }}</strong></td>
                </tr>
                <tr>
                    <td>🏛 Instansi Penerbit</td>
                    <td>{{ $perizinan->instansi_penerbit }}</td>
                </tr>
                <tr>
                    <td>📅 Tanggal Perizinan</td>
                    <td>{{ \Carbon\Carbon::parse($perizinan->tgl_perizinan)->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td>⏳ Masa Berlaku Sampai</td>
                    <td>{{ \Carbon\Carbon::parse($perizinan->masa_berlaku_sampai)->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td>⚠️ Deadline Perpanjangan</td>
                    <td>
                        {{ \Carbon\Carbon::parse($perizinan->deadline_perpanjangan)->format('d/m/Y') }}
                        @if(\Carbon\Carbon::parse($perizinan->deadline_perpanjangan)->isPast())
                            <span class="badge badge-warning" style="margin-left: 10px;">⚠️ Lewat</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>📎 Jumlah Lampiran</td>
                    <td>{{ $lampiranCount }} file</td>
                </tr>
                @if($perizinan->keterangan)
                <tr>
                    <td>📝 Keterangan</td>
                    <td>{{ $perizinan->keterangan }}</td>
                </tr>
                @endif
            </table>

            @if(\Carbon\Carbon::parse($perizinan->deadline_perpanjangan)->isPast())
            <div class="alert">
                ⚠️ <strong>Perhatian!</strong> Deadline perpanjangan sudah lewat dari tanggal hari ini.
            </div>
            @endif

            <p style="margin-top: 25px;">
                Silakan akses sistem untuk melihat detail lengkap dan mengelola data perizinan.
            </p>
            <p>
                Terima kasih.<br>
                <strong>Sistem Manajemen Perizinan - Bumi Pangan Utama</strong>
            </p>
        </div>

        <div class="footer">
            <p>Email ini dikirim secara otomatis oleh sistem. Mohon tidak membalas email ini.</p>
            <p>&copy; {{ date('Y') }} Bumi Pangan Utama - All rights reserved.</p>
        </div>
    </div>
</body>
</html>