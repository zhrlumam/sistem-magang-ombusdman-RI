<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seleksi extends Model
{
    use HasFactory;

    protected $table = 'seleksi';
    public $timestamps = false;

    protected $fillable = [
        'pendaftaran_id',
        'admin_id',
        'catatan',
        'status',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function admin()
    {
        return $this->belongsTo(Pengguna::class, 'admin_id');
    }
}
