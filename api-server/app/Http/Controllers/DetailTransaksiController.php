<?php
namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class DetailTransaksiController extends Controller
{
    // POST /detail_transaksi
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'TRANSAKSI_ID' => 'required|integer|exists:transaksi,ID',
            'BARANG_ID' => 'required|integer|exists:barang,ID',
            'JUMLAH' => 'required|integer|min:1',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Ambil data barang
        $barang = Barang::find($request->BARANG_ID);
        if (!$barang) {
        return response()->json(['message' => 'Barang tidak ditemukan'], 404);
        }

        // Cek stok
        if ($barang->STOK < $request->JUMLAH) {
        return response()->json(['message' => 'Stok barang tidak mencukupi'], 400);
        }

    
        // Simpan detail transaksi
        $detail = DetailTransaksi::create([
            'TRANSAKSI_ID' => $request->TRANSAKSI_ID,
            'BARANG_ID' => $request->BARANG_ID,
            'JUMLAH' => $request->JUMLAH,
        ]);
        
        // Ambil ulang untuk mendapatkan nilai subtotal
        $detail = DetailTransaksi::find($detail->id);

        return response()->json(['message' => 'Barang berhasil ditambahkan ke transaksi', 'detail' => $detail], 201);
    }

    //cari detail barang berdasarkan id

    public function index(Request $request)
{
    $transaksi_id = $request->query('transaksi_id');

    if (!$transaksi_id) {
        return response()->json(['error' => 'transaksi_id wajib diisi'], 400);
    }

    $details = DB::table('detail_transaksi as dt')
        ->join('barang as b', 'dt.BARANG_ID', '=', 'b.id')
        ->select(
            'dt.id',
            'dt.TRANSAKSI_ID',
            'dt.BARANG_ID',
            'b.nama as NAMA',
            'dt.JUMLAH',
            'dt.HARGA_SATUAN'
        )
        ->where('dt.TRANSAKSI_ID', $transaksi_id)
        ->get();

    return response()->json($details);
}

    // PUT /detail_transaksi/{id}
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'JUMLAH' => 'required|integer|min:1',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        

        $detail = DetailTransaksi::find($id);
        if (!$detail) {
            return response()->json(['message' => 'Detail transaksi tidak ditemukan'], 404);
        }

        // Cek stok
        $barang = Barang::find($detail->BARANG_ID);

        if (!$barang) {
            return response()->json(['message' => 'Barang tidak ditemukan'], 404);
        }

        if ($barang->STOK < $request->JUMLAH) {
            return response()->json([
                'message' => 'Stok barang tidak mencukupi',
                'stok_tersedia' => $barang->STOK
            ], 400);
        }        

        $detail->JUMLAH = $request->JUMLAH;
        $detail->HARGA_SATUAN = $barang->HARGA; // update harga jika perlu
        $detail->save();

        // Hitung ulang total untuk transaksi terkait
        $totalBaru = DetailTransaksi::where('TRANSAKSI_ID', $detail->TRANSAKSI_ID)
            ->select(DB::raw('SUM(JUMLAH * HARGA_SATUAN) as total'))
            ->first()
            ->total;

        // Simpan ke tabel transaksi
        DB::table('transaksi')
            ->where('ID', $detail->TRANSAKSI_ID)
            ->update(['TOTAL' => $totalBaru]);


        return response()->json(['message' => 'Detail transaksi dan jumlah stok berhasil diupdate', 'detail' => $detail]);
    }

    public function destroy($id)
    {
        $detail = DetailTransaksi::find($id);
        if (!$detail) {
            return response()->json(['message' => 'Detail transaksi tidak ditemukan'], 404);
        }

        $detail->delete();

        return response()->json(['message' => 'Barang berhasil dihapus dari transaksi']);
    }

}
