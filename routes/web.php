<?php
// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SiswaPortalController;
use App\Http\Controllers\PermintaanPeminjamanController;

// ─── Auth ──────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Admin Routes ───────────────────────────────
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Buku
    Route::resource('buku', BukuController::class);

    // Siswa
    Route::resource('siswa', SiswaController::class);

    // Peminjaman
    Route::resource('peminjaman', PeminjamanController::class)
        ->only(['index', 'create', 'store', 'show']);

    // Permintaan Peminjaman dari Siswa (Admin)
    Route::post('/permintaan/{permintaan}/setujui', [PermintaanPeminjamanController::class, 'setujui'])->name('admin.permintaan.setujui');
    Route::patch('/permintaan/{permintaan}/tolak',  [PermintaanPeminjamanController::class, 'tolak'])->name('admin.permintaan.tolak');

    // Pengembalian
    Route::get('/pengembalian',        [PengembalianController::class, 'index'])->name('pengembalian.index');
    Route::get('/pengembalian/create', [PengembalianController::class, 'create'])->name('pengembalian.create');
    Route::post('/pengembalian',       [PengembalianController::class, 'store'])->name('pengembalian.store');

    // Laporan
    Route::get('/laporan',             [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-pdf',  [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/export-excel',[LaporanController::class, 'exportExcel'])->name('laporan.excel');
});

// ─── Siswa Portal Routes ────────────────────────
Route::middleware(['auth', 'role:siswa'])->prefix('portal')->name('siswa.portal.')->group(function () {
    Route::get('/',         [SiswaPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/katalog',  [SiswaPortalController::class, 'katalog'])->name('katalog');
    Route::get('/riwayat',  [SiswaPortalController::class, 'riwayat'])->name('riwayat');

    // Permintaan Peminjaman
    Route::get('/ajukan',            [PermintaanPeminjamanController::class, 'ajukan'])->name('peminjaman.ajukan');
    Route::post('/ajukan',           [PermintaanPeminjamanController::class, 'kirim'])->name('peminjaman.kirim');
    Route::delete('/permintaan/{permintaan}/batal', [PermintaanPeminjamanController::class, 'batal'])->name('peminjaman.batal');
});