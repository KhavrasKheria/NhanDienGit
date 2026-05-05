<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NhanDienController;
use App\Http\Controllers\KhuonMatController;
use App\Http\Controllers\DanhSachController;

// ── Trang chủ nhận diện ──────────────────────────────────────────
Route::get('/', [NhanDienController::class, 'index'])->name('index');
Route::get('/2', [NhanDienController::class, 'index_2'])->name('index_2');
Route::get('/quet-2', [KhuonMatController::class, 'quet_2'])->name('quet_2');

// ── Đăng ký sinh viên (3 bước) ──────────────────────────────────
Route::get('/them',            [KhuonMatController::class, 'them'])->name('them');
Route::get('/quet',            [KhuonMatController::class, 'quet'])->name('quet');
Route::get('/khuonmat',        [KhuonMatController::class, 'khuonmat'])->name('khuonmat');
Route::post('/khuonmat/store', [KhuonMatController::class, 'store'])->name('khuonmat.store');

// ── Danh sách sinh viên ──────────────────────────────────────────
Route::get('/danhsach', [DanhSachController::class, 'index'])->name('danhsach');
Route::post('/sinhvien/{mssv}/toggle-lock', [DanhSachController::class, 'toggleLock'])
    ->name('sinhvien.toggle-lock');

// ── API nhận diện ────────────────────────────────────────────────
// Tất cả hướng (script.js dùng cái này)
Route::get('/api/khuonmat/all-directions', [NhanDienController::class, 'allDirections']);
// Vector trung bình (dự phòng)
Route::get('/api/khuonmat/descriptors',    [NhanDienController::class, 'descriptors']);
// Thông tin sinh viên
Route::get('/api/sinhvien/{mssv}',         [NhanDienController::class, 'sinhVienInfo']);
