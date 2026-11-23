<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pinjaman extends Model
{
    protected $table = 'pinjaman';

    protected $fillable = [
        'kode_pinjaman',
        'anggota_id',
        'nominal_pinjaman',
        'jumlah_disetujui',
        'tujuan',
        'tenor_bulan',
        'bunga_persen',
        'tanggal_pengajuan',
        'tanggal_pencairan',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
        'catatan_persetujuan',
        'lunas_at',
    ];

    protected function casts(): array
    {
        return [
            'nominal_pinjaman' => 'decimal:2',
            'jumlah_disetujui' => 'decimal:2',
            'bunga_persen' => 'decimal:2',
            'tanggal_pengajuan' => 'date',
            'tanggal_pencairan' => 'date',
            'approved_at' => 'datetime',
            'lunas_at' => 'datetime',
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function pengurus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function angsurans(): HasMany
    {
        return $this->hasMany(Angsuran::class, 'pinjaman_id');
    }
}