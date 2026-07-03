<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    use HasFactory;

    protected $table = 'periode';
    public $timestamps = false;

    protected $fillable = [
        'nama_periode',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_aktif',
        'total_kuota',
        'kuota_terisi',
    ];

    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'periode_id');
    }
}
