<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda | Sistem Penjualan Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top, #0a0f24, #01030b);
            color: #e0e0e0;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        .navbar {
            background: rgba(0, 10, 40, 0.9);
            box-shadow: 0 0 15px rgba(0, 200, 255, 0.3);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(0, 200, 255, 0.3);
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
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-outline-light:hover {
            background-color: #00eaff;
            color: #000;
            box-shadow: 0 0 15px #00eaff;
        }
        h1 {
            font-weight: 700;
            color: #00eaff;
            text-shadow: 0 0 20px rgba(0, 238, 255, 0.6);
            letter-spacing: 1px;
        }
        p.lead {
            color: #a8b2c1;
            font-size: 1.1rem;
        }
        img {
            filter: drop-shadow(0 0 15px rgba(0, 238, 255, 0.7));
            margin-top: 25px;
            transition: transform 0.4s ease, filter 0.4s ease;
        }
        img:hover {
            transform: scale(1.05);
            filter: drop-shadow(0 0 25px rgba(0, 238, 255, 1));
        }
        footer {
            background: rgba(0, 10, 40, 0.95);
            color: #7fc7ff;
            padding: 15px 0;
            text-align: center;
            margin-top: 80px;
            font-size: 14px;
            border-top: 1px solid rgba(0, 238, 255, 0.2);
            box-shadow: 0 -2px 10px rgba(0, 238, 255, 0.1);
        }
        /* Animasi futuristik ringan */
        @keyframes glowPulse {
            0% { text-shadow: 0 0 10px #00eaff, 0 0 20px #00eaff; }
            50% { text-shadow: 0 0 20px #00eaff, 0 0 40px #00eaff; }
            100% { text-shadow: 0 0 10px #00eaff, 0 0 20px #00eaff; }
        }
        h1 {
            animation: glowPulse 2.5s infinite alternate;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ route('beranda') }}">AutoLux Cars</a>
    <div class="d-flex">
      <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
    </div>
  </div>
</nav>

<div class="container text-center mt-5">
    <h1>Selamat Datang Showroom Glamour Gear Garage</h1>
    <p class="lead">Silakan login untuk melihat koleksi mobil mewah dan terbaik kami.</p>
    <img src="https://cdn-icons-png.flaticon.com/512/3202/3202926.png" width="200" alt="Car Icon">
</div>

<footer>
    &copy; 2025 AutoLux Cars - Showroom Glamour Gear Garage
</footer>

</body>
</html>
