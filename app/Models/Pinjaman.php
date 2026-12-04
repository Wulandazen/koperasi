<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pinjaman extends Model
{
    protected $table = 'pinjaman';

    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_BERJALAN = 'berjalan';
    public const STATUS_LUNAS = 'lunas';

    public const STATUSES = [
        self::STATUS_DIAJUKAN,
        self::STATUS_DISETUJUI,
        self::STATUS_DITOLAK,
        self::STATUS_BERJALAN,
        self::STATUS_LUNAS,
    ];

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

    public function angsuran(): HasMany
    {
        return $this->hasMany(Angsuran::class, 'pinjaman_id');
    }

    public function isDiajukan(): bool
    {
        return $this->status === self::STATUS_DIAJUKAN;
    }

    public function isDisetujui(): bool
    {
        return $this->status === self::STATUS_DISETUJUI;
    }

    public function isDitolak(): bool
    {
        return $this->status === self::STATUS_DITOLAK;
    }

    public function isBerjalan(): bool
    {
        return $this->status === self::STATUS_BERJALAN;
    }

    public function isLunas(): bool
    {
        return $this->status === self::STATUS_LUNAS;
    }
}
