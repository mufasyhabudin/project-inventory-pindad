<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Menampilkan semua data transaksi dengan menggabungkan 3 tabel.
     */
    public function index()
    {
        return DB::table('transaksi as t')
            ->join('user as u', 'u.kode_barang', '=', 't.kode_barang')
            ->join('barang as b', 'b.id_barang', '=', 'u.id_barang')
            ->select(
                't.kode_barang',
                'b.id_barang',
                'b.nama_barang',
                'u.nama as nama_pegawai',
                'b.kategori',
                't.jumlah',
                't.tanggal_masuk',
                't.tanggal_keluar',
                't.status'
            )
            ->get();
    }

    /**
     * Menyimpan data transaksi baru ke dalam 3 tabel (barang, transaksi, user).
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // 1. Masukkan data ke tabel 'barang' terlebih dahulu untuk mendapatkan id_barang
            $id_barang = DB::table('barang')->insertGetId([
                'nama_barang' => $request->nama_barang,
                'kategori'    => $request->kategori,
            ]);

            // 2. Masukkan data ke tabel 'transaksi' (INDUK/PARENT) terlebih dahulu
            DB::table('transaksi')->insert([
                'kode_barang'   => $request->kode_barang,
                'jumlah'        => $request->jumlah,
                'status'        => $request->status,
                'tanggal_masuk' => now(), // Menyimpan tanggal DAN waktu saat ini secara otomatis
                'tanggal_keluar'=> $request->tanggal_keluar ?: null, // Otomatis NULL jika kosong
            ]);

            // 3. Terakhir, masukkan data ke tabel 'user' (ANAK/CHILD)
            DB::table('user')->insert([
                'nama'        => $request->nama_pegawai,
                'kode_barang' => $request->kode_barang,
                'id_barang'   => $id_barang,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil ditambahkan'
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Memperbarui HANYA jumlah, status, dan tanggal keluar pada tabel transaksi.
     */
    public function update(Request $request, $kode_barang)
    {
        DB::beginTransaction();
        try {
            // 1. Validasi HANYA field yang boleh di-edit
            $validatedData = $request->validate([
                'jumlah'        => 'required|integer|min:0',
                'status'        => 'required|in:ada,dipinjam,rusak',
                'tanggal_keluar'=> 'nullable|date',
            ]);

            // 2. HANYA UPDATE TABEL TRANSAKSI
            DB::table('transaksi')
                ->where('kode_barang', $kode_barang)
                ->update($validatedData);

            DB::commit();
            
            // Mengembalikan data yang sudah diupdate beserta pesan sukses
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diperbarui',
                'data'    => $validatedData
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menghapus data transaksi dari tabel terkait.
     */
    public function destroy($kode_barang)
    {
        DB::beginTransaction();
        try {
            $user = DB::table('user')->where('kode_barang', $kode_barang)->first();
            if ($user) {
                // Hapus dari tabel anak dulu (user) baru ke induk (transaksi)
                DB::table('user')->where('kode_barang', $kode_barang)->delete();
                DB::table('transaksi')->where('kode_barang', $kode_barang)->delete();
                // Hapus barang master jika diperlukan
                DB::table('barang')->where('id_barang', $user->id_barang)->delete();
            } else {
                DB::table('transaksi')->where('kode_barang', $kode_barang)->delete();
            }

            DB::commit();
            return response()->json(['message' => 'Transaksi berhasil dihapus']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}