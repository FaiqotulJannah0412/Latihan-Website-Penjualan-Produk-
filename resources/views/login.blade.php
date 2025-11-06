<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Penjualan Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top, #0a0f24, #01030b);
            color: #e0e0e0;
            font-family: 'Poppins', sans-serif;
        }
        .card {
            background: rgba(10, 20, 40, 0.9);
            border: 1px solid rgba(0, 238, 255, 0.4);
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0, 238, 255, 0.1);
            backdrop-filter: blur(10px);
        }
        .card-header {
            background: rgba(0, 10, 40, 0.95);
            color: #00eaff;
            font-weight: 700;
            text-align: center;
            border-bottom: 2px solid rgba(0, 238, 255, 0.4);
            text-shadow: 0 0 10px rgba(0, 238, 255, 0.7);
        }
        .form-control {
            background-color: rgba(5, 15, 35, 0.9);
            border: 1px solid rgba(0, 238, 255, 0.2);
            color: #e0e0e0;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #00eaff;
            box-shadow: 0 0 10px rgba(0, 238, 255, 0.5);
            background-color: rgba(0, 20, 50, 0.95);
        }
        .btn-dark {
            background: linear-gradient(90deg, #00eaff, #0077ff);
            border: none;
            color: #000;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(0, 238, 255, 0.4);
        }
        .btn-dark:hover {
            background: linear-gradient(90deg, #00bfff, #00eaff);
            box-shadow: 0 0 25px rgba(0, 238, 255, 0.8);
            transform: scale(1.03);
        }
        .card-footer {
            background: rgba(0, 10, 40, 0.95);
            color: #7fc7ff;
            border-top: 1px solid rgba(0, 238, 255, 0.2);
        }
        .alert-danger {
            background: linear-gradient(90deg, #ff0040, #ff0059);
            color: #fff;
            border: none;
            box-shadow: 0 0 15px rgba(255, 0, 100, 0.4);
        }
        /* Efek glow halus */
        @keyframes glowPulse {
            0% { text-shadow: 0 0 10px #00eaff; }
            50% { text-shadow: 0 0 20px #00eaff; }
            100% { text-shadow: 0 0 10px #00eaff; }
        }
        h4 {
            animation: glowPulse 2.5s infinite alternate;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-lg">
                <div class="card-header text-center">
                    <h4>Login</h4>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('login.process') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark">Login</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <small>Gunakan username: <b>admin</b> dan password: <b>12345</b></small>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
