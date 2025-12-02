@extends('layouts.app')

@section('title', 'Pengajuan Surat Aktif - FIP Admin')

@section('content')
<div class="container mt-4" style="max-width:700px;">

    <div class="header text-center" style="background: linear-gradient(135deg, #5a8dee, #3b6fd6); color:white; padding:40px 20px; border-radius:20px;">
        <h2>Form Pengajuan Surat Aktif Kuliah</h2>
        <p>Isi data berikut untuk mengajukan surat</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('surat-aktif.store') }}" method="POST" class="mt-4">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="text" name="nim" id="nim" class="form-control" required>
        </div>
        <div class="mb-3">
    <label for="prodi" class="form-label">Program Studi</label>
    <select name="prodi" id="prodi" class="form-control" required>
        <option value="" disabled selected>-- Pilih Program Studi --</option>
        <option value="PGSD">PGSD</option>
        <option value="BK">BK</option>
        <option value="PGPAUD">PGPAUD</option>
        <option value="PENMAS">PENMAS</option>
    </select>
</div>

        <div class="mb-3">
            <label for="keperluan" class="form-label">Keperluan</label>
            <textarea name="keperluan" id="keperluan" rows="4" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">Ajukan Surat</button>
    </form>
</div>
@endsection
