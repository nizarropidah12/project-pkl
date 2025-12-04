<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $jumlahAktif = DB::table('surat_aktif')->count();
        $jumlahObservasi = DB::table('surat_observasi')->count();
        $jumlahRiset = DB::table('surat_riset')->count();

        return view('admin.dashboard', compact('jumlahAktif','jumlahObservasi','jumlahRiset'));
    }
    public function index()
{
    $user = Auth::admin(); // ambil data user yang login 
    return view('admin.dashboard', compact('admin'));
}
}
