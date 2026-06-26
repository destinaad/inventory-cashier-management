<?php
namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;


class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $tokenUserId = $request->user()?->id ?? null;
        $transaksi = Transaksi::orderBy('TANGGAL', 'desc')->get(); // ambil semua untuk debug

        return response()->json([
            'debug_user_id' => $tokenUserId,
            'jumlah_data' => $transaksi->count(),
            'data' => $transaksi
    ]);
}

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'USER_ID' => 'required|integer',
            'TOTAL' => 'required|numeric|min:0',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $transaksi = Transaksi::create([
            'USER_ID' => $request->input('USER_ID'),
            'TOTAL' => $request->input('TOTAL'),
        ]);

        return response()->json(['message' => 'Transaksi berhasil dibuat', 'transaksi' => $transaksi], 201);
    }

    public function show($id)
    {
        $transaksi = Transaksi::with('detailTransaksi.barang')->find($id);
        if (!$transaksi) return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        return response()->json($transaksi);
    }

    public function delete($id)
    {
        // Cari transaksi
        $transaksi = DB::table('transaksi')->where('id', $id)->first();

        if (!$transaksi) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        // Hapus detail transaksi terlebih dahulu
        DB::table('detail_transaksi')->where('transaksi_id', $id)->delete();

        // Hapus transaksi
        DB::table('transaksi')->where('id', $id)->delete();

        return response()->json(['message' => 'Transaksi berhasil dihapus']);
    }

}
