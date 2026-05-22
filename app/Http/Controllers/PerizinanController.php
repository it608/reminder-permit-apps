<?php

namespace App\Http\Controllers;

use App\Models\Perizinan;
use App\Models\PerizinanLampiran;
use App\Models\Company;
use App\Mail\PerizinanCreatedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use ZipArchive;
use Illuminate\Support\Facades\Storage;

class PerizinanController extends Controller
{
    public function index()
    {
        $perizinans = Perizinan::with('lampirans')->latest()->paginate(10);
        return view('perizinan.index', compact('perizinans'));
    }

    public function create()
    {
        $companies = Company::with('kblis')->get();

        return view('perizinan.create', compact('companies'));
    }
    
    public function downloadAllLampiran($id)
    {
        $perizinan = Perizinan::with('lampirans')->findOrFail($id);
        
        if ($perizinan->lampirans->isEmpty()) {
            return back()->with('error', 'Tidak ada lampiran untuk didownload');
        }
        
        // Buat nama file zip
        $zipFileName = 'lampiran_perizinan_' . $perizinan->id . '_' . date('Ymd_His') . '.zip';
        $zipPath = storage_path('app/temp/' . $zipFileName);
        
        // Buat folder temp jika belum ada
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0777, true);
        }
        
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
            foreach ($perizinan->lampirans as $lampiran) {
                $filePath = storage_path('app/public/' . $lampiran->path_file);
                if (file_exists($filePath)) {
                    $namaFile = $lampiran->nama_file ?? basename($lampiran->path_file);
                    $zip->addFile($filePath, $namaFile);
                }
            }
            $zip->close();
        }
        
        // Download file zip
        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }

    public function store2(Request $request)
    {
        $request->validate([
            'kbli' => 'required',
            'perusahaan' => 'required',
            'nama_perizinan' => 'required',
            'no_perizinan' => 'required|unique:perizinans',
            'tgl_perizinan' => 'required|date',
            'masa_berlaku_sampai' => 'required|date',
            'instansi_penerbit' => 'required',
            'deadline_perpanjangan' => 'required|date',
            'keterangan' => 'nullable',
            'lampiran_files.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120'
        ]);

        $perizinan = Perizinan::create($request->except('lampiran_files'));
        
        $lampiranCount = 0;
        
        // Upload multiple files
        if ($request->hasFile('lampiran_files')) {
            foreach ($request->file('lampiran_files') as $file) {
                $originalName = $file->getClientOriginalName();
                $filename = time() . '_' . uniqid() . '_' . $originalName;
                $path = $file->storeAs('perizinan_lampiran', $filename, 'public');
                
                PerizinanLampiran::create([
                    'perizinan_id' => $perizinan->id,
                    'nama_file' => $originalName,
                    'path_file' => $path,
                    'tipe_file' => $file->getClientMimeType(),
                    'ukuran_file' => $file->getSize()
                ]);
                
                $lampiranCount++;
            } // <-- HANYA SATU KURUNG TUTUP UNTUK foreach
        } // <-- KURUNG TUTUP UNTUK IF

        // ==========================================
        // KIRIM EMAIL NOTIFIKASI
        // ==========================================
        try {
            Mail::to('it@bumipanganutama.com')
                ->cc('its.bpu22@gmail.com')
                ->send(new PerizinanCreatedMail($perizinan, $lampiranCount));
        } catch (\Exception $e) {
            \Log::error('Email notifikasi gagal dikirim: ' . $e->getMessage());
        }

        return redirect()->route('perizinan.index')->with('success', 'Perizinan berhasil ditambahkan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kbli' => 'required',
            'perusahaan' => 'required',
            'nama_perizinan' => 'required',
            'no_perizinan' => 'required|unique:perizinans',
            'tgl_perizinan' => 'required|date',
            'masa_berlaku_sampai' => 'required|date',
            'instansi_penerbit' => 'required',
            'deadline_perpanjangan' => 'required|date',
            'keterangan' => 'nullable',
            'lampiran_files.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120'
        ]);

        $perizinan = Perizinan::create($request->except('lampiran_files'));
        
        // Upload multiple files
        if ($request->hasFile('lampiran_files')) {
            foreach ($request->file('lampiran_files') as $file) {
                $originalName = $file->getClientOriginalName();
                $filename = time() . '_' . uniqid() . '_' . $originalName;
                $path = $file->storeAs('perizinan_lampiran', $filename, 'public');
                
                PerizinanLampiran::create([
                    'perizinan_id' => $perizinan->id,
                    'nama_file' => $originalName,
                    'path_file' => $path,
                    'tipe_file' => $file->getClientMimeType(),
                    'ukuran_file' => $file->getSize()
                ]);
            }
        }

        return redirect()->route('perizinan.index')->with('success', 'Perizinan berhasil ditambahkan');
    }

    // INI METHOD SHOW YANG DIPERBAIKI
    public function show($id)
    {
        $perizinan = Perizinan::with('lampirans')->findOrFail($id);
        return view('perizinan.show', compact('perizinan'));
    }

    public function edit($id)
    {
        $perizinan = Perizinan::with('lampirans')->findOrFail($id);
        return view('perizinan.edit', compact('perizinan'));
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());

        $request->validate([
            'kbli' => 'required',
            'perusahaan' => 'required',
            'no_perizinan' => 'required|unique:perizinans,no_perizinan,' . $id,
            'tgl_perizinan' => 'required|date',
            'masa_berlaku_sampai' => 'required|date',
            'instansi_penerbit' => 'required',
            'deadline_perpanjangan' => 'required|date',
            'keterangan' => 'nullable',
            'lampiran_files.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120'
        ]);

        $perizinan = Perizinan::findOrFail($id);

        // Update data utama
        $perizinan->update($request->except('lampiran_files'));

        // Upload multiple files baru
        if ($request->hasFile('lampiran_files')) {

            foreach ($request->file('lampiran_files') as $file) {

                $originalName = $file->getClientOriginalName();

                $filename = time() . '_' . uniqid() . '_' . $originalName;

                $path = $file->storeAs('perizinan_lampiran', $filename, 'public');

                PerizinanLampiran::create([
                    'perizinan_id' => $perizinan->id,
                    'nama_file' => $originalName,
                    'path_file' => $path,
                    'tipe_file' => $file->getClientMimeType(),
                    'ukuran_file' => $file->getSize()
                ]);
            }
        }

        return redirect()
            ->route('perizinan.index')
            ->with('success', 'Perizinan berhasil diupdate');
    }

    public function destroy($id)
    {
        $perizinan = Perizinan::findOrFail($id);
        
        // Hapus semua file lampiran
        foreach ($perizinan->lampirans as $lampiran) {
            Storage::disk('public')->delete($lampiran->path_file);
        }
        $perizinan->delete();
        return redirect()->route('perizinan.index')->with('success', 'Perizinan berhasil dihapus');
    }
    
    public function deleteLampiran($id)
    {
        $lampiran = PerizinanLampiran::findOrFail($id);
        Storage::disk('public')->delete($lampiran->path_file);
        $lampiran->delete();
        return back()->with('success', 'Lampiran berhasil dihapus');
    }
}