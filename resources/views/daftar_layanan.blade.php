@extends('layouts.main')

@section('title', 'Pilih Pelayanan Pertanahan')

@section('styles')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
  <style>
    .card-custom { margin: 40px auto; max-width: 900px; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); border: none; }
    .card-header-custom { background: #1976d2; color: #fff; font-size: 1.5rem; font-weight: bold; border-radius: 12px 12px 0 0; padding: 24px 32px; }
    .dataTables_wrapper .dataTables_filter input { border-radius: 6px; border: 1px solid #ccc; padding: 4px 10px; }
    table.dataTable tbody tr:hover { background-color: #e3f2fd; cursor: pointer; }
    th { background: #e3f2fd !important; color: #1976d2 !important; font-weight: bold; }
  </style>
@endsection

@section('content')
  <div class="card card-custom">
    <div class="card-header card-header-custom">
      Pilih Pelayanan Pertanahan
    </div>
    <div class="card-body">
      <table id="layanan" class="table table-striped table-hover">
        <thead>
          <tr>
            <th>Daftar Layanan</th>
          </tr>
        </thead>
        <tbody>
          <tr class="klik-form" data-url="{{ route('info.blokir') }}"><td>Blokir/Cabut Blokir/Sita/Cabut Sita</td></tr>
          <tr class="klik-form" data-url="{{ route('info.pengukuran') }}"><td>Pengukuran Bidang Tanah</td></tr>
          <tr class="klik-form" data-url="{{ route('info.sk') }}"><td>Pendaftaran SK</td></tr>
        </tbody>
      </table>
    </div>
  </div>
@endsection

@section('scripts')
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#layanan').DataTable({
        "language": {
          "search": "Cari:", "lengthMenu": "Tampilkan _MENU_ entri",
          "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
          "paginate": { "previous": "Sebelumnya", "next": "Berikutnya" }
        }
      });
      $('#layanan').on('click', '.klik-form', function() {
        window.location.href = $(this).data('url');
      });
    });
  </script>
@endsection