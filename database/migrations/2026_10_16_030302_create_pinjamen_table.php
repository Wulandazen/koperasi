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
        Schema::create('pinjamen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('tanggal_pinjaman');
            $table->decimal('jumlah_pinjaman', 12, 2);
            $table->decimal('bunga_persen', 5, 2)->default(0);
            $table->unsignedInteger('lama_angsuran');
            $table->enum('status', ['Diajukan','Disetujui','Ditolak','Lunas'])->default('Diajukan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pinjamen');
    }
};
