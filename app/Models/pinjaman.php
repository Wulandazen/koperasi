<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pinjaman extends Model
{
    /**
     * Nama tabel database.
     */
    protected $table = 'pinjaman';

    /**
     * Status pinjaman.
     */
    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_BERJALAN = 'berjalan';
    public const STATUS_LUNAS = 'lunas';

    /**
     * Daftar status yang diperbolehkan.
     */
    public const STATUSES = [
        self::STATUS_DIAJUKAN,
        self::STATUS_DISETUJUI,
        self::STATUS_DITOLAK,
        self::STATUS_BERJALAN,
        self::STATUS_LUNAS,
    ];

    /**
     * Kolom yang boleh diisi secara mass assignment.
     */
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

    /**
     * Konversi tipe data.
     */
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

    /**
     * Relasi ke tabel anggota.
     */
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    /**
     * Relasi ke user pembuat pengajuan.
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke user yang menyetujui atau menolak.
     */
    public function pengurus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Memeriksa apakah pinjaman masih diajukan.
     */
    public function isDiajukan(): bool
    {
        return $this->status === self::STATUS_DIAJUKAN;
    }

    /**
     * Memeriksa apakah pinjaman sudah disetujui.
     */
    public function isDisetujui(): bool
    {
        return $this->status === self::STATUS_DISETUJUI;
    }

    /**
     * Memeriksa apakah pinjaman ditolak.
     */
    public function isDitolak(): bool
    {
        return $this->status === self::STATUS_DITOLAK;
    }

    /**
     * Memeriksa apakah pinjaman sedang berjalan.
     */
    public function isBerjalan(): bool
    {
        return $this->status === self::STATUS_BERJALAN;
    }

    /**
     * Memeriksa apakah pinjaman sudah lunas.
     */
    public function isLunas(): bool
    {
        return $this->status === self::STATUS_LUNAS;
    }

    public function angsuran(): HasMany
    {
        return $this->hasMany(Angsuran::class, 'pinjaman_id');
    }
}
