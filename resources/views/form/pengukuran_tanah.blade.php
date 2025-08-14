<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Form Permohonan Pengukuran Tanah</title>
  <style>
    body { font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px; }
    .container { max-width: 900px; margin: auto; background-color: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2, h4 { text-align: center; margin-bottom: 25px; color: #333; }

    .form-row { display: flex; flex-direction: column; margin-bottom: 15px; }
    .form-row-inline { display: flex; gap: 15px; margin-bottom: 15px; }
    .form-row-inline > div { flex: 1; display: flex; flex-direction: column; }

    label { font-weight: bold; margin-bottom: 5px; }
    .required { color: red; }

    input[type="text"], input[type="date"], textarea {
      padding: 10px; border: 1px solid #ccc;
      border-radius: 5px; font-size: 14px;
    }
    textarea { resize: vertical; }

    .button-container { text-align: center; margin-top: 25px; }
    .btn {
      background-color: #5cb85c; color: white;
      padding: 12px 25px; border: none;
      border-radius: 5px; font-size: 14px;
      cursor: pointer; margin: 0 10px;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Form Permohonan Pengukuran Bidang Tanah</h2>
    <form action="{{ route('form.pengukuran.submit') }}" method="POST">
      @csrf

      <h4>Data Pemberi Kuasa:</h4>
      <div class="form-row">
        <label>Nama <span class="required">*</span></label>
        <input type="text" name="nama_pemberi" required>
      </div>
      <div class="form-row-inline">
        <div>
          <label>Tempat, Tanggal Lahir / Umur <span class="required">*</span></label>
          <input type="text" name="ttl_pemberi" required>
        </div>
        <div>
          <label>Pekerjaan <span class="required">*</span></label>
          <input type="text" name="pekerjaan_pemberi" required>
        </div>
      </div>
      <div class="form-row">
        <label>Nomor KTP <span class="required">*</span></label>
        <input type="text" name="ktp_pemberi" required>
      </div>
      <div class="form-row">
        <label>Alamat <span class="required">*</span></label>
        <textarea name="alamat_pemberi" required></textarea>
      </div>

      <h4>Data Penerima Kuasa:</h4>
      <div class="form-row">
        <label>Nama <span class="required">*</span></label>
        <input type="text" name="nama_penerima" required>
      </div>
      <div class="form-row-inline">
        <div>
          <label>Tempat, Tanggal Lahir / Umur <span class="required">*</span></label>
          <input type="text" name="ttl_penerima" required>
        </div>
        <div>
          <label>Pekerjaan <span class="required">*</span></label>
          <input type="text" name="pekerjaan_penerima" required>
        </div>
      </div>
      <div class="form-row">
        <label>Nomor KTP <span class="required">*</span></label>
        <input type="text" name="ktp_penerima" required>
      </div>
      <div class="form-row">
        <label>Alamat <span class="required">*</span></label>
        <textarea name="alamat_penerima" required></textarea>
      </div>

      <h4>Detail Surat Kuasa:</h4>
      <div class="form-row">
        <label>Nomor Surat Kuasa <span class="required">*</span></label>
        <input type="text" name="nomor_surat_kuasa" required>
      </div>
      <div class="form-row">
        <label>Tanggal Surat Kuasa <span class="required">*</span></label>
        <input type="date" name="tanggal_surat_kuasa" required>
      </div>

      <h4>Detail Tanah:</h4>
      <div class="form-row">
        <label>Letak <span class="required">*</span></label>
        <input type="text" name="letak_tanah" required>
      </div>
      <div class="form-row-inline">
        <div>
          <label>Desa / Kelurahan <span class="required">*</span></label>
          <input type="text" name="desa" required>
        </div>
        <div>
          <label>Kecamatan <span class="required">*</span></label>
          <input type="text" name="kecamatan" required>
        </div>
      </div>
      <div class="form-row-inline">
        <div>
          <label>Kabupaten / Kota <span class="required">*</span></label>
          <input type="text" name="kabupaten" required>
        </div>
        <div>
          <label>Nomor Hak <span class="required">*</span></label>
          <input type="text" name="nomor_hak" required>
        </div>
      </div>
      <div class="form-row">
        <label>Tanggal Permohonan <span class="required">*</span></label>
        <input type="date" name="tanggal_permohonan" required>
      </div>

      <div class="button-container">
        <a href="{{ asset('upload/PENGUKURAN BIDANG TANAH.pdf') }}" download class="btn" style="background-color:#337ab7;">
          <img src="{{ asset('upload/download.svg') }}" alt="Download" style="height:18px; vertical-align:middle; margin-right:6px;">
          Download Formulir Kosong
        </a>
        <button type="submit" class="btn">
          <img src="{{ asset('upload/print.svg') }}" alt="Print" style="height:18px; vertical-align:middle; margin-right:6px;">
          CETAK FORMULIR
        </button>
        <button type="reset" class="btn" style="background-color:#f0ad4e;">
          <img src="{{ asset('upload/reset.svg') }}" alt="Reset" style="height:18px; vertical-align:middle; margin-right:6px;">
          Reset
        </button>
      </div>
    </form>
  </div>
</body>
</html>
