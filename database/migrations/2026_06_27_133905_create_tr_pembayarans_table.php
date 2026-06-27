<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tr_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penghuni_id')->constrained('mst_penghuni');
            $table->foreignId('rumah_id')->constrained('mst_rumah');
            $table->foreignId('dicatat_oleh')->constrained('mst_user');
            $table->date('tanggal_bayar');
            $table->decimal('total_bayar', 12, 2);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tr_pembayaran');
    }
};
