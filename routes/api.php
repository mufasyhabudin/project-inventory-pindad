<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InventarisController;
use App\Http\Controllers\Api\TransaksiController;
use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\LaporanController; // 👈 tambahkan

// route inventaris (data gabungan)
Route::get('/inventaris', [InventarisController::class, 'index']);

// CRUD Transaksi
Route::get('/transaksi', [TransaksiController::class, 'index']);       // Read all
Route::post('/transaksi', [TransaksiController::class, 'store']);      // Create
Route::put('/transaksi/{id}', [TransaksiController::class, 'update']); // Update
Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy']); // Delete
Route::delete('/transaksi', [TransaksiController::class, 'destroyAll']);
Route::post('/transaksi/{kode_asset}/pinjam', [TransaksiController::class, 'pinjam']);
Route::post('/transaksi/{kode_asset}/kembalikan', [TransaksiController::class, 'kembalikan']);

// Endpoint ambil semua barang
Route::get('/barang', [BarangController::class, 'index']);

// 👇 Endpoint laporan
Route::get('/laporan', [LaporanController::class, 'index']);   // ambil data laporan
Route::get('/laporan/export', [LaporanController::class, 'export']); // export ke excel
