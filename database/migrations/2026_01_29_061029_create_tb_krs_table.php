<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_krs', function (Blueprint $table) {
            $table->id('id_krs');
            // Foreign Key ke tabel mahasiswa (menggunakan id_mhs)
            $table->foreignId('id_mhs')
                ->constrained('tb_mahasiswa', 'id_mhs')
                ->onDelete('cascade');

            // Foreign Key ke tabel pengampu
            $table->foreignId('id_pengampu')
                ->constrained('tb_pengampu', 'id_pengampu');

            // Kolom Status dengan Enum
            $table->enum('status', ['Aktif', 'Drop', 'Withdraw', 'Selesai'])
                ->default('Aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_krs');
    }
};
