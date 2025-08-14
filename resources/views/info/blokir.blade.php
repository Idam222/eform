@extends('layouts.main')

@section('title', 'Informasi Pelayanan Pencatatan Blokir/ Cabut Blokir/ Pencatatan Sita/ Cabut Sita')

@section('content')
<div class="card">
  <div class="card-header bg-info text-white">
    Informasi Pelayanan Pencatatan Blokir/ Cabut Blokir/ Pencatatan Sita/ Cabut Sita
  </div>
  <div class="card-body">
    <h3>Persyaratan Pendaftaran :</h3>
    <ol>
      <li>Formulir permohonan yang sudah diisi lengkap</li>
      <li>Surat Kuasa apabila dikuasakan</li>
      <li>Fotocopy KTP</li>
      <li>Fotocopy Kartu Keluarga</li>
      <li>Fotocopy Akta Pendirian dan Pengesahan Badan Hukum, bagi badan hukum</li>
      <li>Dokumen pendukung pemblokiran (permintaan Peradilan dan/atau permintaan aparat penegak hukum, perorangan atau badan hukum yang menunjukkan bukti kepemilikan berupa Sertipikat asli dan/atau bukti kepemilikan lainnya).</li>
    </ol>
    <p><b>Klik tombol di bawah untuk membuat Formulir</b></p>
    {{-- Asumsi form blokir akan menggunakan form surat kuasa yang sama --}}
    <a href="{{ route('form.blokir-cabut-sita') }}" class="btn btn-primary">BUAT E-FORMULIR</a>
  </div>
</div>
@endsection