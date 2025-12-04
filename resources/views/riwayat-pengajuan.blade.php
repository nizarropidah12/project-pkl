@extends('layouts.app')

@section('title', 'Riwayat Pengajuan Surat - Mahasiswa')

@section('content')

@php
    $suratAktif = DB::table('surat_aktif')->orderBy('id','desc')->get();
    $suratObservasi = DB::table('surat_observasi')->orderBy('id','desc')->get();
    $suratRiset = DB::table('surat_riset')->orderBy('id','desc')->get();
@endphp

<!-- ================= HEADER ================= -->
<div class="header"
    style="
        background: linear-gradient(135deg, #48c784, #2e9d67);
        color:white; padding:50px 20px;
        text-align:center;
        border-bottom-left-radius:30px;
        border-bottom-right-radius:30px;
    ">
    <h1 style="font-weight:700;">Riwayat Pengajuan Surat</h1>
    <p style="opacity:0.9;">Daftar pengajuan surat yang sudah Anda ajukan</p>
</div>

<div class="container my-4">

    <!-- ===================== SURAT AKTIF ===================== -->
    <h3 class="mt-4 mb-3" 
        style="font-weight:700; color:#2e9d67; border-left:6px solid #2e9d67; padding-left:10px;">
        Surat Aktif Kuliah
    </h3>

    <table class="table table-bordered table-hover shadow-sm">
        <thead style="background:#2e9d67; color:white;">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Prodi</th>
                <th>Keperluan</th>
                <th>Tanggal Pengajuan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suratAktif as $index => $surat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $surat->nama }}</td>
                    <td>{{ $surat->nim }}</td>
                    <td>{{ $surat->prodi }}</td>
                    <td>{{ $surat->keperluan }}</td>
                    <td>{{ date('d-m-Y H:i', strtotime($surat->tanggal_pengajuan)) }}</td>
                    <td>
                        @if($surat->status == 'Menunggu')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($surat->status == 'Selesai')
                            <span class="badge bg-success">Selesai</span>
                        @elseif($surat->status == 'Ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada pengajuan Surat Aktif.</td></tr>
            @endforelse
        </tbody>
    </table>


    <!-- ===================== SURAT OBSERVASI ===================== -->
    <h3 class="mt-5 mb-3" 
        style="font-weight:700; color:#2e9d67; border-left:6px solid #2e9d67; padding-left:10px;">
        Surat Observasi
    </h3>

    <table class="table table-bordered table-hover shadow-sm">
        <thead style="background:#2e9d67; color:white;">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Prodi</th>
                <th>Lembaga</th>
                <th>Tujuan Observasi</th>
                <th>Tanggal Pengajuan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suratObservasi as $index => $obs)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $obs->nama }}</td>
                    <td>{{ $obs->nim }}</td>
                    <td>{{ $obs->prodi }}</td>
                    <td>{{ $obs->lembaga }}</td>
                    <td>{{ $obs->tujuan_observasi }}</td>
                    <td>{{ date('d-m-Y H:i', strtotime($obs->tanggal_pengajuan)) }}</td>
                    <td>
                        @if($obs->status == 'Menunggu')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($obs->status == 'Selesai')
                            <span class="badge bg-success">Selesai</span>
                        @elseif($obs->status == 'Ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted">Belum ada pengajuan surat observasi.</td></tr>
            @endforelse
        </tbody>
    </table>


    <!-- ===================== SURAT RISET ===================== -->
    <h3 class="mt-5 mb-3" 
        style="font-weight:700; color:#2e9d67; border-left:6px solid #2e9d67; padding-left:10px;">
        Surat Riset
    </h3>

    <table class="table table-bordered table-hover shadow-sm">
        <thead style="background:#2e9d67; color:white;">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Prodi</th>
                <th>Lembaga</th>
                <th>Judul Riset</th>
                <th>Tanggal Pengajuan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suratRiset as $index => $riset)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $riset->nama }}</td>
                    <td>{{ $riset->nim }}</td>
                    <td>{{ $riset->prodi }}</td>
                    <td>{{ $riset->lembaga }}</td>
                    <td>{{ $riset->judul_riset }}</td>
                    <td>{{ date('d-m-Y H:i', strtotime($riset->tanggal_pengajuan)) }}</td>
                    <td>
                        @if($riset->status == 'Menunggu')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($riset->status == 'Selesai')
                            <span class="badge bg-success">Selesai</span>
                        @elseif($riset->status == 'Ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted">Belum ada pengajuan surat riset.</td></tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
