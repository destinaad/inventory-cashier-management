<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'ID';
    public $incrementing = false; // ID bukan auto increment
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = ['ID', 'KATEGORI'];

    // Relasi one-to-many: 1 kategori punya banyak barang
    public function barangs()
    {
        return $this->hasMany(Barang::class, 'ID_KATEGORI', 'ID');
    }
}
