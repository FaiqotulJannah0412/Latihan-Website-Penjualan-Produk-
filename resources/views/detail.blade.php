<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Mobil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(180deg, #0b0e19, #141a2b);
      color: #e0e0e0;
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
      background: #0d1020;
      box-shadow: 0 3px 10px rgba(0, 123, 255, 0.3);
    }
    .navbar-brand {
      font-weight: 600;
      color: #00aaff !important;
      text-shadow: 0 0 6px rgba(0, 150, 255, 0.7);
    }
    .btn-outline-light {
      border-color: #00aaff;
      color: #00aaff;
      transition: 0.3s;
    }
    .btn-outline-light:hover {
      background-color: #00aaff;
      color: #fff;
      transform: scale(1.05);
      box-shadow: 0 0 10px rgba(0, 170, 255, 0.6);
    }
    .card {
      background-color: #121627;
      border: 1px solid rgba(0, 170, 255, 0.3);
      border-radius: 12px;
      color: #e0e0e0;
      box-shadow: 0 0 15px rgba(0, 150, 255, 0.1);
    }
    h2 {
      color: #00aaff;
      font-weight: 700;
      text-shadow: 0 0 8px rgba(0, 150, 255, 0.6);
    }
    h4 {
      color: #33bbff;
      font-weight: 600;
    }
    p.text-muted {
      color: #9bbbd4 !important;
    }
    .btn-dark {
      background-color: #007bff !important;
      border: none;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-dark:hover {
      background-color: #339dff !important;
      transform: scale(1.05);
      box-shadow: 0 0 10px rgba(51, 157, 255, 0.5);
    }
    footer {
      background: #0d1020;
      color: #9bbbd4;
      padding: 15px 0;
      text-align: center;
      margin-top: 40px;
      font-size: 14px;
      border-top: 1px solid rgba(0, 170, 255, 0.3);
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ route('beranda') }}">AutoLux Cars</a>
    <div class="d-flex">
      <a href="{{ url('/produk') }}" class="btn btn-outline-light me-2">Kembali</a>
      <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-outline-light">Logout</button>
      </form>
    </div>
  </div>
</nav>

<!-- Konten Detail -->
<div class="container mt-5 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-lg p-4">

        <!-- FOTO PRODUK -->
        <img src="{{ asset($detail['foto']) }}" 
             class="img-fluid rounded mb-4" 
             alt="{{ $detail['nama'] }}" 
             style="width:100%; height:350px; object-fit:cover; border-radius:12px;"
             onerror="this.src='{{ asset('images/default.jpg') }}';">

        <h2 class="fw-bold">{{ $detail['nama'] }}</h2>
        <h4 class="mb-3">{{ $detail['harga'] }}</h4>
        <p class="text-muted fw-semibold">{{ $detail['tema'] }}</p>
        <p>{{ $detail['deskripsi'] ?? 'Deskripsi tidak tersedia.' }}</p>

        <a href="{{ url('/produk') }}" class="btn btn-dark mt-4">Kembali ke Daftar Mobil</a>

      </div>
    </div>
  </div>
</div>

<footer>
  &copy; 2025 AutoLux Cars - Showroom Glamour Gear Garage
</footer>

</body>
</html>
