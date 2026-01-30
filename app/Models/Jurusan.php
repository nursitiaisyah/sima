<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// TAMBAHKAN BARIS DI BAWAH INI:
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jurusan extends Model
{
    protected $table = 'tb_jurusan';
    protected $primaryKey = 'id_jurusan';
    protected $guarded = ['id_jurusan'];

    // Tambahkan fungsi relasi ini 
    public function fakultas(): BelongsTo
    {
        // Parameter: (NamaModelTujuan, foreign_key, owner_key)
        return $this->belongsTo(Fakultas::class, 'id_fakultas', 'id_fakultas');
    }
}

