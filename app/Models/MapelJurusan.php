<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MapelJurusan extends Model
{
    use HasFactory;
    
    protected $table = 'mapel_jurusans';
    
    protected $fillable = ['mata_pelajaran', 'jurusan_terkait', 'deskripsi'];
}