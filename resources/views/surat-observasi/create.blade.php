@extends('layouts.app')

@section('title', 'Pengajuan Surat Observasi')

@section('content')
<div class="container mt-4" style="max-width:700px;">

    <!-- HEADER -->
    <div class="text-center shadow-sm"
        style="
            background: linear-gradient(135deg, #2eb872, #1d8f5c);
            color:white;
            padding:45px 20px;
            border-radius:25px;
        ">
        <h2 style="font-weight:700; margin-bottom:5px;">Pengajuan Surat Observasi</h2>
        <p style="opacity:0.9;">Silakan isi formulir di bawah ini</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <!-- FORM -->
    <form action="{{ route('surat-observasi.store') }}" method="POST"
        class="mt-4 p-4 shadow-sm"
        style="background:#ffffff; border-radius:20px;">

        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">NIM</label>
            <input type="text" name="nim" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Program Studi</label>
            <select name="prodi" class="form-control" required>
                <option value="" disabled selected>-- Pilih Prodi --</option>
                <option value="PGSD">PGSD</option>
                <option value="BK">BK</option>
                <option value="PGPAUD">PGPAUD</option>
                <option value="PENMAS">PENMAS</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Lembaga / Instansi</label>
            <input type="text" name="lembaga" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Tujuan Observasi</label>
            <textarea name="tujuan_observasi" class="form-control" rows="4" required></textarea>
        </div>

        <button type="submit"
            class="btn w-100 mt-2"
            style="
                background:#2eb872;
                border:none;
                font-weight:600;
                padding:10px;
            ">
            Ajukan Surat
        </button>
    </form>
</div>
@endsection
