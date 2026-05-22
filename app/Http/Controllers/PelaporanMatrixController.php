<?php

namespace App\Http\Controllers;

use App\Models\PerusahaanPelaporan;
use App\Models\Company;
use App\Models\JenisLaporan;
use App\Models\PelaporanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PelaporanMatrixController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));
        $selectedPeriods = [
            'bulanan' => $request->get('bulan', 'Januari'),
            'triwulan' => $request->get('triwulan', 'TW 1'),
            'semester' => $request->get('semester', 'Semester 1'),
            'tahunan' => (string) $tahun,
        ];
        $companyId = $request->get('company_id');

        if (!$companyId && $request->get('perusahaan_id')) {
            $legacyPerusahaan = PerusahaanPelaporan::find($request->get('perusahaan_id'));
            $companyId = $legacyPerusahaan
                ? Company::where('nama', $legacyPerusahaan->nama_perusahaan)->value('id')
                : null;
        }

        $filters = [
            'status' => $request->get('status'),
            'company_id' => $companyId,
            'periode_pelaporan' => $request->get('periode_pelaporan'),
        ];

        $perusahaanOptions = Company::orderBy('nama')->get(['id', 'nama']);

        $companyQuery = Company::with('kblis')->orderBy('nama');

        if ($filters['company_id']) {
            $companyQuery->where('id', $filters['company_id']);
        }

        $jenisLaporanQuery = JenisLaporan::orderBy('kategori')->orderBy('nama_laporan');

        if (in_array($filters['periode_pelaporan'], ['bulanan', 'triwulan', 'semester', 'tahunan'])) {
            $jenisLaporanQuery->where('frekuensi', $filters['periode_pelaporan']);
        }

        $perusahaan = $companyQuery->get()
            ->map(function ($company) {
                $companyPelaporan = PerusahaanPelaporan::firstOrCreate(
                    [
                        'nama_perusahaan' => $company->nama,
                        'kbli' => '',
                    ]
                );

                $companyPelaporan->load('pelaporanDetails');

                $kbliPelaporans = $company->kblis
                    ->map(function ($kbli) use ($company) {
                        $pelaporan = PerusahaanPelaporan::firstOrCreate(
                        [
                            'nama_perusahaan' => $company->nama,
                            'kbli' => $kbli->kbli,
                        ]
                    );

                        $pelaporan->load('pelaporanDetails');

                        return (object) [
                            'kbli' => $kbli->kbli,
                            'pelaporan' => $pelaporan,
                        ];
                    })
                    ->values();

                return (object) [
                    'id' => $company->id,
                    'nama' => $company->nama,
                    'company_pelaporan' => $companyPelaporan,
                    'kbli_pelaporans' => $kbliPelaporans,
                ];
                });
        $jenisLaporan = $jenisLaporanQuery->get();

        if (in_array($filters['status'], ['belum', 'sudah'])) {
            $perusahaan = $perusahaan->filter(function ($item) use ($jenisLaporan, $selectedPeriods, $filters) {
                foreach ($jenisLaporan as $laporan) {
                    $periodeAktif = $selectedPeriods[strtolower($laporan->frekuensi)] ?? null;

                    if (strtolower($laporan->frekuensi) === 'triwulan') {
                        foreach ($item->kbli_pelaporans as $kbliRow) {
                            $detail = $kbliRow->pelaporan->pelaporanDetails->first(function ($detail) use ($laporan, $periodeAktif) {
                                return $detail->jenis_laporan_id == $laporan->id
                                    && $detail->periode == $periodeAktif;
                            });

                            $status = $detail ? $detail->status : 'belum';

                            if ($status === $filters['status']) {
                                return true;
                            }
                        }

                        continue;
                    }

                    $detail = $item->company_pelaporan->pelaporanDetails->first(function ($detail) use ($laporan, $periodeAktif) {
                        return $detail->jenis_laporan_id == $laporan->id
                            && $detail->periode == $periodeAktif;
                    });

                    $status = $detail ? $detail->status : 'belum';

                    if ($status === $filters['status']) {
                        return true;
                    }
                }

                return false;
            })->values();
        }
        
        return view('pelaporan.matrix', compact(
            'perusahaan',
            'jenisLaporan',
            'tahun',
            'selectedPeriods',
            'filters',
            'perusahaanOptions'
        ));
    }
    
    public function getForm($id)
    {
        $jenisLaporan = JenisLaporan::findOrFail($id);
        return response()->json([
            'form_fields' => $jenisLaporan->form_fields,
            'periode_format' => $jenisLaporan->periode_format,
            'nama_laporan' => $jenisLaporan->nama_laporan
        ]);
    }

    public function show($id)
    {
        $pelaporan = PelaporanDetail::with(['perusahaan', 'jenisLaporan'])->findOrFail($id);
        return view('pelaporan.detail', compact('pelaporan'));
    }

    public function input(Request $request, $perusahaanId, $jenisLaporanId)
    {
        $perusahaan = PerusahaanPelaporan::findOrFail($perusahaanId);

        $jenisLaporan = jenisLaporan::findOrFail($jenisLaporanId);
        $selectedPeriode = $request->query('periode');

        return view('pelaporan.input', compact(
            'perusahaan',
            'jenisLaporan',
            'selectedPeriode'
        ));
    }
    
    public function store(Request $request)
    {
        try {

            Log::info('Store pelaporan called', $request->all());

            $validated = $request->validate([
                'perusahaan_id'     => 'required|exists:perusahaan_pelaporans,id',
                'jenis_laporan_id'  => 'required|exists:jenis_laporans,id',
            ]);

            $jenisLaporan = JenisLaporan::findOrFail($request->jenis_laporan_id);

            $formFields = $jenisLaporan->form_fields ?? [];

            $formData = [];

            $nomorPelaporan   = null;
            $periodePelaporan = null;
            $tanggalBukti     = null;

            foreach ($formFields as $field) {

                $fieldName = $field['name'];

                // ================= FILE =================
                if ($field['type'] == 'file') {

                    if ($request->hasFile($fieldName)) {

                        $file = $request->file($fieldName);

                        $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();

                        $path = $file->storeAs(
                            'pelaporan_files',
                            $filename,
                            'public'
                        );

                        $formData[$fieldName] = $path;
                    }

                } else {

                    $value = $request->input($fieldName);

                    $formData[$fieldName] = $value;

                    // Mapping field penting
                    if ($fieldName == 'nomor_pelaporan') {
                        $nomorPelaporan = $value;
                    }

                    if ($fieldName == 'periode_pelaporan') {
                        $periodePelaporan = $value;
                    }

                    if ($fieldName == 'tanggal_bukti') {
                        $tanggalBukti = $value;
                    }
                }
            }

            $data = [
                'perusahaan_id'      => $request->perusahaan_id,
                'jenis_laporan_id'   => $request->jenis_laporan_id,

                // PERIODE UTAMA
                'periode'            => $periodePelaporan,

                'periode_pelaporan'  => $periodePelaporan,
                'nomor_pelaporan'    => $nomorPelaporan,

                'tanggal_lapor'      => $tanggalBukti ?: now(),

                'form_data'          => $formData,

                'status'             => 'sudah'
            ];

            PelaporanDetail::updateOrCreate(
                [
                    'perusahaan_id'    => $request->perusahaan_id,
                    'jenis_laporan_id' => $request->jenis_laporan_id,
                    'periode'          => $periodePelaporan
                ],
                $data
            );

            Log::info('Pelaporan saved successfully');

            return redirect()
                ->route('pelaporan.matrix')
                ->with('success', 'Data pelaporan berhasil disimpan');

        } catch (\Exception $e) {

            Log::error('Error saving pelaporan: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }
    
    public function perusahaanIndex()
    {
        $perusahaan = PerusahaanPelaporan::orderBy('nama_perusahaan')->get();
        return view('pelaporan.perusahaan', compact('perusahaan'));
    }
    
    public function perusahaanStore(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required',
            'kbli' => 'required'
        ]);
        
        PerusahaanPelaporan::create($request->all());
        return redirect()->route('pelaporan.perusahaan')->with('success', 'Perusahaan berhasil ditambahkan');
    }
    
    public function perusahaanDestroy($id)
    {
        $perusahaan = PerusahaanPelaporan::findOrFail($id);
        foreach ($perusahaan->pelaporanDetails as $detail) {
            if ($detail->file_path) Storage::disk('public')->delete($detail->file_path);
            $detail->delete();
        }
        $perusahaan->delete();
        return redirect()->route('pelaporan.perusahaan')->with('success', 'Perusahaan berhasil dihapus');
    }
}
