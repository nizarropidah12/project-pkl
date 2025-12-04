@extends('admin.layout')

@section('title', 'Surat Observasi')

@section('content')

<div class="container mt-4">

    <!-- Header + Tombol Back -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Daftar Surat Observasi</h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-fip btn-sm">Kembali</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Lembaga</th>
                    <th>Tujuan Observasi</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratObservasi as $index => $surat)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $surat->nama }}</td>
                        <td>{{ $surat->nim }}</td>
                        <td>{{ $surat->prodi }}</td>
                        <td>{{ $surat->lembaga }}</td>
                        <td>{{ $surat->tujuan_observasi }}</td>
                        <td>{{ date('d-m-Y H:i', strtotime($surat->tanggal_pengajuan)) }}</td>

                        <!-- Kolom Status + PDF Button sejajar -->
                        <td>
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <form action="{{ route('admin.surat_observasi.update_status', $surat->id) }}" method="POST" class="mb-0">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="Menunggu" {{ $surat->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="Selesai" {{ $surat->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="Ditolak" {{ $surat->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                </form>

                                @if($surat->status == 'Selesai')
                                    <a href="{{ route('admin.surat_observasi.pdf', $surat->id) }}" target="_blank" class="btn btn-fip btn-sm" style="min-width: 90px;">PDF</a>
                                @endif
                            </div>
                        </td>

                        <!-- Kolom Aksi Hapus -->
                        <td>
                            <form action="{{ route('admin.surat_observasi.destroy', $surat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus surat ini?')" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-hapus btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Belum ada data surat observasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<!-- CSS Tombol Konsisten -->
<style>
.btn-fip {
    background: linear-gradient(135deg, #48c784, #2e9d67);
    color: white;
    border: none;
    transition: 0.3s;
    border-radius: 5px;
}
.btn-fip:hover {
    background: linear-gradient(135deg, #2e9d67, #1d8f5c);
}

.btn-hapus {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    border: none;
    transition: 0.3s;
    border-radius: 5px;
}
.btn-hapus:hover {
    background: linear-gradient(135deg, #c0392b, #922b21);
}
</style>

@endsection
