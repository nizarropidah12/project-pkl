@extends('layouts.app')

@section('title', 'Beranda - FIP Admin')

@section('content')
    <!-- HEADER -->
    <div class="header" style="background: linear-gradient(135deg, #5a8dee, #3b6fd6); color: white; padding: 65px 20px; text-align:center; border-bottom-left-radius:30px; border-bottom-right-radius:30px;">
        <h1>Surat Menyurat Fakultas Ilmu Pendidikan</h1>
        <p>Pelayanan pengajuan surat cepat, mudah, dan modern untuk mahasiswa</p>
    </div>

    <!-- INFO -->
    <div class="info" style="margin:35px auto; max-width:900px; text-align:center; font-size:17px; color:#444; line-height:1.7;">
        Fakultas Ilmu Pendidikan IKIP Siliwangi menyediakan layanan pengajuan surat resmi secara online. 
        Melalui sistem ini, mahasiswa dapat mengajukan surat aktif kuliah, surat observasi, atau surat riset. 
        Setelah disetujui oleh admin, surat dapat diambil secara offline di Fakultas. 

        <br><br>
        Gunakan menu "Pengajuan Surat" di sidebar untuk memulai proses pengajuan. 
        Sedangkan menu "Riwayat Pengajuan" bisa digunakan untuk memantau status pengajuan surat yang sudah dibuat.
    </div>
@endsection
