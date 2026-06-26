<?php
namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class KasirController extends Controller
{
    // POST /kasir/checkout
    public function checkout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'TRANSAKSI_ID' => 'required|integer|exists:transaksi,ID',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $transaksi = Transaksi::with('detailTransaksi')->find($request->TRANSAKSI_ID);
        if (!$transaksi) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        DB::beginTransaction();

        try {
            $total = 0;

            foreach ($transaksi->detailTransaksi as $detail) {
                $barang = Barang::find($detail->BARANG_ID);

                if ($barang->STOK < $detail->JUMLAH) {
                    DB::rollBack();
                    return response()->json(['message' => "Stok barang {$barang->nama} tidak mencukupi"], 400);
                }

                // Kurangi stok barang
                $barang->STOK -= $detail->JUMLAH;
                $barang->save();

                // Hitung subtotal
                $total += $detail->JUMLAH * $detail->HARGA_SATUAN;
            }

            // Update total transaksi
            $transaksi->total = $total;
            $transaksi->save();

            DB::commit();

            return response()->json(['message' => 'Checkout berhasil', 'total' => $total]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Checkout gagal', 'error' => $e->getMessage()], 500);
        }
    }

    // GET /kasir/cek_stok?barang_id=xx&jumlah=yy
    public function cekStok(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'BARANG_ID' => 'required|integer|exists:barang,ID',
            'JUMLAH' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $barang = Barang::find($request->BARANG_ID);

        if (!$barang) {
            return response()->json(['message' => 'Barang tidak ditemukan'], 404);
        }

        if ($barang->STOK >= $request->JUMLAH) {
            return response()->json(['message' => 'Stok cukup', 'stok' => $barang->STOK]);
        } else {
            return response()->json(['message' => 'Stok tidak cukup', 'stok' => $barang->STOK], 400);
        }
    }
}
