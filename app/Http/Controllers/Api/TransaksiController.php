<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Mengambil semua data inventaris dan mengirimkannya ke frontend.
     */
    public function index()
    {
        return DB::table('transaksi as t')
            ->join('user as u', 'u.kode_barang', '=', 't.kode_barang')
            ->join('barang as b', 'b.id_barang', '=', 'u.id_barang')
            ->select(
                't.kode_barang as kode_asset', // Mengirim ke frontend sebagai 'kode_asset'
                'b.id_barang',
                'b.nama_barang',
                'u.nama as nama_pegawai',
                'b.kategori',
                'b.Lokasi as lokasi',
                't.jumlah',
                't.tanggal_masuk',
                't.tanggal_keluar',
                't.status'
            )
            ->get();
    }

    /**
     * Menyimpan data inventaris baru ke dalam 3 tabel.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $id_barang = DB::table('barang')->insertGetId([
                'nama_barang' => $request->nama_barang,
                'kategori'    => $request->kategori,
                'Lokasi'      => $request->lokasi,
            ]);

            DB::table('transaksi')->insert([
                'kode_barang'   => $request->kode_asset, // Menerima 'kode_asset', menyimpan ke 'kode_barang'
                'jumlah'        => $request->jumlah,
                'status'        => $request->status,
                'tanggal_masuk' => now(),
                'tanggal_keluar'=> $request->tanggal_keluar ?: null,
            ]);

            DB::table('user')->insert([
                'nama'        => $request->nama_pegawai,
                'kode_barang' => $request->kode_asset, // Menerima 'kode_asset', menyimpan ke 'kode_barang'
                'id_barang'   => $id_barang,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Transaksi berhasil ditambahkan'], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menambahkan transaksi: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Memperbarui data inventaris yang ada.
     */
    public function update(Request $request, $kode_asset)
    {
        DB::beginTransaction();
        try {
            $validatedData = $request->validate([
                'jumlah'         => 'sometimes|required|integer|min:0',
                'status'         => 'sometimes|required|string|in:ada,dipinjam,rusak,baik,tersedia',
                'tanggal_keluar' => 'nullable|date',
                'lokasi'         => 'sometimes|required|string',
                'id_barang'      => 'sometimes|required|integer',
            ]);

            // 1. Siapkan data untuk update tabel 'transaksi'
            $transaksiUpdateData = [];
            if (isset($validatedData['jumlah'])) $transaksiUpdateData['jumlah'] = $validatedData['jumlah'];
            if (isset($validatedData['status'])) $transaksiUpdateData['status'] = $validatedData['status'];
            if (array_key_exists('tanggal_keluar', $validatedData)) $transaksiUpdateData['tanggal_keluar'] = $validatedData['tanggal_keluar'];
            
            if (!empty($transaksiUpdateData)) {
                DB::table('transaksi')->where('kode_barang', $kode_asset)->update($transaksiUpdateData);
            }

            // 2. Update data 'lokasi' di tabel 'barang' jika ada
            if (isset($validatedData['lokasi']) && isset($validatedData['id_barang'])) {
                DB::table('barang')->where('id_barang', $validatedData['id_barang'])->update([
                    'Lokasi' => $validatedData['lokasi']
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Transaksi berhasil diperbarui']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus data inventaris dari 3 tabel.
     */
    public function destroy($kode_asset)
    {
        DB::beginTransaction();
        try {
            $user = DB::table('user')->where('kode_barang', $kode_asset)->first();
            if ($user) {
                DB::table('user')->where('kode_barang', $kode_asset)->delete();
                DB::table('transaksi')->where('kode_barang', $kode_asset)->delete();
                DB::table('barang')->where('id_barang', $user->id_barang)->delete();
            } else {
                // Fallback jika data user tidak ditemukan
                DB::table('transaksi')->where('kode_barang', $kode_asset)->delete();
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Transaksi berhasil dihapus']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Memproses peminjaman barang.
     */
    public function pinjam(Request $request, $kode_asset)
    {
        $validated = $request->validate([
            'nama_pegawai'   => 'required|string',
            'jumlah_pinjam'  => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
        ]);
        
        $item = DB::table('transaksi')->where('kode_barang', $kode_asset)->first();

        if ($item && $item->jumlah >= $validated['jumlah_pinjam']) {
            DB::beginTransaction();
            try {
                DB::table('transaksi')->where('kode_barang', $kode_asset)->decrement('jumlah', $validated['jumlah_pinjam']);
                DB::table('transaksi')->where('kode_barang', $kode_asset)->update(['status' => 'dipinjam', 'tanggal_keluar' => $validated['tanggal_keluar']]);
                DB::table('user')->where('kode_barang', $kode_asset)->update(['nama' => $validated['nama_pegawai']]);
                DB::commit();
                return response()->json(['success' => true, 'message' => 'Barang berhasil dipinjam']);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan database: ' . $e->getMessage()], 500);
            }
        }
        return response()->json(['success' => false, 'message' => 'Stok barang tidak mencukupi atau barang tidak ditemukan'], 400);
    }

    /**
     * Memproses pengembalian barang.
     */
    public function kembalikan(Request $request, $kode_asset)
    {
        $validated = $request->validate(['jumlah_dikembalikan' => 'required|integer|min:1']);
        
        DB::table('transaksi')->where('kode_barang', $kode_asset)->increment('jumlah', $validated['jumlah_dikembalikan']);
        DB::table('transaksi')->where('kode_barang', $kode_asset)->update(['status' => 'tersedia', 'tanggal_keluar' => null]);

        return response()->json(['success' => true, 'message' => 'Barang berhasil dikembalikan']);
    }
}
