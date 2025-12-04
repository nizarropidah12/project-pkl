<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminSuratAktifController extends Controller
{
    // Halaman daftar surat aktif
    public function index()
    {
        $suratAktif = DB::table('surat_aktif')
            ->orderBy('tanggal_pengajuan', 'desc')
            ->get();

        return view('admin.surat_aktif', compact('suratAktif'));
    }

    // Update status surat
    public function updateStatus(Request $request, $id)
    {
        $status = $request->input('status');

        DB::table('surat_aktif')->where('id', $id)->update([
            'status' => $status
        ]);

        // Tidak otomatis generate PDF lagi
        return redirect()->back()->with('success', 'Status berhasil diupdate.');
    }

    // Generate PDF manual via tombol
    public function generatePdf($id)
    {
        $surat = DB::table('surat_aktif')->where('id', $id)->first();
        $pdf = Pdf::loadView('admin.surat_aktif_pdf', compact('surat'));
        return $pdf->stream("Surat_Aktif_{$surat->nim}.pdf");
    }
    public function destroy($id)
{
    DB::table('surat_aktif')->where('id', $id)->delete();
    return redirect()->back()->with('success', 'Surat berhasil dihapus.');
}

}
