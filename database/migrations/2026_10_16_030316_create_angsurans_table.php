<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('angsurans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pinjaman_id')->constrained('pinjaman')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('tanggal_bayar');
            $table->unsignedInteger('angsuran_ke');
            $table->decimal('jumlah_bayar', 12, 2);
            $table->timestamps();
            $table->unique(['pinjaman_id', 'angsuran_ke']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('angsurans');
    }
};
