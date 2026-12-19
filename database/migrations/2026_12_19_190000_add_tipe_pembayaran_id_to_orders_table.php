<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('tipe_pembayaran_id')->nullable()->after('event_id')
                ->constrained('tipe_pembayarans')->nullOnDelete();
        });

        // Backfill transaksi lama dengan tipe pembayaran pertama yang tersedia (Transfer Bank).
        $defaultTypeId = DB::table('tipe_pembayarans')->orderBy('id')->value('id');
        if ($defaultTypeId) {
            DB::table('orders')->whereNull('tipe_pembayaran_id')->update(['tipe_pembayaran_id' => $defaultTypeId]);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tipe_pembayaran_id');
        });
    }
};
