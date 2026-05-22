<?php

namespace Database\Seeders;

use App\Models\JenisLaporan;
use Illuminate\Database\Seeder;

class JenisLaporanSeeder extends Seeder
{
    public function run(): void
    {
        $laporans = [
            // Ketenagakerjaan
            ['nama_laporan' => 'Laporan Ketenagakerjaan TKA', 'kategori' => 'Ketenagakerjaan', 'frekuensi' => 'tahunan', 'deadline_hari' => 30, 'keterangan' => 'Setiap 1 tahun satu kali'],
            ['nama_laporan' => 'Wajib Lapor Ketenagakerjaan', 'kategori' => 'Ketenagakerjaan', 'frekuensi' => 'tahunan', 'deadline_hari' => 30, 'keterangan' => 'Setiap 1 tahun satu kali'],
            ['nama_laporan' => 'P2K3', 'kategori' => 'K3', 'frekuensi' => 'triwulan', 'deadline_hari' => 15, 'keterangan' => 'Laporan P2K3'],
            ['nama_laporan' => 'LKS Bipartit', 'kategori' => 'Ketenagakerjaan', 'frekuensi' => 'tahunan', 'deadline_hari' => 30, 'keterangan' => 'Laporan LKS Bipartit'],
            
            // Perizinan & Pelaporan
            ['nama_laporan' => 'LKPM', 'kategori' => 'Perizinan', 'frekuensi' => 'triwulan', 'deadline_hari' => 15, 'keterangan' => 'Laporan Kegiatan Penanaman Modal'],
            ['nama_laporan' => 'SIINAS', 'kategori' => 'Perizinan', 'frekuensi' => 'tahunan', 'deadline_hari' => 30, 'keterangan' => 'Sistem Informasi Industri Nasional'],
            ['nama_laporan' => 'Restrukturisasi Mesin', 'kategori' => 'Perindustrian', 'frekuensi' => 'tahunan', 'deadline_hari' => 30, 'keterangan' => 'Laporan restrukturisasi mesin'],
            
            // Perdagangan
            ['nama_laporan' => 'Realisasi Impor', 'kategori' => 'Perdagangan', 'frekuensi' => 'bulanan', 'deadline_hari' => 10, 'keterangan' => 'Laporan realisasi impor'],
            ['nama_laporan' => 'Realisasi Ekspor', 'kategori' => 'Perdagangan', 'frekuensi' => 'bulanan', 'deadline_hari' => 10, 'keterangan' => 'Laporan realisasi ekspor'],
            ['nama_laporan' => 'SISWAS NK', 'kategori' => 'Perdagangan', 'frekuensi' => 'bulanan', 'deadline_hari' => 10, 'keterangan' => 'Sistem Wasdar NK'],
            
            // Lingkungan
            ['nama_laporan' => 'Pelaporan Lingkungan', 'kategori' => 'Lingkungan', 'frekuensi' => 'semester', 'deadline_hari' => 30, 'keterangan' => 'Laporan lingkungan hidup'],
            ['nama_laporan' => 'Limbah B3', 'kategori' => 'Lingkungan', 'frekuensi' => 'triwulan', 'deadline_hari' => 15, 'keterangan' => 'Laporan limbah B3'],
            ['nama_laporan' => 'Air Limbah', 'kategori' => 'Lingkungan', 'frekuensi' => 'bulanan', 'deadline_hari' => 10, 'keterangan' => 'Laporan air limbah'],
            ['nama_laporan' => 'Laporan Emisi', 'kategori' => 'Lingkungan', 'frekuensi' => 'semester', 'deadline_hari' => 30, 'keterangan' => 'Laporan emisi udara'],
            ['nama_laporan' => 'Laporan WLTK', 'kategori' => 'Lingkungan', 'frekuensi' => 'tahunan', 'deadline_hari' => 30, 'keterangan' => 'Laporan Wajib Lapor Triwulan Ketenagakerjaan'],
        ];
        
        foreach ($laporans as $laporan) {
            JenisLaporan::create($laporan);
        }
    }
}