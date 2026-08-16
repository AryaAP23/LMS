<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Direktur extends Model
{
    protected $primaryKey = 'uid';

    protected $fillable = [
        'nama',
        'jabatan',
        'nip',
        'ttd_path',
        'logo_atas_kiri_path',
        'logo_atas_kanan_path',
        'logo_background_path',
    ];
}
