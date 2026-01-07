<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlatMedis extends Model
{
    use HasFactory;

    protected $table = 'alat_medis';

    protected $fillable = [
        'nama_alat',
        'foto_alat'
    ];
}
