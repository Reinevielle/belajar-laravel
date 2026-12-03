
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SapaController;

// ======================================
// MODUL 4: PROFIL DAN HOME
// ======================================

Route::get('/profil', function () {
    return view('pages.profil', [
        'nama'  => 'ISI_NAMA_KAMU',
        'nim'   => 'ISI_NIM_KAMU',
        'kelas' => 'ISI_KELAS_KAMU',
        'prodi' => 'Teknologi Rekayasa Multimedia',
        'status' => 'Aktif',
    ]);
});

Route::get('/profil2', function () {
    return view('pages.profil2', [
        'nama'  => 'ISI_NAMA_KAMU',
        'nim'   => 'ISI_NIM_KAMU',
        'kelas' => 'ISI_KELAS_KAMU',
        'prodi' => 'Teknologi Rekayasa Multimedia',
    ]);
});

Route::get('/home', function () {
    return view('pages.home', [
        'nim' => 'ISI_NIM_KAMU',
    ]);
});

// ======================================
// MODUL 7: CONTROLLER SEDERHANA
// ======================================

Route::get('/sapa', [SapaController::class, 'index']);

// ======================================
// MODUL 6: BLADE TEMPLATE
// ======================================

// Halaman Beranda
Route::get('/', function () {
    return view('pages.beranda');
});

// Halaman About
Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Esvananda Mayaka Rizma Pohan',
        'kelas' => 'D4SM-48-04',
        'nim'   => '707082400039',
    ]);
});

// Halaman Contact
Route::view('/contact', 'pages.contact');

// ======================================
// LATIHAN PEMANASAN: MATA KULIAH
// ======================================

Route::get('/latihan', function () {

    $matakuliah = [
        'Pemrograman Web',
        'Basis Data',
        'UI/UX'
    ];

    return view('pages.latihan', [
        'matakuliah' => $matakuliah
    ]);
});

// ======================================
// SOAL 2: PRODUCT PAGE
// ======================================

Route::get('/product', function () {

    $products = [
        [
            'nama' => 'Laptop',
            'deskripsi' => 'Laptop untuk kebutuhan belajar dan bekerja.',
            'harga' => 7500000,
            'gambar' => 'https://placehold.co/600x400?text=Laptop'
        ],
        [
            'nama' => 'Smartphone',
            'deskripsi' => 'Smartphone dengan fitur modern.',
            'harga' => 3500000,
            'gambar' => 'https://placehold.co/600x400?text=Smartphone'
        ],
        [
            'nama' => 'Headphone',
            'deskripsi' => 'Headphone nyaman untuk mendengarkan musik.',
            'harga' => 450000,
            'gambar' => 'https://placehold.co/600x400?text=Headphone'
        ],
        [
            'nama' => 'Smartwatch',
            'deskripsi' => 'Jam tangan pintar untuk aktivitas sehari-hari.',
            'harga' => 850000,
            'gambar' => 'https://placehold.co/600x400?text=Smartwatch'
        ],
    ];

    return view('pages.product', [
        'products' => $products
    ]);

});
