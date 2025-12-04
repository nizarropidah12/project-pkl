<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratObservasiController extends Controller
{
    public function create()
    {
        return view('surat-observasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'lembaga' => 'required',
            'tujuan_observasi' => 'required',
        ]);

        DB::table('surat_observasi')->insert([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'lembaga' => $request->lembaga,
            'tujuan_observasi' => $request->tujuan_observasi,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('surat-observasi.create')->with('success', 'Surat observasi berhasil diajukan!');
    }
     public function riwayat()
{
    // Ambil semua data surat aktif dari database, urut dari yang terbaru
    $suratAktif = DB::table('surat_observasi')->orderBy('tanggal_pengajuan', 'desc')->get();

    return view('riwayat-pengajuan', compact('suratObservasi'));
}
}
