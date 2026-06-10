<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KuisionerMethod extends Model
{
    use HasFactory;

    protected $table = 'kuisioner_method';
    
    protected $fillable = [
        'user_id', 'tanggal', 'kelas', 'mata_pelajaran',
        'q1', 'q2', 'q3', 'q4', 'q5', 'q6', 'q7', 'q8', 'q9', 'q10',
        'q11', 'q12', 'q13', 'q14', 'q15', 'q16', 'q17', 'q18', 'q19', 'q20',
        'total_skor'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function getPertanyaan()
    {
        return [
            1 => "Apakah metode ini mencapai target silabus mingguan?",
            2 => "Apakah metode ini membuat KBM kondusif?",
            3 => "Apakah dengan metode ini siswa paham dengan pelajaran yang disampaikan?",
            4 => "Metode membuat materi sulit menjadi mudah dipahami.",
            5 => "Siswa mampu mengingat poin kunci di akhir sesi.",
            6 => "Siswa dapat mempraktikkan konsep yang diajarkan.",
            7 => "Metode meminimalisir kesalahpahaman siswa.",
            8 => "Target pembelajaran tercapai tuntas.",
            9 => "Metode berhasil menjaga fokus siswa.",
            10 => "Memancing siswa bertanya/berpendapat tanpa dipaksa.",
            11 => "Terjadi dialog interaktif, bukan hanya ceramah.",
            12 => "Siswa terlihat bersemangat mengikuti tahapan belajar.",
            13 => "Siswa berani mencoba dan tidak takut salah.",
            14 => "Langkah pembelajaran berjalan efektif tanpa waktu terbuang.",
            15 => "Metode cocok dengan karakteristik materi ajar.",
            16 => "Metode cocok dengan gaya belajar siswa.",
            17 => "Media/alat bantu berfungsi optimal.",
            18 => "Tahapan (pembukaan, inti, penutup) berjalan runut.",
            19 => "Guru mudah mengontrol ketertiban kelas.",
            20 => "Siswa tidak merasa tertekan/stres."
        ];
    }

    public function getKeterangan()
    {
        $rata = $this->total_skor / 20; 
        
        if ($rata >= 4.5) return ['status' => 'Sangat Baik', 'warna' => 'green'];
        if ($rata >= 3.5) return ['status' => 'Baik', 'warna' => 'blue'];
        if ($rata >= 2.5) return ['status' => 'Cukup', 'warna' => 'yellow'];
        if ($rata >= 1.5) return ['status' => 'Buruk', 'warna' => 'orange'];
        return ['status' => 'Sangat Buruk', 'warna' => 'red'];
    }
}