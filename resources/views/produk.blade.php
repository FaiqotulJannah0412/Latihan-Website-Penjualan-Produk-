<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Mobil Keren</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: radial-gradient(circle at top, #0a0f24, #01030b);
      color: #e0e0e0;
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
      background: rgba(0, 10, 40, 0.9);
      box-shadow: 0 0 15px rgba(0, 238, 255, 0.3);
      border-bottom: 1px solid rgba(0, 238, 255, 0.2);
      backdrop-filter: blur(8px);
    }
    .navbar-brand {
      font-weight: 700;
      color: #00eaff !important;
      text-shadow: 0 0 10px #00eaff;
      letter-spacing: 1px;
    }
    .btn-outline-light {
      border-color: #00eaff;
      color: #00eaff;
      transition: all 0.3s ease;
    }
    .btn-outline-light:hover {
      background-color: #00eaff;
      color: #000;
      box-shadow: 0 0 15px #00eaff;
    }
    h2 {
      color: #00eaff;
      font-weight: 700;
      text-shadow: 0 0 20px rgba(0, 238, 255, 0.6);
      animation: glowPulse 2.5s infinite alternate;
    }
    .card {
      background: rgba(10, 20, 40, 0.85);
      border: 1px solid rgba(0, 238, 255, 0.3);
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0, 238, 255, 0.05);
      transition: all 0.3s ease;
      backdrop-filter: blur(6px);
    }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 0 25px rgba(0, 238, 255, 0.3);
    }
    .card-title {
      color: #00eaff;
      font-weight: 600;
      text-shadow: 0 0 10px rgba(0, 238, 255, 0.6);
    }
    .text-muted {
      color: #9cc9ff !important;
    }
    .btn-dark {
      background: linear-gradient(90deg, #00eaff, #0077ff);
      border: none;
      color: #000;
      font-weight: 600;
      text-transform: uppercase;
      transition: all 0.3s ease;
      box-shadow: 0 0 15px rgba(0, 238, 255, 0.3);
    }
    .btn-dark:hover {
      background: linear-gradient(90deg, #00bfff, #00eaff);
      box-shadow: 0 0 25px rgba(0, 238, 255, 0.8);
      transform: scale(1.05);
    }
    footer {
      background: rgba(0, 10, 40, 0.95);
      color: #7fc7ff;
      padding: 15px 0;
      text-align: center;
      margin-top: 40px;
      font-size: 14px;
      border-top: 1px solid rgba(0, 238, 255, 0.2);
      box-shadow: 0 -2px 10px rgba(0, 238, 255, 0.1);
    }
    img {
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
      object-fit: cover;
      height: 230px;
      filter: drop-shadow(0 0 15px rgba(0, 238, 255, 0.3));
      transition: all 0.4s ease;
    }
    .card:hover img {
      transform: scale(1.03);
      filter: drop-shadow(0 0 25px rgba(0, 238, 255, 0.6));
    }
    @keyframes glowPulse {
      0% { text-shadow: 0 0 10px #00eaff; }
      50% { text-shadow: 0 0 25px #00eaff; }
      100% { text-shadow: 0 0 10px #00eaff; }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ route('beranda') }}">AutoLux Cars</a>

    <div class="d-flex">
      <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-outline-light">Logout</button>
      </form>
    </div>
  </div>
</nav>

<!-- Konten -->
<div class="container mt-5">
  <h2 class="text-center mb-4">Daftar Mobil Keren Terbaru 2025</h2>
  <div class="row justify-content-center">

    @php
    $produk = [
        ['id' => 1, 'nama' => 'Alpardh', 'harga' => 'Rp 1.300.000.000', 'foto' => 'images/Alpardh.jpg', 'tema' => 'Mewah dan Nyaman untuk Keluarga'],
        ['id' => 2, 'nama' => 'Avanza', 'harga' => 'Rp 275.000.000', 'foto' => 'images/Avanza.jpg', 'tema' => 'Mobil Keluarga Praktis dan Irit'],
        ['id' => 3, 'nama' => 'BMW', 'harga' => 'Rp 1.200.000.000', 'foto' => 'images/BMW.jpg', 'tema' => 'Sedan Mewah dan Elegan'],
        ['id' => 4, 'nama' => 'Civic Turbo', 'harga' => 'Rp 650.000.000', 'foto' => 'images/Civic Turbo.jpg', 'tema' => 'Sporty dengan Performa Tinggi'],
        ['id' => 5, 'nama' => 'Fortuner', 'harga' => 'Rp 620.000.000', 'foto' => 'images/Fortuner.jpg', 'tema' => 'SUV Tangguh dan Gagah'],
        ['id' => 6, 'nama' => 'HRV', 'harga' => 'Rp 400.000.000', 'foto' => 'images/HRV.jpg', 'tema' => 'Crossover Modern dan Stylish'],
        ['id' => 7, 'nama' => 'Inova Reborn', 'harga' => 'Rp 450.000.000', 'foto' => 'images/Inova Reborn.jpg', 'tema' => 'MPV Luas dan Nyaman'],
        ['id' => 8, 'nama' => 'Honda Jazz', 'harga' => 'Rp 280.000.000', 'foto' => 'images/Honda Jazz.jpg', 'tema' => 'Hatchback Sporty dan Kompak'],
        ['id' => 9, 'nama' => 'Lamborgini', 'harga' => 'Rp 14.000.000.000', 'foto' => 'images/Lamborgini.jpg', 'tema' => 'Supercar Mewah dan Kencang'],
        ['id' => 10, 'nama' => 'Xpanderr', 'harga' => 'Rp 300.000.000', 'foto' => 'images/Xpanderr.jpg', 'tema' => 'Mobil Keluarga Modern dan Fungsional']
    ];
    @endphp

    @foreach($produk as $item)
    <div class="col-md-4">
      <div class="card mb-4 shadow-sm">
        <img src="{{ asset($item['foto']) }}" class="card-img-top" alt="{{ $item['nama'] }}">
        <div class="card-body text-center">
          <h5 class="card-title">{{ $item['nama'] }}</h5>
          <p class="text-muted">{{ $item['tema'] }}</p>
          <p class="fw-bold text-light">{{ $item['harga'] }}</p>
          <a href="{{ route('produk.detail', $item['id']) }}" class="btn btn-dark">💸Beli Sekarang</a>
        </div>
      </div>
    </div>
    @endforeach

  </div>
</div>

<footer>
  &copy; 2025 AutoLux Cars - Showroom Glamour Gear Garage
</footer>

</body>
</html>
