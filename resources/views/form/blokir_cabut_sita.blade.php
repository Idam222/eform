<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Form Permohonan Blokir/Cabut Blokir - Kebumen</title>
  <style>
    body { 
      font-family: Arial, sans-serif; 
      background-color: #f5f5f5; 
      padding: 20px; 
      margin: 0;
    }
    .container { 
      max-width: 900px; 
      margin: auto; 
      background-color: #fff; 
      padding: 30px; 
      border-radius: 10px; 
      box-shadow: 0 0 10px rgba(0,0,0,0.1); 
    }
    h2, h4 { 
      text-align: center; 
      margin-bottom: 25px; 
      color: #333; 
    }
    h2 {
      font-size: 24px;
      font-weight: bold;
      border-bottom: 2px solid #337ab7;
      padding-bottom: 10px;
    }
    h4 {
      font-size: 16px;
      color: #337ab7;
      margin-top: 30px;
      margin-bottom: 20px;
      text-align: left;
      border-left: 4px solid #337ab7;
      padding-left: 15px;
    }
    .form-row { 
      display: flex; 
      flex-direction: column; 
      margin-bottom: 15px; 
    }
    .form-row-inline {
      display: flex;
      gap: 15px;
      margin-bottom: 15px;
    }
    .form-row-inline > div {
      flex: 1;
    }
    label { 
      font-weight: bold; 
      margin-bottom: 5px;
      color: #555;
    }
    input[type="text"], 
    input[type="email"], 
    input[type="tel"], 
    input[type="date"], 
    textarea { 
      padding: 10px; 
      border: 1px solid #ccc; 
      border-radius: 5px; 
      font-size: 14px;
      transition: border-color 0.3s;
    }
    input:focus, textarea:focus {
      outline: none;
      border-color: #337ab7;
      box-shadow: 0 0 5px rgba(51,122,183,0.3);
    }
    textarea { 
      resize: vertical; 
      min-height: 80px;
    }
    .checkbox-group {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-top: 10px;
    }
    .checkbox-item {
      display: flex;
      align-items: center;
      margin-right: 20px;
    }
    .checkbox-item input[type="checkbox"] {
      margin-right: 8px;
      transform: scale(1.2);
    }
    .checkbox-item label {
      font-weight: normal;
      margin-bottom: 0;
      cursor: pointer;
    }
    .button-container { 
      text-align: center; 
      margin-top: 35px; 
      padding-top: 25px;
      border-top: 2px solid #eee;
    }
    .btn { 
      background-color: #5cb85c; 
      color: white; 
      padding: 12px 25px; 
      border: none; 
      border-radius: 5px; 
      font-size: 14px; 
      cursor: pointer; 
      margin: 0 10px;
      text-decoration: none;
      display: inline-block;
      transition: background-color 0.3s;
    }
    .btn:hover {
      background-color: #4cae4c;
    }
    .btn-primary {
      background-color: #337ab7;
    }
    .btn-primary:hover {
      background-color: #286090;
    }
    .btn-warning {
      background-color: #f0ad4e;
    }
    .btn-warning:hover {
      background-color: #ec971f;
    }
    .btn img {
      height: 18px;
      vertical-align: middle;
      margin-right: 6px;
    }
    .required {
      color: #d9534f;
    }
    @media (max-width: 768px) {
      .container {
        padding: 20px;
        margin: 10px;
      }
      .form-row-inline {
        flex-direction: column;
        gap: 10px;
      }
      .btn {
        display: block;
        margin: 10px 0;
        width: 100%;
      }
      .checkbox-group {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Form Permohonan Blokir/Cabut Blokir/Pencatatan Sita/Cabut Sita</h2>
    <form id="permohonanForm" action="{{ route('form.blokir-cabut-sita.submit') }}" method="POST">
  @csrf

    <p style="text-align: center; color: #666; margin-bottom: 30px;">Kabupaten Kebumen</p>


  <!-- Data Pemohon -->
  <h4>Data Pemohon:</h4>
  <div class="form-row">
    <label>Nama <span class="required">*</span></label>
    <input type="text" name="nama" id="nama" required>
  </div>

  <div class="form-row-inline">
    <div class="form-row">
      <label>Umur <span class="required">*</span></label>
      <input type="text" name="umur" id="umur" placeholder="contoh: 35 tahun" required>
    </div>
    <div class="form-row">
      <label>Pekerjaan <span class="required">*</span></label>
      <input type="text" name="pekerjaan" id="pekerjaan" required>
    </div>
  </div>

  <div class="form-row">
    <label>Nomor KTP <span class="required">*</span></label>
    <input type="text" name="nomor_ktp" id="nomor_ktp" placeholder="16 digit nomor KTP" required>
  </div>

  <div class="form-row-inline">
    <div class="form-row">
      <label>Nomor Telepon <span class="required">*</span></label>
      <input type="tel" name="nomor_telepon" id="nomor_telepon" placeholder="contoh: 08123456789" required>
    </div>
    <div class="form-row">
      <label>Alamat Email</label>
      <input type="email" name="alamat_email" id="alamat_email" placeholder="contoh: nama@email.com">
    </div>
  </div>

  <div class="form-row">
    <label>Alamat Lengkap <span class="required">*</span></label>
    <textarea name="alamat" id="alamat" placeholder="Tuliskan alamat lengkap termasuk RT/RW, Kelurahan, Kecamatan" required></textarea>
  </div>

  <!-- Detail Tanah -->
  <h4>Data Bidang Tanah/Tanah Negara:</h4>
  <div class="form-row">
    <label>Terletak di <span class="required">*</span></label>
    <input type="text" name="terletak_di" id="terletak_di" placeholder="contoh: Jl. Sudirman No. 123" required>
  </div>

  <div class="form-row-inline">
    <div class="form-row">
      <label>Kelurahan <span class="required">*</span></label>
      <input type="text" name="kelurahan" id="kelurahan" required>
    </div>
    <div class="form-row">
      <label>Kecamatan <span class="required">*</span></label>
      <input type="text" name="kecamatan" id="kecamatan" required>
    </div>
  </div>

  <div class="form-row-inline">
    <div class="form-row">
      <label>Kabupaten/Kota</label>
      <input type="text" name="kabupaten" id="kabupaten" value="Kebumen" readonly style="background-color: #f9f9f9;">
    </div>
    <div class="form-row">
      <label>Nomor Hak <span class="required">*</span></label>
      <input type="text" name="nomor_hak" id="nomor_hak" placeholder="contoh: SHM No. 123/2024" required>
    </div>
  </div>

  <div class="form-row">
    <label>Tanggal Permohonan</label>
    <input type="date" name="tanggal_permohonan" id="tanggal_permohonan">
  </div>

  <!-- Buttons -->
  <div class="button-container">
    <button type="button" class="btn btn-primary" onclick="downloadTemplate()">
    <img src="{{ asset('upload/download.svg') }}" alt="Download" style="height:18px; vertical-align:middle; margin-right:6px;">
      Download Template Kosong
    </button>
    <button type="submit" class="btn">
    <img src="{{ asset('upload/print.svg') }}" alt="Print" style="height:18px; vertical-align:middle; margin-right:6px;">
      CETAK FORMULIR
    </button>
    <button type="reset" class="btn btn-warning">
    <img src="{{ asset('upload/reset.svg') }}" alt="Reset" style="height:18px; vertical-align:middle; margin-right:6px;">
       Reset
    </button>
  </div>
</form>
