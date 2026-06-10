<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekomendasiJurusan extends Model
{
    use HasFactory;
    
    protected $table = 'rekomendasi_jurusans';
    
    protected $fillable = [
        'siswa_id', 'jurusan_1', 'jurusan_2', 'jurusan_3', 
        'jurusan_4', 'jurusan_5', 'alasan'
    ];
    
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}