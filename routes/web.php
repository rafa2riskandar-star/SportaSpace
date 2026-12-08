
<?php
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

// Halaman utama
Route::get('/', function () {
    return redirect('/category');
});

// Menampilkan data kategori
Route::get('/category', [CategoryController::class, 'index']);
Route::get('/category/cetak-pdf',
    [ExportController::class, 'cetakPDF']
)->name('cetak.pdf');
// Form tambah kategori
Route::get('/category/tambah', [CategoryController::class, 'create']);

// Proses menyimpan kategori
Route::post('/category/store', [CategoryController::class, 'store']);

// Form edit kategori
Route::get('/category/edit/{id}', [CategoryController::class, 'edit']);

// Proses update kategori
Route::put('/category/update/{id}', [CategoryController::class, 'update']);

// Halaman konfirmasi hapus
Route::get('/category/hapus/{id}', [CategoryController::class, 'delete']);

// Proses menghapus kategori
Route::delete('/category/destroy/{id}', [CategoryController::class, 'destroy']);

