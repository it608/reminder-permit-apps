<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerjanjianController;
use App\Http\Controllers\PerizinanController;
use App\Http\Controllers\PelaporanMatrixController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest Routes (Tidak Perlu Login)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // Auth
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/file/{path}', function ($path) {
        $fullPath = 'public/' . $path;
        
        if (!Storage::exists($fullPath)) {
            abort(404, 'File tidak ditemukan');
        }
        
        $file = Storage::get($fullPath);
        $mimeType = Storage::mimeType($fullPath);
        
        return response($file)
            ->header('Content-Type', $mimeType)
            ->header('Content-Disposition', 'inline');
    })->where('path', '.*')->name('file.show');
    
    // Perizinan
    Route::prefix('perizinan')->name('perizinan.')->group(function () {
        Route::get('/', [PerizinanController::class, 'index'])->name('index');
        Route::get('/create', [PerizinanController::class, 'create'])->name('create');
        Route::post('/', [PerizinanController::class, 'store'])->name('store');
        Route::get('/{id}', [PerizinanController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PerizinanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PerizinanController::class, 'update'])->name('update');
        Route::delete('/{id}', [PerizinanController::class, 'destroy'])->name('destroy');
        Route::delete('/lampiran/{id}', [PerizinanController::class, 'deleteLampiran'])->name('lampiran.delete');
        Route::get('/download-all/{id}', [PerizinanController::class, 'downloadAllLampiran'])->name('downloadAll');
    });
    
    // Perjanjian
    Route::prefix('perjanjian')->name('perjanjian.')->group(function () {
        Route::get('/', [PerjanjianController::class, 'index'])->name('index');
        Route::get('/create', [PerjanjianController::class, 'create'])->name('create');
        Route::post('/', [PerjanjianController::class, 'store'])->name('store');
        Route::get('/{id}', [PerjanjianController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PerjanjianController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PerjanjianController::class, 'update'])->name('update');
        Route::delete('/{id}', [PerjanjianController::class, 'destroy'])->name('destroy');
        Route::delete('/lampiran/{id}', [PerjanjianController::class, 'deleteLampiran'])->name('lampiran.delete');
        Route::get('/download-all/{id}', [PerjanjianController::class, 'downloadAllLampiran'])->name('downloadAll');
    });
    
    // Pelaporan Matrix
    Route::prefix('pelaporan')->name('pelaporan.')->group(function () {
        Route::get('/matrix', [PelaporanMatrixController::class, 'index'])->name('matrix');
        Route::get('/perusahaan', [PelaporanMatrixController::class, 'perusahaanIndex'])->name('perusahaan');
        Route::post('/perusahaan', [PelaporanMatrixController::class, 'perusahaanStore'])->name('perusahaan.store');
        Route::delete('/perusahaan/{id}', [PelaporanMatrixController::class, 'perusahaanDestroy'])->name('perusahaan.destroy');
        Route::post('/store', [PelaporanMatrixController::class, 'store'])->name('store');
        Route::get('/download/{id}', [PelaporanMatrixController::class, 'download'])->name('download');
        Route::get('/form/{id}', [PelaporanMatrixController::class, 'getForm'])->name('form');
        Route::get('/detail/{perusahaanId}/{jenisLaporanId}', [PelaporanMatrixController::class, 'getDetail'])->name('detail.by');
        Route::get('/detail/{id}', [PelaporanMatrixController::class, 'show'])->name('detail');
        Route::get('/input/{perusahaan}/{jenisLaporan}', [PelaporanMatrixController::class, 'input'])->name('input');
    });
    
});