@extends('layouts.app')

@section('title', 'Pengajuan Surat - FIP')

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
    <h1 style="font-weight:700;">Pengajuan Surat</h1>
    <p style="font-size:16px; opacity:0.9;">Pilih jenis surat yang ingin Anda ajukan</p>
</div>

<!-- INFO -->
<div class="info" 
    style="
        margin:30px auto; 
        max-width:900px; 
        text-align:center; 
        font-size:16px; 
        color:#2f3e35; 
        line-height:1.6;
    ">
    Silakan pilih jenis surat di bawah ini. Klik salah satu kartu untuk melanjutkan ke halaman formulir pengajuan.
</div>

<!-- MENU SURAT -->
<div class="container text-center mt-4">
    <div class="row g-4">

        <!-- SURAT AKTIF -->
        <div class="col-md-4">
            <a href="{{ route('surat-aktif.create') }}" 
                style="text-decoration:none; color:inherit;">
                <div class="card-custom"
                    style="
                        background:white; 
                        padding:30px 20px; 
                        border-radius:18px; 
                        box-shadow:0 4px 14px rgba(0,0,0,0.07); 
                        transition:0.3s;
                        cursor:pointer;
                    "
                    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.10)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 14px rgba(0,0,0,0.07)'"
                >
                    <h5 style="font-weight:600; color:#2e9d67;">Surat Aktif Kuliah</h5>
                    <p class="text-muted mt-2" style="font-size:14px;">
                        Surat keterangan aktif untuk kebutuhan kampus atau instansi.
                    </p>
                </div>
            </a>
        </div>

        <!-- SURAT OBSERVASI -->
        <div class="col-md-4">
            <a href="{{ route('surat-observasi.create') }}" 
                style="text-decoration:none; color:inherit;">
                <div class="card-custom"
                    style="
                        background:white; 
                        padding:30px 20px; 
                        border-radius:18px; 
                        box-shadow:0 4px 14px rgba(0,0,0,0.07); 
                        transition:0.3s;
                        cursor:pointer;
                    "
                    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.10)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 14px rgba(0,0,0,0.07)'"
                >
                    <h5 style="font-weight:600; color:#2e9d67;">Surat Observasi</h5>
                    <p class="text-muted mt-2" style="font-size:14px;">
                        Surat izin observasi untuk kegiatan penelitian atau studi lapangan.
                    </p>
                </div>
            </a>
        </div>

        <!-- SURAT RISET -->
        <div class="col-md-4">
            <a href="{{ route('surat-riset.create') }}" 
                style="text-decoration:none; color:inherit;">
                <div class="card-custom"
                    style="
                        background:white; 
                        padding:30px 20px; 
                        border-radius:18px; 
                        box-shadow:0 4px 14px rgba(0,0,0,0.07); 
                        transition:0.3s;
                        cursor:pointer;
                    "
                    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.10)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 14px rgba(0,0,0,0.07)'"
                >
                    <h5 style="font-weight:600; color:#2e9d67;">Surat Riset</h5>
                    <p class="text-muted mt-2" style="font-size:14px;">
                        Surat izin riset untuk kebutuhan penelitian lapangan.
                    </p>
                </div>
            </a>
        </div>

    </div>
</div>

@endsection
