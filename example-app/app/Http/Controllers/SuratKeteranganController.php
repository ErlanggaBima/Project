<?php

namespace App\Http\Controllers;

use App\Models\SuratKeterangan;
use Illuminate\Http\Request;

class SuratKeteranganController extends Controller
{
    public function index()
    {
        $surat = SuratKeterangan::latest()->paginate(10);
        return view('surat_keterangan.index', compact('surat'));
    }

    public function create()
    {
        return view('surat_keterangan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_surat' => 'required|unique:surat_keterangan', // Pastikan nama tabel benar
            'nama_pasien' => 'required',
            'umur' => 'required|numeric',
            'alamat' => 'required',
            'isi_surat' => 'required',
            'tanggal' => 'required|date',
        ]);

        SuratKeterangan::create($request->all());
        return redirect()->route('surat-keterangan.index')->with('success', 'Surat berhasil dibuat.');
    }

    public function edit(SuratKeterangan $suratKeterangan)
    {
        return view('surat_keterangan.edit', compact('suratKeterangan'));
    }

    public function update(Request $request, SuratKeterangan $suratKeterangan)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'umur' => 'required|numeric',
            'alamat' => 'required',
            'isi_surat' => 'required',
            'tanggal' => 'required|date',
        ]);

        $suratKeterangan->update($request->all());
        return redirect()->route('surat-keterangan.index')->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy(SuratKeterangan $suratKeterangan)
    {
        $suratKeterangan->delete();
        return redirect()->route('surat-keterangan.index')->with('success', 'Surat berhasil dihapus.');
    }
}