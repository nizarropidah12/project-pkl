@extends('layouts.app')

@section('title', 'Riwayat Pengajuan Surat - FIP Admin')

@section('content')
<div class="header" style="background: linear-gradient(135deg, #5a8dee, #3b6fd6); color: white; padding: 50px 20px; text-align:center; border-bottom-left-radius:30px; border-bottom-right-radius:30px;">
    <h1>Riwayat Pengajuan Surat</h1>
    <p>Daftar semua pengajuan surat mahasiswa</p>
</div>

<div class="container my-4">
    <table class="table table-striped table-hover">
        <thead style="background:#3b6fd6; color:white;">
             <h3>Surat Aktif</h3>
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
                        @if($surat->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($surat->status == 'approved')
                            <span class="badge bg-success">Selesai</span>
                        @else
                            <span class="badge bg-danger">Pending</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada pengajuan surat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
