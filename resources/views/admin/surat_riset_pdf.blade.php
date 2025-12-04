<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Riset - {{ $surat->nim }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.5;
            margin: 20px;
        }
        h2 {
            text-align: center;
            text-decoration: underline;
        }
        table {
            width: 100%;
            margin-top: 20px;
        }
        td {
            padding: 5px 0;
        }
        .label {
            width: 200px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>SURAT RISET</h2>

    <table>
        <tr>
            <td class="label">Nama</td>
            <td>: {{ $surat->nama }}</td>
        </tr>
        <tr>
            <td class="label">NIM</td>
            <td>: {{ $surat->nim }}</td>
        </tr>
        <tr>
            <td class="label">Prodi</td>
            <td>: {{ $surat->prodi }}</td>
        </tr>
        <tr>
            <td class="label">Lembaga</td>
            <td>: {{ $surat->lembaga }}</td>
        </tr>
        <tr>
            <td class="label">Judul Riset</td>
            <td>: {{ $surat->judul_riset }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Pengajuan</td>
            <td>: {{ date('d-m-Y H:i', strtotime($surat->tanggal_pengajuan)) }}</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td>: {{ $surat->status }}</td>
        </tr>
    </table>

    <p style="margin-top: 40px;">Demikian surat riset ini dibuat untuk dapat digunakan sebagaimana mestinya.</p>

</body>
</html>
