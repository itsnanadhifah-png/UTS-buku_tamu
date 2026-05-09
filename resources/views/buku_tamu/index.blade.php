@extends('layout.app')

@section('content')

<h2 class="mb-4">Data Buku Tamu</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('buku_tamu.create') }}" class="btn btn-primary mb-3">
    Tambah Data
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pengunjung</th>
            <th>Instansi</th>
            <th>Tanggal</th>
            <th>Keperluan</th>
            <th>No Kontak</th>
            <th>Aksi</th>
        </tr>
    </thead>

     <tbody>
        @foreach($buku_tamu as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_pengunjung }}</td>
            <td>{{ $item->instansi_asal }}</td>
            <td>{{ $item->tanggal_kunjungan }}</td>
            <td>{{ $item->keperluan_kunjungan }}</td>
            <td>{{ $item->nomor_kontak }}</td>
            <td>
                <a href="{{ route('buku_tamu.edit', $item->id) }}"
                    class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('buku_tamu.destroy', $item->id) }}"
                    method="POST"
                    style="display:inline;">

                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection