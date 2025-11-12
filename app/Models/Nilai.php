<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;
use App\Models\JenisNilai;
use App\Models\Teacher;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilais';
    protected $primaryKey = 'id_nilai';

    protected $fillable = [
        'id_jenisnilai',
        'id_siswa',
        'id_teacher',
        'nilai',
        'feedback',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function penilaian()
    {
        return $this->belongsTo(JenisNilai::class, 'id_jenisnilai', 'id_jenisnilai');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'id_teacher', 'id_teacher');
    }

    public function feedback()
    {
        return $this->hasOne(Nilai::class)->select('feedback');
    }
}
