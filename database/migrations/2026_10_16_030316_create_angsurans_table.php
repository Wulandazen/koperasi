<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('angsuran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pinjaman_id')
                ->constrained('pinjaman')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('angsuran_ke');
            $table->date('tanggal_jatuh_tempo');
            $table->date('tanggal_bayar')->nullable();

            $table->decimal('nominal_tagihan', 15, 2);
            $table->decimal('nominal_dibayar', 15, 2)->default(0);
            $table->decimal('denda', 15, 2)->default(0);

            $table->enum('status', [
                'menunggu',
                'dibayar',
                'terlambat'
            ])->default('menunggu');

            $table->timestamps();

            $table->unique(['pinjaman_id', 'angsuran_ke']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('angsuran');
    }
};
