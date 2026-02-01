<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuti extends Model
{
    use HasFactory;

    protected $table = 'cuti';

    protected $fillable = [
        'user_id',
        'jenis_cuti_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'lama_hari',
        'alasan',
        'status',
        'catatan_pimpinan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jenisCuti()
    {
        return $this->belongsTo(JenisCuti::class);
    }
}
