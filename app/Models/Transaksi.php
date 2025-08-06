<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = ['barang_id', 'jumlah', 'total', 'tanggal'];
    public $timestamps = false; // ⛔ Nonaktifkan created_at & updated_at

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
