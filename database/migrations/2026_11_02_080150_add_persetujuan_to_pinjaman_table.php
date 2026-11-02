<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            $table->decimal('jumlah_disetujui', 15, 2)
                ->nullable();

            $table->text('tujuan')->nullable();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->text('catatan_persetujuan')->nullable();

            $table->timestamp('lunas_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);

            $table->dropColumn([
                'jumlah_disetujui',
                'tujuan',
                'approved_by',
                'approved_at',
                'catatan_persetujuan',
                'lunas_at',
            ]);
        });
    }
};