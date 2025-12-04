@extends('admin.layout')

@section('title', 'Dashboard Admin')

@section('content')

<!-- HEADER -->
<div class="header" 
    style="
        background: linear-gradient(135deg, #48c784, #2e9d67); 
        color: white; 
        padding: 50px 20px; 
        text-align:center; 
        border-bottom-left-radius:30px; 
        border-bottom-right-radius:30px;
    ">
    <h1 style="font-weight:700;">Dashboard Admin</h1>
    <p style="font-size:16px; opacity:0.9;">Daftar Pengajuan Surat Fakultas Ilmu Pendidikan IKIP Siliwangi</p>
</div>



<!-- KARTU SURAT -->
<div class="row g-4 mb-5 mt-4">

    <!-- Surat Aktif -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center" style="background:#e6f4ea;">
            <div class="card-body">
                <h5 class="card-title text-success">Surat Aktif Kuliah</h5>
                <p class="display-5 fw-bold text-success">{{ $jumlahAktif }}</p>
                 <a href="{{ route('admin.surat_aktif.index') }}" class="btn btn-success">Lihat Pengajuan</a>

            </div>
        </div>
    </div>

    <!-- Surat Observasi -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center" style="background:#e6f4ea;">
            <div class="card-body">
                <h5 class="card-title text-success">Surat Observasi</h5>
                <p class="display-5 fw-bold text-success">{{ $jumlahObservasi }}</p>
                <a href="{{ route('admin.surat_observasi.index') }}" class="btn btn-success">Lihat Pengajuan</a>
            </div>
        </div>
    </div>

    <!-- Surat Riset -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center" style="background:#e6f4ea;">
            <div class="card-body">
                <h5 class="card-title text-success">Surat Riset</h5>
                <p class="display-5 fw-bold text-success">{{ $jumlahRiset }}</p>
                 <a href="{{ route('admin.surat_riset.index') }}" class="btn btn-success">Lihat Pengajuan</a>
            </div>
        </div>
    </div>

</div>

@endsection
