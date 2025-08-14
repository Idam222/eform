<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pelayanan Pendaftaran SK</title>
    {{-- CSS dipindahkan ke sini agar tidak bergantung pada layout utama --}}
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px; }
        .header { background-color: #5A7E91; color: white; padding: 15px 25px; font-size: 18px; font-weight: bold; margin-bottom: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background-color: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        .form-content { padding: 30px; }
        .form-title { text-align: center; font-size: 24px; font-weight: bold; margin-bottom: 30px; color: #333; }
        .section-title { color:rgb(0, 0, 0); font-size: 16px; font-weight: bold; margin-bottom: 20px; margin-top: 30px; }
        .section-title:first-of-type { margin-top: 0; }
        .form-row { display: flex; margin-bottom: 15px; align-items: center; }
        .form-row label { width: 120px; font-weight: bold; color: #333; margin-right: 15px; }
        .form-row input[type="text"], .form-row input[type="date"], .form-row textarea { flex: 1; padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        .form-row textarea { height: 60px; resize: vertical; }
        .form-group { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 25px; }
        .button-container { display: flex; justify-content: center; gap: 15px; margin-top: 30px; }
        .btn { padding: 12px 25px; border: none; border-radius: 5px; font-size: 14px; font-weight: bold; cursor: pointer; text-transform: uppercase; transition: all 0.3s ease; }
        .btn-download { background-color: #5a9fd4; color: white; }
        .btn-cetak { background-color: #5cb85c; color: white; }
        .btn-reset { background-color: #f0ad4e; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            E-FORMS <br> <span style="font-size: 16px; font-weight: normal;">Formulir Pelayanan Pendaftaran SK</span>
        </div>
        <div class="form-content">
            <div class="form-title">SURAT KUASA</div>
            <form action="{{ route('form.sk.submit') }}" method="post" id="form-sk">
                @csrf
                <div class="section-title">Yang bertanda tangan di bawah ini, Saya :</div>
                <div class="form-group">
                    <div class="form-row">
                        <label>Nama</label> <input type="text" name="nama_pemberi" required>
                    </div>
                    <div class="form-row">
                        <label>Tempat, tanggal lahir/umur</label> <input type="text" name="ttl_pemberi" required>
                    </div>
                    <div class="form-row">
                        <label>Pekerjaan</label> <input type="text" name="pekerjaan_pemberi" required>
                    </div>
                    <div class="form-row">
                        <label>Nomor KTP</label> <input type="text" name="ktp_pemberi" required>
                    </div>
                    <div class="form-row">
                        <label>Alamat</label> <textarea name="alamat_pemberi" required></textarea>
                    </div>
                </div>
                <div class="section-title">Memberikan Kuasa/Mandat kepada :</div>
                <div class="form-group">
                    <div class="form-row">
                        <label>Nama</label> <input type="text" name="nama_penerima" required>
                    </div>
                    <div class="form-row">
                        <label>Tempat, tanggal lahir/umur</label> <input type="text" name="ttl_penerima" required>
                    </div>
                    <div class="form-row">
                        <label>Pekerjaan</label> <input type="text" name="pekerjaan_penerima" required>
                    </div>
                    <div class="form-row">
                        <label>Nomor KTP</label> <input type="text" name="ktp_penerima" required>
                    </div>
                    <div class="form-row">
                        <label>Alamat</label> <textarea name="alamat_penerima" required></textarea>
                    </div>
                </div>
                <div class="form-row">
                    <label>Tanggal Surat</label> <input type="date" name="tanggal" required>
                </div>
                <div class="button-container">
                    <a href="{{ asset('upload/SURAT KUASA1.pdf') }}" download class="btn btn-download" style="text-decoration:none;">
                        <img src="{{ asset('upload/download.svg') }}" alt="Download" style="height:18px; vertical-align:middle; margin-right:6px;">
                        DOWNLOAD FORMULIR KOSONG
                    </a>
                    <button type="submit" class="btn btn-cetak" name="cetak">
                        <img src="{{ asset('upload/print.svg') }}" alt="Print" style="height:18px; vertical-align:middle; margin-right:6px;">
                        CETAK FORMULIR
                    </button>
                    <button type="reset" class="btn btn-reset">
                        <img src="{{ asset('upload/reset.svg') }}" alt="Reset" style="height:18px; vertical-align:middle; margin-right:6px;">
                        RESET FORM
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>