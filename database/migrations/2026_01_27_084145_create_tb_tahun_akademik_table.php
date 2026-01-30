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
        Schema::create('tb_tahun_akademik', function (Blueprint $table) {
            $table->id('id_ta');

            // varchar(9) untuk format "2025/2026"
            $table->string('tahun', 9);

            // Enum untuk Semester
            $table->enum('semester', ['Ganjil', 'Genap']);

            // Enum untuk Status dengan default 'Nonaktif'
            $table->enum('status', ['Aktif', 'Nonaktif', 'Tutup'])->default('Nonaktif');

            // Tipe data Date dan bersifat Nullable
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_tahun_akademik');
    }
};
