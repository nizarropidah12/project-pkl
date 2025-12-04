<!DOCTYPE html>
<html>
<head>
    <title>Surat Observasi</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; }
        .logo { width: 80px; }
        .content { margin-top: 20px; }
        .content p { line-height: 1.5; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('img/logo.png') }}" alt="Logo" class="logo">
        <h2>Fakultas Ilmu Pendidikan</h2>
        <h3>Surat Observasi</h3>
    </div>

    <div class="content">
        <p><strong>Nama:</strong> {{ $surat->nama }}</p>
        <p><strong>NIM:</strong> {{ $surat->nim }}</p>
        <p><strong>Prodi:</strong> {{ $surat->prodi }}</p>
        <p><strong>Lembaga:</strong> {{ $surat->lembaga }}</p>
        <p><strong>Tujuan Observasi:</strong> {{ $surat->tujuan_observasi }}</p>
        <p><strong>Tanggal Pengajuan:</strong> {{ date('d-m-Y H:i', strtotime($surat->tanggal_pengajuan)) }}</p>
        <p><strong>Status:</strong> {{ $surat->status }}</p>
    </div>

    <div class="footer" style="margin-top:50px; text-align:right;">
        <p>Mengetahui,</p>
        <p>Admin Fakultas</p>
    </div>
</body>
</html>
