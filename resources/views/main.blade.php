<!DOCTYPE html>
<html>
<head>
  <title>@yield('title', 'Pelayanan Pertanahan')</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body { background: #f5f5f5; }
    .card { margin-top: 30px; }
    .btn-primary { margin-top: 20px; }
  </style>
  @yield('styles')
</head>
<body>
<div class="container">
  @yield('content')
</div>
@yield('scripts')
</body>
</html>