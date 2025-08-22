@extends('layouts.app')

@section('content')
<div class="card p-4 shadow-sm">
    <h3>Rekam Medis Pasien</h3>

    <div class="d-flex justify-content-between mb-3">
        <form action="{{ route('rekam-medis.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Cari pasien...">
        </form>
        <a href="{{ route('rekam-medis.create') }}" class="btn btn-success">+ Tambah Pasien Baru</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No. Rekam Medis</th>
                <th>Nama Pasien</th>
                <th>Umur</th>
                <th>Tanggal Kunjungan</th>
                <th>Diagnosis</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekamMedis as $rm)
                <tr>
                    <td>{{ $rm->no_rekam_medis }}</td>
                    <td>{{ $rm->nama_pasien }}</td>
                    <td>{{ $rm->umur }}</td>
                    <td>{{ $rm->tanggal_kunjungan }}</td>
                    <td>{{ $rm->diagnosis }}</td>
                    <td>
                        <a href="{{ route('rekam-medis.edit',$rm->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('rekam-medis.destroy',$rm->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data rekam medis</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
