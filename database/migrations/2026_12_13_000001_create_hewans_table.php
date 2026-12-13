<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hewans', function (Blueprint $table) {
            $table->id('id_hewan');
            $table->string('gambar')->nullable();
            $table->string('nama_hewan', 100);
            $table->string('jenis', 50);
            $table->unsignedSmallInteger('usia'); // dalam tahun
            $table->string('pemilik', 100);
            $table->string('ras_spesies', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hewans');
    }
};
