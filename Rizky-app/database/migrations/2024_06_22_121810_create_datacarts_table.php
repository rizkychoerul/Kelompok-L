<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('datacarts', function (Blueprint $table) {
            $table->id();
            $table->string('nama_puskesmas');
            $table->integer('jumlah_pesanan');
            $table->string('keterangan');
            $table->integer('id_pesanan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('datacarts');
    }
};
