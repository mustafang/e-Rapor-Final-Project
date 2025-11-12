<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisNilai extends Model
{
    use HasFactory;

    protected $table = 'jenis_nilais';
    protected $primaryKey = 'id_jenisnilai';

    protected $fillable = [
        'id_siswa',
        'tipe',
        'keterangan',
        'bobot',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }
}
