
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('simpanan', 'kode_transaksi')) {
            Schema::table('simpanan', function (Blueprint $table) {
                $table->string('kode_transaksi', 50)->nullable()->unique();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('simpanan', 'kode_transaksi')) {
            Schema::table('simpanan', function (Blueprint $table) {
                $table->dropUnique(['kode_transaksi']);
                $table->dropColumn('kode_transaksi');
            });
        }
    }
};
