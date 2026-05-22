<?php

namespace App\Http\Controllers;

use App\Models\Perjanjian;
use App\Models\PerjanjianLampiran;
use Illuminate\Http\Request;
use ZipArchive;
use Illuminate\Support\Facades\Storage;

class PerjanjianController extends Controller
{
    public function index()
    {
        $perjanjians = Perjanjian::with('lampirans')->latest()->paginate(10);
        return view('perjanjian.index', compact('perjanjians'));
    }

    public function create()
    {
        return view('perjanjian.create');
    }

    public function downloadAllLampiran($id)
    {
        $perjanjian = Perjanjian::with('lampirans')->findOrFail($id);
        
        if ($perjanjian->lampirans->isEmpty()) {
            return back()->with('error', 'Tidak ada lampiran untuk didownload');
        }
        
        // Buat nama file zip
        $zipFileName = 'lampiran_perjanjian_' . $perjanjian->id . '_' . date('Ymd_His') . '.zip';
        $zipPath = storage_path('app/temp/' . $zipFileName);
        
        // Buat folder temp jika belum ada
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0777, true);
        }
        
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
            foreach ($perjanjian->lampirans as $lampiran) {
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


    public function store(Request $request)
    {
        try {
            // Validasi
            $validated = $request->validate([
                'pihak_pertama' => 'required',
                'pihak_kedua' => 'required',
                'obyek_perjanjian' => 'required',
                'tgl_perjanjian' => 'required|date',
                'jangka_waktu' => 'required',
                'deadline_perpanjangan' => 'required|date',
                'keterangan' => 'nullable',
                'lampiran_files.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120'
            ]);
            
            // SIMPAN MANUAL (tanpa create)
            $perjanjian = new Perjanjian();
            $perjanjian->pihak_pertama = $request->pihak_pertama;
            $perjanjian->pihak_kedua = $request->pihak_kedua;
            $perjanjian->obyek_perjanjian = $request->obyek_perjanjian;
            $perjanjian->tgl_perjanjian = $request->tgl_perjanjian;
            $perjanjian->jangka_waktu = $request->jangka_waktu;
            $perjanjian->deadline_perpanjangan = $request->deadline_perpanjangan;
            $perjanjian->keterangan = $request->keterangan;
            $perjanjian->save();
            
            // Cek apakah tersimpan
            \Log::info('Perjanjian tersimpan dengan ID: ' . $perjanjian->id);
            
            // Upload lampiran
            if ($request->hasFile('lampiran_files')) {
                foreach ($request->file('lampiran_files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $filename = time() . '_' . uniqid() . '_' . $originalName;
                    $path = $file->storeAs('perjanjian_lampiran', $filename, 'public');
                    
                    PerjanjianLampiran::create([
                        'perjanjian_id' => $perjanjian->id,
                        'nama_file' => $originalName,
                        'path_file' => $path,
                        'tipe_file' => $file->getClientMimeType(),
                        'ukuran_file' => $file->getSize()
                    ]);
                }
            }

            return redirect()->route('perjanjian.index')->with('success', 'Perjanjian berhasil ditambahkan');
            
        } catch (\Exception $e) {
            \Log::error('Error store perjanjian: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified perjanjian.
     */
    public function show($id)
    {
        $perjanjian = Perjanjian::with('lampirans')->findOrFail($id);
        return view('perjanjian.show', compact('perjanjian'));
    }

    /**
     * Show the form for editing the specified perjanjian.
     */
    public function edit($id)
    {
        $perjanjian = Perjanjian::with('lampirans')->findOrFail($id);
        return view('perjanjian.edit', compact('perjanjian'));
    }

    /**
     * Update the specified perjanjian.
     */
    public function update(Request $request, $id)
    {
        try {
            $perjanjian = Perjanjian::findOrFail($id);
            
            $request->validate([
                'pihak_pertama' => 'required',
                'pihak_kedua' => 'required',
                'obyek_perjanjian' => 'required',
                'tgl_perjanjian' => 'required|date',
                'jangka_waktu' => 'required',
                'deadline_perpanjangan' => 'required|date',
                'keterangan' => 'nullable',
                'lampiran_files.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120'
            ]);

            // Update data manual
            $perjanjian->pihak_pertama = $request->pihak_pertama;
            $perjanjian->pihak_kedua = $request->pihak_kedua;
            $perjanjian->obyek_perjanjian = $request->obyek_perjanjian;
            $perjanjian->tgl_perjanjian = $request->tgl_perjanjian;
            $perjanjian->jangka_waktu = $request->jangka_waktu;
            $perjanjian->deadline_perpanjangan = $request->deadline_perpanjangan;
            $perjanjian->keterangan = $request->keterangan;
            $perjanjian->save();
            
            // Upload lampiran baru jika ada
            if ($request->hasFile('lampiran_files')) {
                foreach ($request->file('lampiran_files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $filename = time() . '_' . uniqid() . '_' . $originalName;
                    $path = $file->storeAs('perjanjian_lampiran', $filename, 'public');
                    
                    PerjanjianLampiran::create([
                        'perjanjian_id' => $perjanjian->id,
                        'nama_file' => $originalName,
                        'path_file' => $path,
                        'tipe_file' => $file->getClientMimeType(),
                        'ukuran_file' => $file->getSize()
                    ]);
                }
            }

            return redirect()->route('perjanjian.index')->with('success', 'Perjanjian berhasil diupdate');
            
        } catch (\Exception $e) {
            \Log::error('Error update perjanjian: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        $perjanjian = Perjanjian::findOrFail($id);
        
        // Hapus semua file lampiran
        foreach ($perjanjian->lampirans as $lampiran) {
            Storage::disk('public')->delete($lampiran->path_file);
        }
        $perjanjian->delete();
        return redirect()->route('perjanjian.index')->with('success', 'Perjanjian berhasil dihapus');
    }
    
    public function deleteLampiran($id)
    {
        $lampiran = PerjanjianLampiran::findOrFail($id);
        Storage::disk('public')->delete($lampiran->path_file);
        $lampiran->delete();
        return back()->with('success', 'Lampiran berhasil dihapus');
    }
}