@extends('layout.app')

@section('content')

<h2 class="mb-4">Edit Data Buku Tamu</h2>

<form action="{{ route('buku_tamu.update', $buku_tamu->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Pengunjung</label>
        <input type="text"
            name="nama_pengunjung"
            class="form-control"
            value="{{ $buku_tamu->nama_pengunjung }}">
    </div>

    <div class="mb-3">
        <label>Instansi Asal</label>
        <input type="text"
            name="instansi_asal"
            class="form-control"
            value="{{ $buku_tamu->instansi_asal }}">
    </div>

    <div class="mb-3">
        <label>Tanggal Kunjungan</label>
        <input type="date"
            name="tanggal_kunjungan"
            class="form-control"
            value="{{ $buku_tamu->tanggal_kunjungan }}">
    </div>

    <div class="mb-3">
        <label>Keperluan Kunjungan</label>
        <textarea name="keperluan_kunjungan"
            class="form-control">{{ $buku_tamu->keperluan_kunjungan }}</textarea>
    </div>

    <div class="mb-3">
        <label>Nomor Kontak</label>
        <input type="text"
            name="nomor_kontak"
            class="form-control"
            value="{{ $buku_tamu->nomor_kontak }}">
    </div>

    <button type="submit" class="btn btn-primary">
        Update
    </button>

</form>

@endsection