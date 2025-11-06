<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ======================
// Halaman Utama (Beranda)
// ======================
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

// ======================
// Halaman Login
// ======================
Route::get('/login', function () {
    return view('login');
})->name('login');

// ======================
// Proses Login
// ======================
Route::post('/login', function (Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    // Login sederhana
    if ($username === 'admin' && $password === '12345') {
        return redirect()->route('produk');
    } else {
        return back()->with('error', 'Username atau Password salah!');
    }
})->name('login.process');

// ======================
// Halaman Produk Mobil
// ======================
Route::get('/produk', function () {
    $produk = [
        ['id' => 1, 'nama' => 'Alpardh', 'harga' => 'Rp 1.300.000.000', 'foto' => 'images/Alpardh.jpg', 'tema' => 'Mewah dan Nyaman untuk Keluarga'],
        ['id' => 2, 'nama' => 'Avanza', 'harga' => 'Rp 275.000.000', 'foto' => 'images/Avanza.jpg', 'tema' => 'Mobil Keluarga Praktis dan Irit'],
        ['id' => 3, 'nama' => 'BMW', 'harga' => 'Rp 1.200.000.000', 'foto' => 'images/BMW.jpg', 'tema' => 'Sedan Mewah dan Elegan'],
        ['id' => 4, 'nama' => 'Civic Turbo', 'harga' => 'Rp 650.000.000', 'foto' => 'images/Civic Turbo.jpg', 'tema' => 'Sporty dengan Performa Tinggi'],
        ['id' => 5, 'nama' => 'Fortuner', 'harga' => 'Rp 620.000.000', 'foto' => 'images/Fortuner.jpg', 'tema' => 'SUV Tangguh dan Gagah'],
        ['id' => 6, 'nama' => 'HR-V', 'harga' => 'Rp 400.000.000', 'foto' => 'images/Honda Jazz.jpg', 'tema' => 'Crossover Modern dan Stylish'],
        ['id' => 7, 'nama' => 'Inova Reborn', 'harga' => 'Rp 450.000.000', 'foto' => 'images/HRV.jpg', 'tema' => 'MPV Luas dan Nyaman'],
        ['id' => 8, 'nama' => 'Honda Jazz', 'harga' => 'Rp 280.000.000', 'foto' => 'images/Inova Reborn.jpg', 'tema' => 'Hatchback Sporty dan Kompak'],
        ['id' => 9, 'nama' => 'Lamborgini Aventador', 'harga' => 'Rp 14.000.000.000', 'foto' => 'images/Lamborgini.jpg', 'tema' => 'Supercar Mewah dan Kencang'],
        ['id' => 10, 'nama' => 'Xpander', 'harga' => 'Rp 300.000.000', 'foto' => 'images/Xpanderr.jpg', 'tema' => 'Mobil Keluarga Modern dan Fungsional'],
    ];
    return view('produk', compact('produk'));
})->name('produk');

// ======================
// Halaman Detail Produk
// ======================
Route::get('/produk/{id}', function ($id) {
    $produk = [
        1 => ['nama' => 'Alpardh', 'harga' => 'Rp 1.300.000.000', 'foto' => 'images/Alpardh.jpg', 'tema' => 'Mewah dan Nyaman untuk Keluarga', 'deskripsi' => 'Toyota Alphard adalah MPV premium dengan desain elegan dan interior super mewah.'],
        2 => ['nama' => 'Avanza', 'harga' => 'Rp 275.000.000', 'foto' => 'images/Avanza.jpg', 'tema' => 'Mobil Keluarga Praktis dan Irit', 'deskripsi' => 'Toyota Avanza dikenal sebagai mobil keluarga populer di Indonesia.'],
        3 => ['nama' => 'BMW', 'harga' => 'Rp 1.200.000.000', 'foto' => 'images/BMW.jpg', 'tema' => 'Sedan Mewah dan Elegan', 'deskripsi' => 'BMW Seri 3 menawarkan performa tinggi dan kenyamanan premium.'],
        4 => ['nama' => 'Civic Turbo', 'harga' => 'Rp 650.000.000', 'foto' => 'images/Civec Turbo.jpg', 'tema' => 'Sporty dengan Performa Tinggi', 'deskripsi' => 'Civic Turbo punya desain aerodinamis dan mesin turbo bertenaga.'],
        5 => ['nama' => 'Fortuner', 'harga' => 'Rp 620.000.000', 'foto' => 'images/Fortuner.jpg', 'tema' => 'SUV Tangguh dan Gagah', 'deskripsi' => 'Toyota Fortuner siap melibas berbagai medan dengan tampilan gagah.'],
        6 => ['nama' => 'HR-V', 'harga' => 'Rp 400.000.000', 'foto' => 'images/Honda Jazz.jpg', 'tema' => 'Crossover Modern dan Stylish', 'deskripsi' => 'Honda HR-V tampil stylish dan nyaman untuk perjalanan harian.'],
        7 => ['nama' => 'Inova Reborn', 'harga' => 'Rp 450.000.000', 'foto' => 'images/HRV.jpg', 'tema' => 'MPV Luas dan Nyaman', 'deskripsi' => 'Innova Reborn unggul dalam kenyamanan dan daya angkut keluarga.'],
        8 => ['nama' => 'Honda Jazz', 'harga' => 'Rp 280.000.000', 'foto' => 'images/Inova Reborn.jpg', 'tema' => 'Hatchback Sporty dan Kompak', 'deskripsi' => 'Honda Jazz cocok untuk anak muda dengan gaya hidup aktif.'],
        9 => ['nama' => 'Lamborgini', 'harga' => 'Rp 14.000.000.000', 'foto' => 'images/Lamborgini.jpg', 'tema' => 'Supercar Mewah dan Kencang', 'deskripsi' => 'Lamborghini Aventador punya tenaga dahsyat dan desain ikonik.'],
        10 => ['nama' => 'Xpanderr', 'harga' => 'Rp 300.000.000', 'foto' => 'images/Xpanderr.jpg', 'tema' => 'Mobil Keluarga Modern dan Fungsional', 'deskripsi' => 'Xpander dikenal irit bahan bakar dan cocok untuk keluarga.'],
    ];

    if (!array_key_exists($id, $produk)) {
        abort(404, 'Produk tidak ditemukan');
    }

    $detail = $produk[$id];
    return view('detail', compact('detail'));
})->name('produk.detail');


Route::get('/produk/{id}', function ($id) {
    $produk = [
        1 => [
            'nama' => 'Alpardh',
            'harga' => 'Rp 1.300.000.000',
            'foto' => 'images/Alpardh.jpg',
            'tema' => 'Mewah dan Nyaman untuk Keluarga',
            'deskripsi' => 'Toyota Alpardh cocok untuk keluarga modern dengan kabin luas dan fitur premium.'
        ],
        2 => [
            'nama' => 'Avanza',
            'harga' => 'Rp 275.000.000',
            'foto' => 'images/Avanza.jpg',
            'tema' => 'Mobil Keluarga Praktis dan Irit',
            'deskripsi' => 'Avanza hadir dengan desain elegan, efisien bahan bakar, dan kenyamanan tinggi.'
        ],
        3 => [
            'nama' => 'BMW',
            'harga' => 'Rp 1.200.000.000',
            'foto' => 'images/BMW.jpg',
            'tema' => 'Sedan Mewah dan Elegan',
            'deskripsi' => 'BMW menghadirkan performa tinggi dengan desain elegan khas Eropa.'
        ],
        4 => [
            'nama' => 'Civic Turbo',
            'harga' => 'Rp 560.000.000',
            'foto' => 'images/Civic Turbo.jpg',
            'tema' => 'Sporty dan Bertenaga',
            'deskripsi' => 'Honda Civic Turbo memiliki performa tinggi dengan mesin turbo dan desain aerodinamis.'
        ],
        5 => [
            'nama' => 'Fortuner',
            'harga' => 'Rp 550.000.000',
            'foto' => 'images/Fortuner.jpg',
            'tema' => 'SUV Tangguh dan Gagah',
            'deskripsi' => 'Fortuner siap melibas berbagai medan dengan tenaga besar dan kenyamanan maksimal.'
        ],
        6 => [
            'nama' => 'HRV',
            'harga' => 'Rp 400.000.000',
            'foto' => 'images/HRV.jpg',
            'tema' => 'Crossover Stylish dan Modern',
            'deskripsi' => 'HRV hadir dengan desain modern dan efisiensi bahan bakar yang tinggi.'
        ],
        7 => [
            'nama' => 'Inova Reborn',
            'harga' => 'Rp 425.000.000',
            'foto' => 'images/Inova Reborn.jpg',
            'tema' => 'MPV Andal untuk Keluarga',
            'deskripsi' => 'Inova Reborn menjadi pilihan utama keluarga Indonesia dengan ruang kabin luas dan nyaman.'
        ],
        8 => [
            'nama' => 'Honda Jazz',
            'harga' => 'Rp 300.000.000',
            'foto' => 'images/Honda Jazz.jpg',
            'tema' => 'Hatchback Lincah dan Irit',
            'deskripsi' => 'Honda Jazz dikenal karena performanya yang gesit dan efisiensi bahan bakarnya.'
        ],
        9 => [
            'nama' => 'Lamborgini Aventador',
            'harga' => 'Rp 12.000.000.000',
            'foto' => 'images/Lamborgini.jpg',
            'tema' => 'Supercar Mewah Berperforma Tinggi',
            'deskripsi' => 'Lamborgini Aventador menawarkan pengalaman berkendara ekstrem dengan desain super futuristik.'
        ],
        10 => [
            'nama' => 'Xpanderr',
            'harga' => 'Rp 320.000.000',
            'foto' => 'images/Xpanderr.jpg',
            'tema' => 'Mobil Keluarga Modern dan Nyaman',
            'deskripsi' => 'Xpanderr memberikan kenyamanan berkendara dengan desain elegan dan fitur lengkap untuk keluarga.'
        ],
    ];

    if (!array_key_exists($id, $produk)) {
        abort(404, 'Produk tidak ditemukan');
    }

    $detail = $produk[$id];
    return view('detail', compact('detail'));
})->name('produk.detail');
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');