<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class InventarisController extends Controller
{
    public function index()
    {
        $data = DB::table('user')
            ->join('barang', 'user.id_barang', '=', 'barang.id_barang')
            ->join('transaksi', 'user.kode_barang', '=', 'transaksi.kode_barang')
            ->select(
                'user.kode_barang',
                'user.id_barang',
                'barang.nama_barang',
                'user.nama',
                'barang.kategori',
                'transaksi.jumlah',
                'transaksi.tanggal_masuk',
                'transaksi.tanggal_keluar',
                'transaksi.status'
            )
            ->get();

        return response()->json($data);
    }
}
