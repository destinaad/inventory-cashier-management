<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BarangController extends Controller
{
    # Kasir
    public function search(Request $request)
    {
        $keyword = $request->input('keyword');

        $results = DB::table('barang')
            ->where('nama', 'like', "%$keyword%")
            ->get();

        $barang = DB::table('barang')
            ->where('nama', 'like', "%$keyword%")
            ->get();

        return response()->json($results);
    }

    # Gudang
    public function index()
    {
        $barang = Barang::with('kategori')->get();
        return response()->json($barang);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'NAMA' => 'required|string|unique:barang,NAMA',
            'STOK' => 'required|integer',
            'HARGA' => 'required|numeric',
            'ID_KATEGORI' => 'required|integer|exists:kategori,ID'
        ]);

        $barang = new Barang();
        $barang->NAMA = $request->NAMA;
        $barang->STOK = $request->STOK;
        $barang->HARGA = $request->HARGA;
        $barang->ID_KATEGORI = $request->ID_KATEGORI;

        $maxUrutan = Barang::where('ID_KATEGORI', $barang->ID_KATEGORI)->max('URUTAN');
        $barang->URUTAN = $maxUrutan ? $maxUrutan + 1 : 1;
        $barang->ID = $barang->ID_KATEGORI * 100 + $barang->URUTAN;

        $barang->save();

        return response()->json(['message' => 'Barang berhasil ditambahkan', 'data' => $barang], 201);
    }

    public function show($id)
    {
        $barang = Barang::with('kategori')->find($id);
    
        if (!$barang) {
            return response()->json(['message' => 'Barang tidak ditemukan'], 404);
        }

        $barang->HARGA = number_format($barang->HARGA, 0, '.', '');
    
        return response()->json($barang);
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::find($id);
        if (!$barang) {
            return response()->json(['message' => 'Barang tidak ditemukan'], 404);
        }

        $this->validate($request, [
            'NAMA' => 'string|unique:barang,NAMA,' . $id . ',ID',
            'STOK' => 'integer',
            'HARGA' => 'numeric',
            'ID_KATEGORI' => 'integer|exists:kategori,ID'
        ]);

        if ($request->has('NAMA')) $barang->NAMA = $request->NAMA;
        if ($request->has('STOK')) $barang->STOK = $request->STOK;
        if ($request->has('HARGA')) {
            $harga  = $request->HARGA;
            $harga = str_replace([',', ' '], '', $harga);
            $barang->HARGA = (float) $harga;
        }

        if ($request->has('ID_KATEGORI') && $request->ID_KATEGORI != $barang->ID_KATEGORI) {
            // Update kategori dan urutan
            $barang->ID_KATEGORI = $request->ID_KATEGORI;
            $maxUrutan = Barang::where('ID_KATEGORI', $barang->ID_KATEGORI)->max('URUTAN');
            $barang->URUTAN = $maxUrutan ? $maxUrutan + 1 : 1;
            $barang->ID = $barang->ID_KATEGORI * 100 + $barang->URUTAN;
        }

        $barang->save();

        return response()->json(['message' => 'Barang berhasil diupdate', 'data' => $barang]);
    }

    public function destroy($id)
    {
        $barang = Barang::find($id);
        if (!$barang) {
            return response()->json(['message' => 'Barang tidak ditemukan'], 404);
        }

        $barang->delete();

        return response()->json(['message' => 'Barang berhasil dihapus']);
    }
}
