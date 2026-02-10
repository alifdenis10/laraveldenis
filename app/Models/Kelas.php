<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;
class Kelas extends Model
{
    protected $table = 'Kelas';
    protected $fillable = [
        'nama_kelas',
        'jurusan',
    ];

    public function siswa()
    {
        return $this->hasMany(Siswa::class,'kelas_id');
    }
}
