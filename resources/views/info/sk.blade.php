@extends('layouts.main')

@section('title', 'Informasi Pelayanan Pendaftaran SK')

@section('content')
<div class="card">
  <div class="card-header bg-info text-white">
    Informasi Pelayanan Pendaftaran SK
  </div>
  <div class="card-body">
    <h3>Persyaratan Pendaftaran :</h3>
    <ol>
      <li>Formulir permohonan yang sudah diisi lengkap</li>
      <li>Surat Kuasa apabila dikuasakan</li>
      <li>Fotocopy KTP identitas pemohon dan kuasa apabila dikuasakan, yang telah dicocokkan dengan aslinya oleh petugas loket</li>
      <li>Fotocopy Kartu Keluarga identitas pemohon dan kuasa apabila dikuasakan, yang telah dicocokkan dengan aslinya oleh petugas loket</li>
      <li>Bukti perolehan tanah/Alas Hak/Sertipikat/ Tanah Negara</li>
      <li>Asli Surat-surat bukti pelepasan hak dan pelunasan tanah rumah (Rumah Gol III) atau rumah yang dibeli dari pemerintah</li>
      <li>Foto copy SPPT PBB Tahun berjalan yang telah dicocokkan dengan aslinya oleh petugas loket, penyerahan bukti SSB (BPHTB) dan bukti bayar uang pemasukan (pada saat pendaftaran hak)</li>
      <li>SK yang diperoleh dari Kepala Badan Pertanahan Nasional</li>
      <li>Melampirkan bukti SSP/PPh sesuai dengan ketentuan</li>
      <li>Surat ijin untuk memperoleh Hak Milik dari Kepala Badan Pertanahan Nasional (bila badan hukum)</li>
    </ol>
    <p><b>Klik tombol di bawah untuk membuat Formulir</b></p>
    <a href="{{ route('form.sk') }}" class="btn btn-primary">BUAT E-FORMULIR</a>
  </div>
</div>
@endsection