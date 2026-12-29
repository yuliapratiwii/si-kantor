<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ActivityTaskController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkloadController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('activities.index'));

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('kegiatan', ActivityController::class)
        ->parameters(['kegiatan' => 'activity'])
        ->names('activities');

    Route::get('/agenda-saya', [AgendaController::class, 'index'])->name('agenda.index');
    Route::get('/tugas-saya', [ActivityTaskController::class, 'myTasks'])->name('tasks.my');

    Route::post('/kegiatan/{activity}/tugas', [ActivityTaskController::class, 'store'])->name('activities.tasks.store');
    Route::put('/kegiatan/{activity}/tugas/{task}', [ActivityTaskController::class, 'update'])->name('activities.tasks.update');
    Route::delete('/kegiatan/{activity}/tugas/{task}', [ActivityTaskController::class, 'destroy'])->name('activities.tasks.destroy');

    Route::get('/beban-kerja', [WorkloadController::class, 'index'])->name('workload.index');
    Route::get('/beban-kerja/{user}', [WorkloadController::class, 'show'])->name('workload.show');

    Route::resource('pegawai', UserController::class)
        ->parameters(['pegawai' => 'user'])
        ->except(['show'])
        ->names('users');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    require __DIR__ . '/persuratan.php';
});
