<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index()
    {
        // ambil semua barang dari tabel 'barang'
        return DB::table('barang')->get();
    }
}
