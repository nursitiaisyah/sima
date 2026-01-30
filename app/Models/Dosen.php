<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Dosen extends Model
{
    protected $table = 'tb_dosen';
    protected $primaryKey = 'id_dosen';
    protected $guarded = ['id_dosen'];

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class, 'id_jurusan', 'id_jurusan');
    }
}
