<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminSuratObservasiController extends Controller
{
    // Halaman daftar surat observasi
    public function index()
    {
        $suratObservasi = DB::table('surat_observasi')
            ->orderBy('tanggal_pengajuan', 'desc')
            ->get();

        return view('admin.surat_observasi', compact('suratObservasi'));
    }

    // Update status surat observasi
    public function updateStatus(Request $request, $id)
    {
        $status = $request->input('status');

        DB::table('surat_observasi')->where('id', $id)->update([
            'status' => $status
        ]);

        return redirect()->back()->with('success', 'Status berhasil diupdate.');
    }

    // Hapus surat observasi
    public function destroy($id)
    {
        DB::table('surat_observasi')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Surat observasi berhasil dihapus.');
    }

    // Menampilkan PDF secara manual
    public function pdf($id)
    {
        $surat = DB::table('surat_observasi')->where('id', $id)->first();
        $pdf = Pdf::loadView('admin.surat_observasi_pdf', compact('surat'));
        return $pdf->stream("Surat_Observasi_{$surat->nim}.pdf");
    }
}
