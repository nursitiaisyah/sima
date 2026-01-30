<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAkademik extends Model
{
    protected $table = 'tb_tahun_akademik';
    protected $primaryKey = 'id_ta';
    protected $guarded = ['id_ta'];
}
