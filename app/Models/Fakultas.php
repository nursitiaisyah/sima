<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fakultas extends Model
{
    protected $table = 'tb_fakultas';
    protected $primaryKey = 'id_fakultas';
    protected $guarded = ['id_fakultas'];
}
