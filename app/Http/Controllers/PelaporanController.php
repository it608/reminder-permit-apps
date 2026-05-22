<?php

namespace App\Http\Controllers;

use App\Models\Pelaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PelaporanController extends Controller
{
    public function index()
    {
        $pelaporans = Pelaporan::latest()->paginate(10);
        return view('pelaporan.index', compact('pelaporans'));
    }

    public function create()
    {
        return view('pelaporan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'tanggal_pelaporan' => 'required|date',
            'jenis' => 'required|in:bulanan,tahunan,insidental',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xlsx|max:2048'
        ]);

        $data = $request->all();
        $data['created_by'] = 'Admin';

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('pelaporan', $filename, 'public');
            $data['file'] = $path;
        }

        Pelaporan::create($data);
        return redirect()->route('pelaporan.index')->with('success', 'Pelaporan berhasil ditambahkan');
    }

    public function edit(Pelaporan $pelaporan)
    {
        return view('pelaporan.edit', compact('pelaporan'));
    }

    public function update(Request $request, Pelaporan $pelaporan)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'tanggal_pelaporan' => 'required|date',
            'jenis' => 'required|in:bulanan,tahunan,insidental',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xlsx|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('file')) {
            if ($pelaporan->file) {
                Storage::disk('public')->delete($pelaporan->file);
            }
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('pelaporan', $filename, 'public');
            $data['file'] = $path;
        }

        $pelaporan->update($data);
        return redirect()->route('pelaporan.index')->with('success', 'Pelaporan berhasil diupdate');
    }

    public function destroy(Pelaporan $pelaporan)
    {
        if ($pelaporan->file) {
            Storage::disk('public')->delete($pelaporan->file);
        }
        $pelaporan->delete();
        return redirect()->route('pelaporan.index')->with('success', 'Pelaporan berhasil dihapus');
    }
}