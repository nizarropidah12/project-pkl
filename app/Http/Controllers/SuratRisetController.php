<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratRisetController extends Controller
{
    public function create()
    {
        return view('surat-riset.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'lembaga' => 'required',
            'judul_riset' => 'required',
        ]);

        DB::table('surat_riset')->insert([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'lembaga' => $request->lembaga,
            'judul_riset' => $request->judul_riset,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('surat-riset.create')->with('success', 'Surat riset berhasil diajukan!');
    }
     public function riwayat()
{
    // Ambil semua data surat aktif dari database, urut dari yang terbaru
    $suratAktif = DB::table('surat_riset')->orderBy('tanggal_pengajuan', 'desc')->get();

    return view('riwayat-pengajuan', compact('suratRiset'));
}
}
