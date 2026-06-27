<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mst_rumah', function (Blueprint $table) {
            $table->id();
            $table->integer('nomor_rumah')->unique();
            $table->string('alamat');
            $table->enum('kategori', ['tetap', 'non_tetap']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_rumah');
    }
};
