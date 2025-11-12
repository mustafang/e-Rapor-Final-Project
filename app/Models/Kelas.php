<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'id_program',
        'nama',
        'kelas',
        'kkm',
    ];

    // Relasi ke Program (nanti)
    public function program()
    {
        return $this->belongsTo(Program::class, 'id_program');
    }

    // Relasi ke Guru
    public function guru()
    {
        return $this->hasMany(Teacher::class, 'id_kelas');
    }

    // Relasi ke Siswa
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'id_kelas');
    }
}
