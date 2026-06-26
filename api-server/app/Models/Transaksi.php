<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\DetailTransaksi;

class Transaksi extends Model {
    protected $table = 'transaksi';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'USER_ID', 'TANGGAL', 'TOTAL'
    ];

    public function detailTransaksi() {
        return $this->hasMany(DetailTransaksi::class, 'TRANSAKSI_ID', 'ID');
    }
}