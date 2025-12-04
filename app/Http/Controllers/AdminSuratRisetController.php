<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminSuratRisetController extends Controller
{
    // Halaman daftar surat riset
    public function index()
    {
        $suratRiset = DB::table('surat_riset')
            ->orderBy('tanggal_pengajuan', 'desc')
            ->get();

        return view('admin.surat_riset', compact('suratRiset'));
    }

    // Update status surat riset
    public function updateStatus(Request $request, $id)
    {
        $status = $request->input('status');

        DB::table('surat_riset')->where('id', $id)->update([
            'status' => $status
        ]);

        return redirect()->back()->with('success', 'Status berhasil diupdate.');
    }

    // Hapus surat riset
    public function destroy($id)
    {
        DB::table('surat_riset')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Surat riset berhasil dihapus.');
    }

    // Menampilkan PDF surat riset
    public function pdf($id)
    {
        $surat = DB::table('surat_riset')->where('id', $id)->first();
        $pdf = Pdf::loadView('admin.surat_riset_pdf', compact('surat'));
        return $pdf->stream("Surat_Riset_{$surat->nim}.pdf");
    }
}
