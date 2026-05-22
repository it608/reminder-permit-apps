<?php

namespace Database\Seeders;

use App\Models\PerusahaanPelaporan;
use Illuminate\Database\Seeder;

class PerusahaanPelaporanSeeder extends Seeder
{
    public function run(): void
    {
        $perusahaan = [
            // PT SEKAR BUMI TBK (SIDOARJO) dengan multiple KBLI
            ['nama_perusahaan' => 'PT SEKAR BUMI TBK (SIDOARJO)', 'kbli' => '10293'],
            ['nama_perusahaan' => 'PT SEKAR BUMI TBK (SIDOARJO)', 'kbli' => '10750'],
            ['nama_perusahaan' => 'PT SEKAR BUMI TBK (SIDOARJO)', 'kbli' => '10296'],
            ['nama_perusahaan' => 'PT SEKAR BUMI TBK (SIDOARJO)', 'kbli' => '10216'],
            ['nama_perusahaan' => 'PT SEKAR BUMI TBK (SIDOARJO)', 'kbli' => '10213'],
            ['nama_perusahaan' => 'PT SEKAR BUMI TBK (SIDOARJO)', 'kbli' => '46324'],
            
            // PT Sekar Bumi Tbk (Tebel)
            ['nama_perusahaan' => 'PT Sekar Bumi Tbk (Tebel)', 'kbli' => '02209'],
            
            // PT Sekar Bumi Tbk (Cikupa)
            ['nama_perusahaan' => 'PT Sekar Bumi Tbk (Cikupa)', 'kbli' => '10293'],
            ['nama_perusahaan' => 'PT Sekar Bumi Tbk (Cikupa)', 'kbli' => '10750'],
            ['nama_perusahaan' => 'PT Sekar Bumi Tbk (Cikupa)', 'kbli' => '10296'],
            
            // PT Sekar Bumi Industri
            ['nama_perusahaan' => 'PT Sekar Bumi Industri', 'kbli' => '10296'],
            ['nama_perusahaan' => 'PT Sekar Bumi Industri', 'kbli' => '10750'],
            ['nama_perusahaan' => 'PT Sekar Bumi Industri', 'kbli' => '10216'],
            
            // PT Sekar Bumi Distrindo
            ['nama_perusahaan' => 'PT Sekar Bumi Distrindo', 'kbli' => '46321'],
            ['nama_perusahaan' => 'PT Sekar Bumi Distrindo', 'kbli' => '46206'],
            ['nama_perusahaan' => 'PT Sekar Bumi Distrindo', 'kbli' => '46324'],
            
            // PT Sekar Katokichi
            ['nama_perusahaan' => 'PT Sekar Katokichi', 'kbli' => '10293'],
            ['nama_perusahaan' => 'PT Sekar Katokichi', 'kbli' => '10750'],
            ['nama_perusahaan' => 'PT Sekar Katokichi', 'kbli' => '10799'],
            
            // PT Bumi Pangan Utama
            ['nama_perusahaan' => 'PT Bumi Pangan Utama', 'kbli' => '10293'],
            ['nama_perusahaan' => 'PT Bumi Pangan Utama', 'kbli' => '10750'],
            
            // PT Bumi Pangan Sejahtera
            ['nama_perusahaan' => 'PT Bumi Pangan Sejahtera', 'kbli' => '10293'],
            ['nama_perusahaan' => 'PT Bumi Pangan Sejahtera', 'kbli' => '10750'],
            ['nama_perusahaan' => 'PT Bumi Pangan Sejahtera', 'kbli' => '46206'],
            
            // PT Bumifood Agro Industri
            ['nama_perusahaan' => 'PT Bumifood Agro Industri', 'kbli' => '46339'],
            ['nama_perusahaan' => 'PT Bumifood Agro Industri', 'kbli' => '46319'],
            ['nama_perusahaan' => 'PT Bumifood Agro Industri', 'kbli' => '10313'],
            ['nama_perusahaan' => 'PT Bumifood Agro Industri', 'kbli' => '10794'],
            ['nama_perusahaan' => 'PT Bumifood Agro Industri', 'kbli' => '10793'],
            ['nama_perusahaan' => 'PT Bumifood Agro Industri', 'kbli' => '10740'],
            ['nama_perusahaan' => 'PT Bumifood Agro Industri', 'kbli' => '10750'],
            
            // PT Sentra Budidaya Biotek
            ['nama_perusahaan' => 'PT Sentra Budidaya Biotek', 'kbli' => '03259'],
            
            // PT Sekar Golden Harvesta Indonesia
            ['nama_perusahaan' => 'PT Sekar Golden Harvesta Indonesia', 'kbli' => '10801'],
        ];
        
        foreach ($perusahaan as $data) {
            PerusahaanPelaporan::updateOrCreate(
                [
                    'nama_perusahaan' => $data['nama_perusahaan'],
                    'kbli' => $data['kbli']
                ],
                $data
            );
        }
    }
}