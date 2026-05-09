@extends('layout.app')

@section('content')

<h2 class="mb-4">Tambah Data Buku Tamu</h2>

<form action="{{ route('buku_tamu.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>Nama Pengunjung</label>
        <input type="text"
            name="nama_pengunjung"
            class="form-control"
            value="{{ old('nama_pengunjung') }}">

        @error('nama_pengunjung')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Instansi Asal</label>
        <input type="text"
            name="instansi_asal"
            class="form-control"
            value="{{ old('instansi_asal') }}">

        @error('instansi_asal')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Tanggal Kunjungan</label>
        <input type="date"
            name="tanggal_kunjungan"
            class="form-control"
            value="{{ old('tanggal_kunjungan') }}">

        @error('tanggal_kunjungan')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Keperluan Kunjungan</label>
        <input type="text"
            name="keperluan_kunjungan"
            class="form-control"
            value="{{ old('keperluan_kunjungan') }}">

        @error('keperluan_kunjungan')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>No Kontak</label>
        <input type="number"
            name="nomor_kontak"
            class="form-control"
            value="{{ old('nomor_kontak') }}">

        @error('nomor_kontak')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">
        Simpan
    </button>

    <a href="{{ route('buku_tamu.index') }}" class="btn btn-secondary">
        Kembali
    </a>