<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Read & Create form)
Route::get('/', [TaskController::class, 'index'])->name('tasks.index');

// Proses Tambah Tugas (Create)
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');

// Proses Tandai Selesai/Belum (Update)
Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');

// Proses Hapus Tugas (Delete)
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');