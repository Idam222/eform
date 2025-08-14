<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: "Times New Roman", serif;
            margin: 0cm 2cm 2cm 2cm; /* atas kanan bawah kiri */
            font-size: 12pt;
            line-height: 1.2;
        }
        .kanan {
            position: absolute;
            right: 0.5cm;
            top: 2.5cm;
            text-align: left;
        }
        table {
            border-collapse: collapse;
            font-size: inherit;
        }
        td {
            vertical-align: top;
            padding-bottom: 4px;
        }
        .dotline {
            border-bottom: 1px dotted #000;
            width: 100%;
            height: 1.2em;
            display: inline-block;
        }
        .lampiran {
            margin-top: 10px;
            margin-bottom: 10px;
        }
        .checkbox {
            display: inline-block;
            width: 1em;
            height: 1em;
            border: 1px solid #000;
            margin-right: 6px;
            vertical-align: middle;
        }
        .ttd {
            width: 100%;
            text-align: right;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center; text-decoration: underline; margin-top: 0; margin-bottom: 0;">
        SURAT PERMOHONAN
    </h2>
    <div class="kanan">
        Kepada Yth. :<br>
        Sdr. Kepala Kantor Pertanahan<br>
        Kota {{ $kota ?? 'Kebumen' }}<br>
        di {{ $kota ?? 'Kebumen' }}
    </div>
    <p style="margin-top: 160px; margin-bottom: 0;">Dengan hormat,</p>
    <p style="margin-top: 0; margin-bottom: 0;">yang bertanda tangan di bawah ini</p>
    <table style="margin-left:50px; width: 90%; margin-top: 5px;">
        <tr>
            <td style="width: 120px;">Nama</td>
            <td style="width: 10px;">:</td>
            <td>{{ $nama ?? '' }}</td>
        </tr>
        <tr>
            <td>Umur</td>
            <td>:</td>
            <td>{{ $umur ?? '' }}</td>
        </tr>
        <tr>
            <td>Pekerjaan</td>
            <td>:</td>
            <td>{{ $pekerjaan ?? '' }}</td>
        </tr>
        <tr>
            <td>Nomor KTP</td>
            <td>:</td>
            <td>{{ $no_ktp ?? '' }}</td>
        </tr>
        <tr>
            <td>Nomor Telepon</td>
            <td>:</td>
            <td>{{ $telepon ?? '' }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $alamat ?? '' }}</td>
        </tr>
        <tr>
            <td>Alamat Email</td>
            <td>:</td>
            <td>{{ $email ?? '' }}</td>
        </tr>
    </table>
    <p style="margin-top: 4px;">Dalam ini bertindak untuk dan atas nama diri sendiri untuk ini mengajukan permohonan :</p>
    <b>Pengukuran</b>
    <p>Atas bidang tanah/ tanah negara :</p>
    <table style="margin-left:50px; width: 90%;">
        <tr>
            <td style="width: 120px;">Terletak di</td>
            <td style="width: 10px;">:</td>
            <td>{{ $lokasi ?? '' }}</td>
        </tr>
        <tr>
            <td>Kelurahan</td>
            <td>:</td>
            <td>{{ $kelurahan ?? '' }}</td>
        </tr>
        <tr>
            <td>Kecamatan</td>
            <td>:</td>
            <td>{{ $kecamatan ?? '' }}</td>
        </tr>
        <tr>
            <td>Kota {{ $kota ?? 'Kebumen' }}</td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Nomor Hak</td>
            <td>:</td>
            <td>{{ $nomor_hak ?? '' }}</td>
        </tr>
    </table>
    <div class="lampiran">
        Untuk melengkapi permohonan yang dimaksud, bersama ini kami lampirkan :
        <br>
        <div>< 1. Formulir permohonan</div>
        <div> 2. Surat Kuasa apabila dikuasakan</div>
        <div> 3. Fotokopi KTP</div>
        <div> 4. Fotokopi Kartu Keluarga</div>
        <div> 5. Sertipikat Asli</div>
        <div> 6. ..............</div>
    </div>
    <div style="width: 30%; text-align: center; margin-top: 0px; margin-left: auto; margin-right: 0;">
    {{ $kota ?? 'Kebumen' }}, {{ $tanggal ?? '23 Juli 2025' }}<br>
    Hormat kami,<br><br>
    <span style="font-size:10pt;">(Materai Rp. 10.000)</span><br><br><br>
    <span style="display:inline-block; border-bottom:1px dotted #000; min-width:180px;">&nbsp;</span>
</div>
</body>
</html>
