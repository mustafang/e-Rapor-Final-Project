<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaliMurid extends Authenticatable
{
    use HasFactory;

    protected $table = 'wali_murids';
    protected $primaryKey = 'id_walimurid'; // pastikan di migration kamu sesuai

    protected $fillable = [
        'id_siswa',
        'nama',
        'email',
        'password',
        'no_hp',
        'alamat',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke siswa (1 wali murid punya 1 siswa).
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
}
