<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tr_pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_pengeluaran_id')->constrained('mst_kategori_pengeluaran');
            $table->foreignId('dicatat_oleh')->constrained('mst_user');
            $table->string('deskripsi');
            $table->decimal('nominal', 12, 2);
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tr_pengeluaran');
    }
};
