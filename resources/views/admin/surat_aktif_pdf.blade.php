<!DOCTYPE html>
<html>
<head>
    <title>Surat Aktif Kuliah</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 20px; }
        .header img { width: 80px; height: auto; }
        h2 { margin: 5px 0; }
        .info { margin-bottom: 10px; }
        .keperluan { margin-top: 15px; margin-bottom: 20px; }
        .footer { margin-top: 50px; text-align: center; }
    </style>
</head>
<body>

    <!-- HEADER DENGAN LOGO -->
    <div class="header">
        <img src="{{ public_path('images/logo-ikip.png') }}" alt="Logo IKIP Siliwangi">
        <h2>SURAT AKTIF KULIAH</h2>
        <p>Fakultas Ilmu Pendidikan - IKIP Siliwangi</p>
    </div>

    <!-- INFO MAHASISWA -->
    <p><strong>Nama:</strong> {{ $surat->nama }}</p>
    <p><strong>NIM:</strong> {{ $surat->nim }}</p>
    <p><strong>Program Studi:</strong> {{ $surat->prodi }}</p>

    <!-- KEPERLUAN -->
    <div class="keperluan">
        <strong>Keperluan Surat:</strong>
        <p>{{ $surat->keperluan }}</p>
    </div>

    <p>Surat ini dibuat untuk menyatakan bahwa mahasiswa tersebut <strong>aktif kuliah</strong> di Fakultas Ilmu Pendidikan IKIP Siliwangi.</p>

    <!-- FOOTER -->
    <div class="footer">
        <p>Bandung, {{ date('d-m-Y') }}</p>
        <p>Dekan Fakultas Ilmu Pendidikan</p>
        <br><br>
        <p>_______________________</p>
    </div>

</body>
</html>
