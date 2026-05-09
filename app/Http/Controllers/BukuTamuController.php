<?php

namespace App\Http\Controllers;

use App\Models\BukuTamu;
use Illuminate\Http\Request;

class BukuTamuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buku_tamu = BukuTamu::all();
        return view('buku_tamu.index', compact('buku_tamu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buku_tamu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pengunjung' => 'required',
            'instansi_asal' => 'required',
            'tanggal_kunjungan' => 'required',
            'keperluan_kunjungan' => 'required',
            'nomor_kontak' => 'required|numeric'
        ]);

        BukuTamu::create($request->all());

        return redirect('/buku_tamu')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(BukuTamu $bukuTamu)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BukuTamu $bukuTamu)
    {
        $buku_tamu = BukuTamu::findOrFail($bukuTamu->id);
        return view('buku_tamu.edit', compact('buku_tamu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BukuTamu $bukuTamu)
    {
        $request->validate([
            'nama_pengunjung' => 'required',
            'instansi_asal' => 'required',
            'tanggal_kunjungan' => 'required',
            'keperluan_kunjungan' => 'required',
            'nomor_kontak' => 'required|numeric'
        ]);

        $buku_tamu = BukuTamu::findOrFail($bukuTamu->id);
        $buku_tamu->update($request->all());

        return redirect('/buku_tamu')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BukuTamu $bukuTamu)
    {
        $buku_tamu = BukuTamu::findOrFail($bukuTamu->id);
        $buku_tamu->delete();

        return redirect('/buku_tamu')
            ->with('success', 'Data berhasil dihapus');
    }
}
