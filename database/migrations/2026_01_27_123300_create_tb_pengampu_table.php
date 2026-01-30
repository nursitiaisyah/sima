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
        Schema::create('tb_pengampu', function (Blueprint $table) {
            $table->id('id_pengampu');

            // Relasi ke tb_dosen
            $table->foreignId('id_dosen')
                ->constrained('tb_dosen', 'id_dosen')
                ->onDelete('cascade');

            // Relasi ke tb_matakuliah
            $table->foreignId('id_matakuliah')
                ->constrained('tb_matakuliah', 'id_matakuliah')
                ->onDelete('cascade');

            // Relasi ke tb_tahun_akademik
            $table->foreignId('id_ta')
                ->constrained('tb_tahun_akademik', 'id_ta')
                ->onDelete('cascade');

            $table->string('kelas', 10)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_pengampu');
    }
};
