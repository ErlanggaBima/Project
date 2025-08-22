@extends('layouts.app')

@section('content')
<div class="card p-4 shadow-sm">
    <h3>Tambah Rekam Medis</h3>
    <form action="{{ route('rekam-medis.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>No. Rekam Medis</label>
            <input type="text" name="no_rekam_medis" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nama Pasien</label>
            <input type="text" name="nama_pasien" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Umur</label>
            <input type="number" name="umur" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tanggal Kunjungan</label>
            <input type="date" name="tanggal_kunjungan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Diagnosis</label>
            <input type="text" name="diagnosis" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('rekam-medis.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
