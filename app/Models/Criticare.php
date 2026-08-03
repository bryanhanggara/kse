<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criticare extends Model
{
    protected $fillable = ['nama', 'email', 'angkatan', 'fakultas', 'jurusan', 'gen', 'pesan'];
}
