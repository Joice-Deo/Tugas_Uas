<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    protected $table = 'penggunas';

    protected $fillable = [
        'nama',
        'username',
        'password',
        'hak_akses',
    ];
}

