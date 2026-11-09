<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Angsuran extends Model
{
    public const STATUS_BELUM_BAYAR = 'belum_bayar';
    public const STATUS_SEBAGIAN = 'sebagian';
    public const STATUS_LUNAS = 'lunas';

    protected $table = 'angsuran';

    protected $fillable = [
        'pinjaman_id',
        'angsuran_ke',

        // Kolom baru sesuai modul
        'jatuh_tempo',
        'pokok',
        'bunga',
        'total_tagihan',
        'total_dibayar',
        'paid_at',

        // Kolom lama dipertahankan
        'tanggal_jatuh_tempo',
        'tanggal_bayar',
        'nominal_tagihan',
        'nominal_dibayar',
        'denda',

        'status',
    ];

    protected function casts(): array
    {
        return [
            'jatuh_tempo' => 'date',
            'tanggal_jatuh_tempo' => 'date',
            'tanggal_bayar' => 'date',
            'paid_at' => 'datetime',

            'pokok' => 'decimal:2',
            'bunga' => 'decimal:2',
            'total_tagihan' => 'decimal:2',
            'total_dibayar' => 'decimal:2',

            'nominal_tagihan' => 'decimal:2',
            'nominal_dibayar' => 'decimal:2',
            'denda' => 'decimal:2',
        ];
    }

    public function pinjaman(): BelongsTo
    {
        return $this->belongsTo(Pinjaman::class, 'pinjaman_id');
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(
            PembayaranAngsuran::class,
            'angsuran_id'
        );
    }

    public function getSisaTagihanAttribute(): float
    {
        return max(
            0,
            (float) $this->total_tagihan - (float) $this->total_dibayar
        );
    }

    // Kompatibilitas dengan kode lama.
    public function getTotalTagihanAttribute($value): float
    {
        return (float) $value;
    }
}
