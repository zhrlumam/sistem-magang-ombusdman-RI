<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'profil_mahasiswa';

    protected $fillable = [
        'pengguna_id',
        'nim',
        'kampus',
        'prodi',
        'semester',
        'no_hp',
        'foto',
        'cv',
        'surat_pengantar',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }
}
