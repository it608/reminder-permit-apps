<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\MasterKbli;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $data = [

            'PT SEKAR BUMI TBK (SIDOARJO)' => [
                '10293',
                '10750',
                '10296',
                '10216',
                '10213',
                '46324'
            ],

            'PT Sekar Bumi Tbk (Tebel)' => [
                '02209'
            ],

            'PT Sekar Bumi Tbk (Cikupa)' => [
                '10293',
                '10750',
                '10296'
            ],

            'PT Sekar Bumi Industri' => [
                '10296',
                '10750',
                '10216'
            ],

            'PT Sekar Bumi Distrindo' => [
                '46321',
                '46206',
                '46324'
            ],

            'PT Sekar Katokichi' => [
                '10293',
                '10750',
                '10799'
            ],

            'PT Bumi Pangan Utama' => [
                '10293',
                '10750'
            ],

            'PT Bumi Pangan Sejahtera' => [
                '10293',
                '10750',
                '46206'
            ],

            'PT Bumifood Agro Industri' => [
                '46339',
                '46319',
                '10313',
                '10794',
                '10793',
                '10740',
                '10750'
            ],

            'PT Sentra Budidaya Biotek' => [
                '03259'
            ],

            'PT Sekar Golden Harvesta Indonesia' => [
                '10801'
            ],
        ];

        foreach ($data as $companyName => $kblis) {

            $company = Company::create([
                'nama' => $companyName
            ]);

            foreach ($kblis as $kbli) {

                MasterKbli::create([
                    'company_id' => $company->id,
                    'kbli' => $kbli
                ]);
            }
        }
    }
}