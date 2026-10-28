
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('simpanan', 'dibuat_oleh')) {
            Schema::table('simpanan', function (Blueprint $table) {
                $table->foreignId('dibuat_oleh')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('simpanan', 'dibuat_oleh')) {
            Schema::table('simpanan', function (Blueprint $table) {
                $table->dropForeign(['dibuat_oleh']);
                $table->dropColumn('dibuat_oleh');
            });
        }
    }
};
