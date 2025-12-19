<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanans';

    protected $fillable = [
        'pelanggan_id',
        'tanggal_pesan',
        'tanggal_acara',
        'total_harga',
        'status',
    ];

    protected $casts = [
        'tanggal_pesan' => 'date',
        'tanggal_acara' => 'date',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function details()
    {
        return $this->hasMany(DetailPemesanan::class);
    }

    /**
     * Hitung total harga dari detail
     */
    public function hitungTotalHarga()
    {
        return $this->details()->sum('subtotal');
    }
}
