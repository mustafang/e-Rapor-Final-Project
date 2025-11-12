<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Kelas;
use App\Models\Nilai;

class Teacher extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'teachers';
    protected $primaryKey = 'id_teacher';

    protected $fillable = [
        'id_kelas',
        'nama',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke tabel kelas.
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    /**
     * Relasi ke nilai yang dimasukkan guru ini.
     */
    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'id_teacher');
    }
}
