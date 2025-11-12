<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $table = 'programs';
    protected $primaryKey = 'id_program';

    protected $fillable = ['program'];

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'id_program');
    }
}
