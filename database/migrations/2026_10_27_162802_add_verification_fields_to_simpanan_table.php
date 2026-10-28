
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('simpanan', function (Blueprint $table) {
            if (! Schema::hasColumn('simpanan', 'diverifikasi_oleh')) {
                $table->foreignId('diverifikasi_oleh')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('simpanan', 'diverifikasi_pada')) {
                $table->timestamp('diverifikasi_pada')->nullable();
            }

            if (! Schema::hasColumn('simpanan', 'alasan_penolakan')) {
                $table->text('alasan_penolakan')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('simpanan', function (Blueprint $table) {
            if (Schema::hasColumn('simpanan', 'diverifikasi_oleh')) {
                $table->dropForeign(['diverifikasi_oleh']);
                $table->dropColumn('diverifikasi_oleh');
            }

            if (Schema::hasColumn('simpanan', 'diverifikasi_pada')) {
                $table->dropColumn('diverifikasi_pada');
            }

            if (Schema::hasColumn('simpanan', 'alasan_penolakan')) {
                $table->dropColumn('alasan_penolakan');
            }
        });
    }
};
