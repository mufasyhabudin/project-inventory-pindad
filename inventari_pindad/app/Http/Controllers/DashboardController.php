<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $data = User::with(['barang','transaksi'])->get();
        return view('dashboard', compact('data'));
    }
}
