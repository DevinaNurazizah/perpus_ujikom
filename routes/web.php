<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PeminjamanController;


/*
|--------------------------------------------------------------------------
| LANDING
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', function () {
    return view('register');
});

Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| DASHBOARD (PROTECTED)
|--------------------------------------------------------------------------
*/
// Route untuk admin
Route::get('/admin/dashboard', function () {
    $totalUser = \App\Models\User::count();
    $totalBuku = \App\Models\Book::count();
    $bukuDipinjam = \App\Models\Peminjaman::where('status', 'dipinjam')->count();
    $totalLaporan = \App\Models\Peminjaman::count(); // Biasanya laporan mencakup semua transaksi

    return view('admin.dashboard', compact('totalUser', 'totalBuku', 'bukuDipinjam', 'totalLaporan'));
})->middleware('auth');

// Route untuk petugas (officer)
Route::get('/petugas/dashboard', function () {
    return view('petugas.dashboard');
})->middleware('auth');

// Route untuk user biasa
Route::get('/user/dashboard', [\App\Http\Controllers\UserController::class, 'dashboard'])->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::resource('/data_admin', AdminController::class);
    Route::resource('data_buku', BooksController::class);
    Route::get('/data_user', [AdminController::class, 'users']);
    Route::get('/data_user/create', [AdminController::class, 'createUser']);
    Route::get('/data_user/{id}/edit', [AdminController::class, 'editUser']);
    Route::put('/data_user/{id}', [AdminController::class, 'updateUser']);
    Route::delete('/data_user/{id}', [AdminController::class, 'destroyUser']);
    
    // Routes untuk data_petugas
    Route::get('/data_petugas', [AdminController::class, 'petugas']);
    Route::get('/data_petugas/create', [AdminController::class, 'createPetugas']);
    Route::post('/data_petugas', [AdminController::class, 'storePetugas']);
    Route::get('/data_petugas/{id}/edit', [AdminController::class, 'editPetugas']);
    Route::put('/data_petugas/{id}', [AdminController::class, 'updatePetugas']);
    Route::delete('/data_petugas/{id}', [AdminController::class, 'destroyPetugas']);
    
    // Routes untuk data_kategori
    Route::resource('data_kategori', CategoryController::class)->parameters([
        'data_kategori' => 'kategori'
    ]);
    Route::put('/data_kategori/{kategori}', [CategoryController::class, 'update']);
    
    // Routes untuk data_peminjaman
    Route::resource('data_peminjaman', PeminjamanController::class)->parameters([
        'data_peminjaman' => 'peminjaman'
    ]);
    Route::post('/data_peminjaman/{id}/setuju', [PeminjamanController::class, 'setuju'])->name('data_peminjaman.setuju');
    Route::post('/data_peminjaman/{id}/tolak', [PeminjamanController::class, 'tolak'])->name('data_peminjaman.tolak');
    Route::get('/data_peminjaman/{id}/cetak', [PeminjamanController::class, 'cetakSingle'])->name('data_peminjaman.cetak_single');
    
    // Routes untuk data_pengembalian
    Route::get('/data_pengembalian', [PeminjamanController::class, 'pengembalian']);
    
    // Routes untuk data_ulasan
    Route::resource('data_ulasan', \App\Http\Controllers\UlasanController::class)->parameters([
        'data_ulasan' => 'ulasan'
    ]);
    
    // Routes untuk laporan
    Route::get('/laporan', [\App\Http\Controllers\LaporanController::class, 'index']);
    Route::get('/laporan/cetak', [\App\Http\Controllers\LaporanController::class, 'cetak'])->name('laporan.cetak');
    
    // Routes untuk user
    Route::get('/user/buku', [\App\Http\Controllers\UserController::class, 'buku']);
    Route::get('/user/buku/{id}', [\App\Http\Controllers\UserController::class, 'detail'])->name('user.buku.detail');
    Route::post('/user/pinjam', [\App\Http\Controllers\UserController::class, 'pinjam'])->name('user.pinjam');
    Route::get('/user/peminjaman', [\App\Http\Controllers\UserController::class, 'peminjaman']);
    Route::delete('/user/peminjaman/{id}', [\App\Http\Controllers\UserController::class, 'cancelPeminjaman'])->name('user.peminjaman.cancel');
    Route::get('/user/pengembalian', [\App\Http\Controllers\UserController::class, 'pengembalian']);
    Route::get('/user/cetak_bukti/{id}', [\App\Http\Controllers\UserController::class, 'cetakBukti'])->name('user.cetak_bukti');
    Route::post('/user/kembalikan/{id}', [\App\Http\Controllers\UserController::class, 'kembalikan'])->name('user.kembalikan');
    Route::post('/user/ulasan', [\App\Http\Controllers\UserController::class, 'ulasan']);
    Route::get('/user/ulasan', [\App\Http\Controllers\UserController::class, 'semuaUlasan']);
});

Route::get('/tambah_admin/create', [AdminController::class, 'create']);
Route::post('/tambah_admin/store', [AdminController::class, 'store']);
Route::get('/books-success', function () {
    return redirect()->route('data_buku.index');
})->name('books.success');
