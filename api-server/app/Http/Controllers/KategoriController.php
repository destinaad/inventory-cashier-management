<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KategoriController extends Controller
{
    // GET /kategori
    public function index()
    {
        return response()->json(Kategori::all());
    }

    // POST /kategori
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'KATEGORI' => 'required|string|unique:kategori,KATEGORI'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        $kategori = new Kategori();
        $kategori->KATEGORI = $request->input('KATEGORI');

        // Manual ID karena tidak auto-increment
        $maxId = Kategori::max('ID');
        $kategori->ID = $maxId ? $maxId + 1 : 1101;

        $kategori->save();

        return response()->json(['message' => 'Kategori berhasil ditambahkan', 'data' => $kategori], 201);
    }

    // PUT /kategori/{id}
    public function update(Request $request, $id)
    {
        $kategori = Kategori::find($id);
        if (!$kategori) {
            return response()->json(['message' => 'Kategori tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'KATEGORI' => 'required|string|unique:kategori,KATEGORI,' . $id . ',ID'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        $kategori->KATEGORI = $request->input('KATEGORI');
        $kategori->save();

        return response()->json(['message' => 'Kategori berhasil diupdate', 'data' => $kategori]);
    }

    // DELETE /kategori/{id}
    public function destroy($id)
    {
        $kategori = Kategori::find($id);
        if (!$kategori) {
            return response()->json(['message' => 'Kategori tidak ditemukan'], 404);
        }

        // Cek apakah kategori sedang dipakai oleh barang
        if ($kategori->barangs()->count() > 0) {
            return response()->json(['message' => 'Kategori masih memiliki barang, tidak bisa dihapus'], 400);
        }

        $kategori->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus']);
    }
}
