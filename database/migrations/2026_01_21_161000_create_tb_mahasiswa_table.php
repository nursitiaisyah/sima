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
        Schema::create('tb_mahasiswa', function (Blueprint $table) {
            $table->id('id_mhs');
            $table->string('nim')->unique();
            $table->string('nama_mhs', 150);
            $table->date('tgl_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']); // L = Laki-laki, P = Perempuan
            $table->string('tempat_lahir', 50);
            $table->string('no_tlp', 15);
            $table->text('alamat');
            $table->year('angkatan');
            $table->enum('status_mhs', ['Aktif', 'Cuti', 'Lulus', 'Drop Out'])->default('Aktif');
            $table->unsignedBigInteger('id_jurusan')->nullable();
            $table->timestamps();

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
        Schema::dropIfExists('tb_mahasiswa');
        Schema::table('tb_mahasiswa', function (Blueprint $table) {
            $table->dropColumn(['angkatan', 'status_mhs']); });
    }
};
