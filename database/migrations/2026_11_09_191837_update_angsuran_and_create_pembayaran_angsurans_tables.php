<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Memperluas ENUM agar menerima status baru.
        DB::statement("
            ALTER TABLE angsuran
            MODIFY status ENUM(
                'menunggu',
                'dibayar',
                'terlambat',
                'belum_bayar',
                'sebagian',
                'lunas'
            ) NOT NULL DEFAULT 'belum_bayar'
        ");

        // Memindahkan data lama ke kolom baru.
        DB::table('angsuran')->update([
            'jatuh_tempo' => DB::raw('tanggal_jatuh_tempo'),
            'total_tagihan' => DB::raw('nominal_tagihan + denda'),
            'total_dibayar' => DB::raw('nominal_dibayar'),
            'paid_at' => DB::raw("
                CASE
                    WHEN status = 'dibayar' AND tanggal_bayar IS NOT NULL
                    THEN CONCAT(tanggal_bayar, ' 00:00:00')
                    ELSE NULL
                END
            "),
        ]);

        // Menyesuaikan status lama.
        DB::table('angsuran')
            ->where('status', 'menunggu')
            ->update(['status' => 'belum_bayar']);

        DB::table('angsuran')
            ->where('status', 'dibayar')
            ->update(['status' => 'lunas']);

        DB::table('angsuran')
            ->where('status', 'terlambat')
            ->update(['status' => 'belum_bayar']);

        // Membuat tabel riwayat pembayaran.
        Schema::create('pembayaran_angsurans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('angsuran_id')
                ->constrained('angsuran')
                ->restrictOnDelete();

            $table->string('kode_pembayaran', 50)->unique();
            $table->date('tanggal_bayar');
            $table->decimal('jumlah_bayar', 15, 2);

            $table->foreignId('dibayar_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });

        // Menyalin tiga pembayaran lama ke riwayat.
        $pembayaranLama = DB::table('angsuran')
            ->where('nominal_dibayar', '>', 0)
            ->get();

        foreach ($pembayaranLama as $item) {
            DB::table('pembayaran_angsurans')->insert([
                'angsuran_id' => $item->id,
                'kode_pembayaran' => 'MIG-' . str_pad(
                    (string) $item->id,
                    8,
                    '0',
                    STR_PAD_LEFT
                ),
                'tanggal_bayar' => $item->tanggal_bayar
                    ?? now()->toDateString(),
                'jumlah_bayar' => $item->nominal_dibayar,
                'dibayar_oleh' => null,
                'keterangan' => 'Migrasi data pembayaran lama',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Tidak menghapus data lama maupun kolom hasil migrasi.
        // Rollback sengaja tidak melakukan perubahan destruktif.
    }
};
