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
        Schema::table('tb_mahasiswa', function (Blueprint $table) {
            Schema::table('tb_mahasiswa', function (Blueprint $table) {
                $table->year('angkatan')->after('alamat');
                $table->enum('status_mhs', ['Aktif', 'Cuti', 'Lulus', 'Drop Out'])->default('Aktif')->after('angkatan'); });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_mahasiswa', function (Blueprint $table) {
            //
        });
    }
};
