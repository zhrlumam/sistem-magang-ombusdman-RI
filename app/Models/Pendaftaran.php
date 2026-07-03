<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';
    public $timestamps = true;

    protected $fillable = [
        'pengguna_id',
        'periode_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'surat_pengantar',
        'proposal_magang',
        'cv',
        'khs_terakhir',
        'document_verified_at',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }

    public function seleksi()
    {
        return $this->hasOne(Seleksi::class, 'pendaftaran_id');
    }
}
