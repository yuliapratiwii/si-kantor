<?php

use App\Http\Controllers\Persuratan\AuditLogController;
use App\Http\Controllers\Persuratan\DashboardController;
use App\Http\Controllers\Persuratan\KodeArsipController;
use App\Http\Controllers\Persuratan\LpdController;
use App\Http\Controllers\Persuratan\PengaturanController;
use App\Http\Controllers\Persuratan\RegisterSuratController;
use App\Http\Controllers\Persuratan\SuratKeluarController;
use App\Http\Controllers\Persuratan\SuratMasukController;
use App\Http\Controllers\Persuratan\SuratTugasController;
use App\Http\Controllers\Persuratan\TautanController;
use App\Http\Controllers\PreviewDrafController;
use App\Http\Controllers\SpdDokumenController;
use App\Http\Controllers\SuratKeluarDokumenController;
use App\Http\Controllers\SuratTugasDokumenController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::prefix('persuratan')->name('persuratan.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Surat Masuk
    Route::get('/surat-masuk', [SuratMasukController::class, 'index'])->name('surat-masuk.index');
    Route::get('/surat-masuk/export', [SuratMasukController::class, 'export'])->name('surat-masuk.export');
    Route::get('/surat-masuk/catat', [SuratMasukController::class, 'create'])->name('surat-masuk.create');
    Route::post('/surat-masuk', [SuratMasukController::class, 'store'])->name('surat-masuk.store');
    Route::get('/surat-masuk/{suratMasuk}', [SuratMasukController::class, 'show'])->name('surat-masuk.show');
    Route::get('/surat-masuk/{suratMasuk}/edit', [SuratMasukController::class, 'edit'])->name('surat-masuk.edit');
    Route::put('/surat-masuk/{suratMasuk}', [SuratMasukController::class, 'update'])->name('surat-masuk.update');
    Route::delete('/surat-masuk/{suratMasuk}', [SuratMasukController::class, 'destroy'])->name('surat-masuk.destroy');
    Route::post('/surat-masuk/{suratMasuk}/disposisi', [SuratMasukController::class, 'disposisi'])->name('surat-masuk.disposisi');

    // Surat Keluar
    Route::get('/surat-keluar', [SuratKeluarController::class, 'index'])->name('surat-keluar.index');
    Route::get('/surat-keluar/export', [SuratKeluarController::class, 'export'])->name('surat-keluar.export');
    Route::get('/surat-keluar/ambil-nomor', [SuratKeluarController::class, 'create'])->name('surat-keluar.create');
    Route::post('/surat-keluar', [SuratKeluarController::class, 'store'])->name('surat-keluar.store');
    Route::post('/surat-keluar/pratinjau-nomor', [SuratKeluarController::class, 'pratinjauNomor'])->name('surat-keluar.pratinjau-nomor');
    Route::post('/surat-keluar/preview-draf', [SuratKeluarController::class, 'previewDraf'])->name('surat-keluar.preview-draf');
    Route::get('/surat-keluar/{suratKeluar}', [SuratKeluarController::class, 'show'])->name('surat-keluar.show');
    Route::get('/surat-keluar/{suratKeluar}/edit', [SuratKeluarController::class, 'edit'])->name('surat-keluar.edit');
    Route::put('/surat-keluar/{suratKeluar}', [SuratKeluarController::class, 'update'])->name('surat-keluar.update');
    Route::post('/surat-keluar/{suratKeluar}/upload-scan', [SuratKeluarController::class, 'uploadScan'])->name('surat-keluar.upload-scan');
    Route::post('/surat-keluar/{suratKeluar}/void', [SuratKeluarController::class, 'void'])->name('surat-keluar.void');
    Route::delete('/surat-keluar/{suratKeluar}', [SuratKeluarController::class, 'destroy'])->name('surat-keluar.destroy');

    // Surat Tugas & SPD
    Route::get('/surat-tugas', [SuratTugasController::class, 'index'])->name('surat-tugas.index');
    Route::get('/surat-tugas/export', [SuratTugasController::class, 'export'])->name('surat-tugas.export');
    Route::get('/surat-tugas/buat', [SuratTugasController::class, 'create'])->name('surat-tugas.create');
    Route::post('/surat-tugas', [SuratTugasController::class, 'store'])->name('surat-tugas.store');
    Route::get('/surat-tugas/template-mitra', [SuratTugasController::class, 'templateMitra'])->name('surat-tugas.template-mitra');
    Route::post('/surat-tugas/import-mitra', [SuratTugasController::class, 'importMitra'])->name('surat-tugas.import-mitra');
    Route::post('/surat-tugas/preview-st', [SuratTugasController::class, 'previewSuratTugas'])->name('surat-tugas.preview-st');
    Route::post('/surat-tugas/preview-spd', [SuratTugasController::class, 'previewSpd'])->name('surat-tugas.preview-spd');
    Route::match(['get', 'post'], '/surat-tugas/batch-download', [SuratTugasController::class, 'batchDownload'])->name('surat-tugas.batch-download');
    Route::get('/surat-tugas/{peserta}', [SuratTugasController::class, 'show'])->name('surat-tugas.show');
    Route::get('/surat-tugas/{peserta}/edit', [SuratTugasController::class, 'edit'])->name('surat-tugas.edit');
    Route::put('/surat-tugas/{peserta}', [SuratTugasController::class, 'update'])->name('surat-tugas.update');
    Route::delete('/surat-tugas/{peserta}', [SuratTugasController::class, 'destroy'])->name('surat-tugas.destroy');
    Route::post('/surat-tugas/{peserta}/lpd', [LpdController::class, 'save'])->name('surat-tugas.lpd.save');
    Route::post('/surat-tugas/{peserta}/lpd/preview', [LpdController::class, 'preview'])->name('surat-tugas.lpd.preview');
    Route::delete('/surat-tugas/{peserta}/lpd/foto/{index}', [LpdController::class, 'deleteFoto'])->name('surat-tugas.lpd.delete-foto');

    // Register Surat
    Route::get('/register-surat', [RegisterSuratController::class, 'index'])->name('register.index');
    Route::get('/register-surat/export', [RegisterSuratController::class, 'export'])->name('register.export');

    // Kode Arsip
    Route::get('/kode-arsip', [KodeArsipController::class, 'index'])->name('kode-arsip.index');
    Route::post('/kode-arsip', [KodeArsipController::class, 'store'])->name('kode-arsip.store');
    Route::put('/kode-arsip/{kodeArsip}', [KodeArsipController::class, 'update'])->name('kode-arsip.update');
    Route::delete('/kode-arsip/{kodeArsip}', [KodeArsipController::class, 'destroy'])->name('kode-arsip.destroy');
    Route::get('/kode-arsip/template', [KodeArsipController::class, 'template'])->name('kode-arsip.template');
    Route::post('/kode-arsip/import', [KodeArsipController::class, 'import'])->name('kode-arsip.import');

    // Pengaturan Penomoran & Log Aktivitas
    Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');

    // Portal Tautan & Dokumen Lainnya
    Route::get('/tautan', [TautanController::class, 'index'])->name('tautan.index');
    Route::post('/tautan', [TautanController::class, 'store'])->name('tautan.store');
    Route::put('/tautan/{tautan}', [TautanController::class, 'update'])->name('tautan.update');
    Route::delete('/tautan/{tautan}', [TautanController::class, 'destroy'])->name('tautan.destroy');
});

// Dokumen Cetak / PDF / DOCX & Preview (nama route dipertahankan agar kompatibel dengan view/controller dokumen)
Route::get('/surat-keluar/{suratKeluar}/cetak', [SuratKeluarDokumenController::class, 'cetak'])->name('surat-keluar.cetak');
Route::get('/surat-keluar/{suratKeluar}/pdf', [SuratKeluarDokumenController::class, 'pdf'])->name('surat-keluar.pdf');
Route::get('/surat-keluar/{suratKeluar}/docx', [SuratKeluarDokumenController::class, 'docx'])->name('surat-keluar.docx');

Route::get('/persuratan/spd/{peserta}/cetak', [SpdDokumenController::class, 'cetak'])->name('spd.cetak');
Route::get('/persuratan/spd/{peserta}/pdf', [SpdDokumenController::class, 'pdf'])->name('spd.pdf');
Route::get('/persuratan/spd/{peserta}/docx', [SpdDokumenController::class, 'docx'])->name('spd.docx');

Route::get('/surat-tugas/{suratTugas}/cetak', [SuratTugasDokumenController::class, 'cetak'])->name('surat-tugas.cetak');
Route::get('/surat-tugas/{suratTugas}/pdf', [SuratTugasDokumenController::class, 'pdf'])->name('surat-tugas.pdf');
Route::get('/surat-tugas/{suratTugas}/docx', [SuratTugasDokumenController::class, 'docx'])->name('surat-tugas.docx');

Route::get('/persuratan/lpd/{peserta}/cetak', [LpdController::class, 'cetak'])->name('lpd.cetak');
Route::get('/persuratan/lpd/{peserta}/pdf', [LpdController::class, 'pdf'])->name('lpd.pdf');

Route::get('/preview-draf/{key}', [PreviewDrafController::class, 'show'])->name('preview.draf');

Route::get('/uploads/{path}', function (string $path) {
    $clean = ltrim(str_replace('..', '', $path), '/');

    if (! Storage::disk('uploads')->exists($clean)) {
        abort(404);
    }

    return Storage::disk('uploads')->response($clean);
})->where('path', '.*')->name('uploads.show');
