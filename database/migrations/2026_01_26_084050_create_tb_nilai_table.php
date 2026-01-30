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
        Schema::create('tb_nilai', function (Blueprint $table) {
            $table->id('id_nilai'); // PK

            // FK ke tb_mahasiswa
            $table->foreignId('id_mhs')
                ->constrained('tb_mahasiswa', 'id_mhs')
                ->onDelete('cascade');

            // FK ke tb_dosen
            $table->foreignId('id_dosen')
                ->constrained('tb_dosen', 'id_dosen')
                ->onDelete('cascade');

            // FK ke tb_matakuliah
            $table->foreignId('id_matakuliah')
                ->constrained('tb_matakuliah', 'id_matakuliah')
                ->onDelete('cascade');

            $table->decimal('nilai_tugas', 5, 2)->default(0);
            $table->decimal('nilai_uts', 5, 2)->default(0);
            $table->decimal('nilai_uas', 5, 2)->default(0);
            $table->decimal('nilai_akhir', 5, 2)->default(0);
            $table->char('grade', 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_nilai');
    }
};
