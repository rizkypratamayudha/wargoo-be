<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tr_tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rumah_id')->constrained('mst_rumah');
            $table->foreignId('penghuni_id')->constrained('mst_penghuni');
            $table->foreignId('jenis_iuran_id')->constrained('mst_jenis_iuran');
            $table->unsignedBigInteger('pembayaran_id')->nullable();
            $table->date('periode');
            $table->decimal('nominal', 12, 2);
            $table->enum('status', ['belum_lunas', 'lunas'])->default('belum_lunas');
            $table->date('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tr_tagihan');
    }
};
