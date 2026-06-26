<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'ID';
    public $incrementing = false; // ID di dapat dari trigger di database
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = ['NAMA', 'STOK', 'HARGA', 'ID_KATEGORI'];

    // Relasi one-to-one: 1 barang punya 1 kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'ID_KATEGORI', 'ID');
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['KATEGORI'] = $this->kategori ? $this->kategori->KATEGORI : null;
        return $array;
    }
}