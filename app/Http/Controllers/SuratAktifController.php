<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratAktifController extends Controller
{
    public function create()
    {
        return view('surat-aktif.create');
    }

    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|max:20',
            'prodi' => 'required|string|max:50',
            'keperluan' => 'required|string|max:255',
        ]);

        // Simpan ke database
        DB::table('surat_aktif')->insert([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'keperluan' => $request->keperluan,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('riwayat-pengajuan')->with('success', 'Pengajuan surat berhasil dikirim!');
    }
    public function riwayat()
{
    // Ambil semua data surat aktif dari database, urut dari yang terbaru
    $suratAktif = DB::table('surat_aktif')->orderBy('tanggal_pengajuan', 'desc')->get();

    return view('riwayat-pengajuan', compact('suratAktif'));
}

}
