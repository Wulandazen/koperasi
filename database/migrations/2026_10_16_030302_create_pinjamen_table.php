<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pinjaman', function (Blueprint $table) {
            $table->id();

            $table->string('kode_pinjaman', 30)->unique();

            $table->foreignId('anggota_id')
                ->constrained('anggota')
                ->restrictOnDelete();

            $table->decimal('nominal_pinjaman', 15, 2);
            $table->unsignedSmallInteger('tenor_bulan');
            $table->decimal('bunga_persen', 5, 2)->default(0);

            $table->date('tanggal_pengajuan');
            $table->date('tanggal_pencairan')->nullable();

            $table->enum('status', [
                'diajukan',
                'disetujui',
                'ditolak',
                'berjalan',
                'lunas'
            ])->default('diajukan');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinjaman');
    }
};
