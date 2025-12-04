@extends('layouts.app')

@section('title', 'Beranda - FIP')

@section('content')

<!-- HEADER -->
<div style="
    background: linear-gradient(135deg, #2EB872, #1D8F5C);
    color: white;
    padding: 75px 20px;
    text-align: center;
    border-bottom-left-radius: 30px;
    border-bottom-right-radius: 30px;
">
    <h1 style="
        font-weight: 800;
        font-size: 32px;
        margin-bottom: 8px;
        letter-spacing: 0.5px;
    ">
        Surat Menyurat Fakultas Ilmu Pendidikan
    </h1>

    <h2 style="
        font-weight: 700;
        font-size: 26px;
        margin-bottom: 15px;
        letter-spacing: 0.4px;
    ">
        Institut Keguruan dan Ilmu Pendidikan Siliwangi
    </h2>

    <p style="
        font-size: 18px;
        opacity: 0.95;
        margin: 0;
    ">
        Pelayanan pengajuan surat secara cepat, mudah, dan modern untuk mahasiswa.
    </p>
</div>

<!-- INFO SECTION -->
<div style="
    margin: 45px auto;
    max-width: 900px;
    background: #ffffff;
    padding: 35px 40px;
    border-radius: 20px;
    box-shadow: 0 6px 22px rgba(0,0,0,0.07);
    font-size: 17px;
    color: #333;
    line-height: 1.8;
">
    <p style="
        font-size: 19px;
        margin-bottom: 25px;
        font-weight: 700;
        color: #1D8F5C;
        letter-spacing: 0.5px;
        text-align: left;
    ">
        Selamat datang di Layanan Surat Menyurat Fakultas Ilmu Pendidikan IKIP Siliwangi
    </p>

    <p style="text-align: justify; margin-bottom: 18px;">
        Melalui sistem layanan ini, mahasiswa dapat melakukan pengajuan surat secara online,
        meliputi <strong>Surat Aktif Kuliah</strong>, <strong>Surat Observasi</strong>, dan
        <strong>Surat Riset</strong>. Seluruh proses dibuat sederhana agar pengajuan dapat
        dilakukan dengan cepat, praktis, dan mudah digunakan.
    </p>

    <p style="text-align: justify; margin-bottom: 20px;">
        Setelah pengajuan disetujui oleh admin dan status berubah menjadi 
        <strong>"Selesai"</strong>, mahasiswa dapat mengambil surat secara <strong>offline</strong> 
        di kantor Fakultas Ilmu Pendidikan.
    </p>

    <p style="
        margin-top: 30px;
        text-align: left;
        font-weight: 600;
        font-size: 17px;
        line-height: 1.7;
    ">
        Gunakan menu <strong>"Pengajuan Surat"</strong> untuk membuat pengajuan baru.<br>
        Untuk melihat status pengajuan, buka menu <strong>"Riwayat Pengajuan"</strong>.
    </p>
</div>


@endsection
