<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerpanjanganAset extends Model
{
    use HasFactory;

    protected $table = 'perpanjangan_asets';

    protected $fillable = [
        'product_id',
        'user_id',
        'kode_perpanjangan',
        'tanggal_pengajuan',
        'tanggal_perpanjangan',
        'keterangan',
        // 'status',
        'tanggal_disetujui',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
        'tanggal_perpanjangan' => 'datetime',
        'tanggal_disetujui' => 'datetime',
    ];

    // Relasi ke produk
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // Relasi ke user yang mengajukan
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
