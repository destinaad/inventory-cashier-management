<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model {
    protected $table = 'detail_transaksi';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'TRANSAKSI_ID', 
        'BARANG_ID', 
        'JUMLAH'
    ];


    public function transaksi() {
        return $this->belongsTo(Transaksi::class, 'TRANSAKSI_ID', 'TRANSAKSI_ID');
    }

    public function barang() {
        return $this->belongsTo(Barang::class, 'BARANG_ID', 'ID');
    }
}