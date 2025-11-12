<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';
    protected $primaryKey = 'id_siswa';

    protected $fillable = [
        'id_kelas',
        'nama',
        'temlahir',
        'tanglahir',
        'jenis_kelamin',
    ];

    /**
     * Relasi ke kelas (Many-to-One).
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    /**
     * Relasi ke wali murid (One-to-One).
     */
    public function wali()
    {
        return $this->hasOne(WaliMurid::class, 'id_siswa', 'id_siswa');
    }

    /**
     * Relasi ke daftar nilai siswa (One-to-Many).
     */
    public function nilais()
    {
        return $this->hasMany(Nilai::class, 'id_siswa', 'id_siswa');
    }
    
}
