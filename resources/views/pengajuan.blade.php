@extends('layouts.app')

@section('title', 'Pengajuan Surat - FIP Admin')

@section('content')
    <!-- HEADER -->
    <div class="header" style="background: linear-gradient(135deg, #5a8dee, #3b6fd6); color: white; padding: 50px 20px; text-align:center; border-bottom-left-radius:30px; border-bottom-right-radius:30px;">
        <h1>Pengajuan Surat</h1>
        <p>Pilih jenis surat yang ingin diajukan</p>
    </div>

    <!-- INFO -->
    <div class="info" style="margin:30px auto; max-width:900px; text-align:center; font-size:17px; color:#444; line-height:1.6;">
        Silahkan pilih jenis surat yang akan diajukan. Klik salah satu kotak untuk melanjutkan ke formulir pengajuan.
    </div>

    <!-- MENU KOTAK SURAT -->
    <div class="container text-center mt-4">
        <div class="row g-4">

            <div class="col-md-4">
                <a href="#" class="text-decoration-none">
                    <div class="card-custom" style="background:white; padding:30px 20px; border-radius:18px; box-shadow:0 4px 14px rgba(0,0,0,0.07); transition:0.3s;">
                        <a href="{{ route('surat-aktif.create') }}">📘 Surat Aktif Kuliah</a>

                        <p class="text-muted mt-2">Surat keterangan aktif untuk kebutuhan kampus atau instansi</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="#" class="text-decoration-none">
                    <div class="card-custom" style="background:white; padding:30px 20px; border-radius:18px; box-shadow:0 4px 14px rgba(0,0,0,0.07); transition:0.3s;">
                        <h5>🔍 Surat Observasi</h5>
                        <p class="text-muted mt-2">Surat izin observasi untuk keperluan penelitian atau studi lapangan</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="#" class="text-decoration-none">
                    <div class="card-custom" style="background:white; padding:30px 20px; border-radius:18px; box-shadow:0 4px 14px rgba(0,0,0,0.07); transition:0.3s;">
                        <h5>🧪 Surat Riset</h5>
                        <p class="text-muted mt-2">Surat izin riset untuk keperluan penelitian lapangan</p>
                    </div>
                </a>
            </div>

        </div>
    </div>
@endsection
