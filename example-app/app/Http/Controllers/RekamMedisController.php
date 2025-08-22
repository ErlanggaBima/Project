<?php
namespace App\Http\Controllers;

use App\Models\RekamMedis;
use Illuminate\Http\Request;

class RekamMedisController extends Controller
{
    public function index()
    {
        $rekamMedis = RekamMedis::latest()->get();
        return view('rekam_medis.index', compact('rekamMedis'));
    }

    public function create()
    {
        return view('rekam_medis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_rekam_medis' => 'required|unique:rekam_medis',
            'nama_pasien' => 'required',
            'umur' => 'required|integer',
            'tanggal_kunjungan' => 'required|date',
            'diagnosis' => 'required',
        ]);

        RekamMedis::create($request->all());

        return redirect()->route('rekam-medis.index')
            ->with('success', 'Data rekam medis berhasil ditambahkan.');
    }

    public function edit(RekamMedis $rekamMedi)
    {
        return view('rekam-medis.edit', compact('rekamMedi'));
    }

    public function update(Request $request, RekamMedis $rekamMedi)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'umur' => 'required|integer',
            'tanggal_kunjungan' => 'required|date',
            'diagnosis' => 'required',
        ]);

        $rekamMedi->update($request->all());

        return redirect()->route('rekam-medis.index')
            ->with('success', 'Data rekam medis berhasil diperbarui.');
    }

    public function destroy(RekamMedis $rekamMedi)
    {
        $rekamMedi->delete();

        return redirect()->route('rekam-medis.index')
            ->with('success', 'Data rekam medis berhasil dihapus.');
    }
}
