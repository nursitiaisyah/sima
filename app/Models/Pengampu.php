<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengampu extends Model
{
    use HasFactory;

    // Nama tabel sesuai di database
    protected $table = 'tb_pengampu';

    // Primary key custom
    protected $primaryKey = 'id_pengampu';

    // Kolom yang boleh diisi
    protected $fillable = [
        'id_dosen',
        'id_matakuliah',
        'id_ta',
        'kelas'
    ];

    /**
     * Relasi ke Model Dosen
     * Menghubungkan id_dosen di tb_pengampu ke id_dosen di tb_dosen
     */
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen', 'id_dosen');
    }

    /**
     * Relasi ke Model Matakuliah
     * Menghubungkan id_matakuliah di tb_pengampu ke id_matakuliah di tb_matakuliah
     */
    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class, 'id_matakuliah', 'id_matakuliah');
    }

    /**
     * Relasi ke Model TahunAkademik
     * Menghubungkan id_ta di tb_pengampu ke id_ta di tb_tahun_akademik
     */
    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class, 'id_ta', 'id_ta');
    }
}