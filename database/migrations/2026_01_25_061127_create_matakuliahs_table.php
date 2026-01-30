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
        Schema::create('tb_matakuliah', function (Blueprint $table) {
            $table->id('id_matakuliah');
            $table->string('kode_mk', 10)->unique();
            $table->string('nama_mk', 150);
            $table->integer('sks');
            $table->integer('semester');
            $table->timestamps();

            // Relasi ke tb_jurusan
            $table->unsignedBigInteger('id_jurusan')->nullable();
            $table->foreign('id_jurusan')
                ->references('id_jurusan')
                ->on('tb_jurusan')
                ->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_matakuliah');
    }
};
