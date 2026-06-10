<?php

namespace Database\Seeders;

use App\Models\MapelJurusan;
use Illuminate\Database\Seeder;

class MapelJurusanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['mata_pelajaran' => 'Matematika', 'jurusan_terkait' => 'Matematika', 'deskripsi' => 'Jurusan matematika, statistika, aktuaris'],
            ['mata_pelajaran' => 'Matematika', 'jurusan_terkait' => 'Teknik Informatika', 'deskripsi' => 'Memerlukan logika matematika kuat'],
            ['mata_pelajaran' => 'Matematika', 'jurusan_terkait' => 'Teknik Sipil', 'deskripsi' => 'Perhitungan struktur bangunan'],
            ['mata_pelajaran' => 'Matematika', 'jurusan_terkait' => 'Ekonomi', 'deskripsi' => 'Analisis data ekonomi'],
            
            ['mata_pelajaran' => 'Bahasa Indonesia', 'jurusan_terkait' => 'Sastra Indonesia', 'deskripsi' => 'Pengembangan bahasa dan sastra'],
            ['mata_pelajaran' => 'Bahasa Indonesia', 'jurusan_terkait' => 'Jurnalistik', 'deskripsi' => 'Penulisan berita dan artikel'],
            ['mata_pelajaran' => 'Bahasa Indonesia', 'jurusan_terkait' => 'Hukum', 'deskripsi' => 'Analisis teks hukum'],
            
            ['mata_pelajaran' => 'Bahasa Inggris', 'jurusan_terkait' => 'Sastra Inggris', 'deskripsi' => 'Penguasaan bahasa asing'],
            ['mata_pelajaran' => 'Bahasa Inggris', 'jurusan_terkait' => 'Hubungan Internasional', 'deskripsi' => 'Komunikasi internasional'],
            ['mata_pelajaran' => 'Bahasa Inggris', 'jurusan_terkait' => 'Pariwisata', 'deskripsi' => 'Industri pariwisata global'],
            
            ['mata_pelajaran' => 'Sejarah', 'jurusan_terkait' => 'Sejarah', 'deskripsi' => 'Penelitian sejarah'],
            ['mata_pelajaran' => 'Sejarah', 'jurusan_terkait' => 'Arkeologi', 'deskripsi' => 'Penelitian benda purbakala'],
            ['mata_pelajaran' => 'Sejarah', 'jurusan_terkait' => 'Antropologi', 'deskripsi' => 'Studi kebudayaan manusia'],
            
            ['mata_pelajaran' => 'Seni dan Budaya', 'jurusan_terkait' => 'Seni Rupa', 'deskripsi' => 'Pengembangan bakat seni'],
            ['mata_pelajaran' => 'Seni dan Budaya', 'jurusan_terkait' => 'Desain Komunikasi Visual', 'deskripsi' => 'Desain grafis dan multimedia'],
            ['mata_pelajaran' => 'Seni dan Budaya', 'jurusan_terkait' => 'Arsitektur', 'deskripsi' => 'Desain bangunan dan ruang'],
            
            ['mata_pelajaran' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)', 'jurusan_terkait' => 'Ilmu Keolahragaan', 'deskripsi' => 'Pengembangan olahraga'],
            ['mata_pelajaran' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)', 'jurusan_terkait' => 'Kedokteran', 'deskripsi' => 'Bidang kesehatan'],
            ['mata_pelajaran' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)', 'jurusan_terkait' => 'Fisioterapi', 'deskripsi' => 'Rehabilitasi fisik'],
            
            ['mata_pelajaran' => 'Pendidikan Agama dan Budi Pekerti', 'jurusan_terkait' => 'Pendidikan Agama', 'deskripsi' => 'Pengajaran agama'],
            ['mata_pelajaran' => 'Pendidikan Agama dan Budi Pekerti', 'jurusan_terkait' => 'Filsafat', 'deskripsi' => 'Studi pemikiran'],
            
            ['mata_pelajaran' => 'Pendidikan Pancasila', 'jurusan_terkait' => 'Ilmu Politik', 'deskripsi' => 'Studi pemerintahan'],
            ['mata_pelajaran' => 'Pendidikan Pancasila', 'jurusan_terkait' => 'Hukum', 'deskripsi' => 'Sistem hukum negara'],
        ];
        
        foreach ($data as $item) {
            MapelJurusan::create($item);
        }
        
        $this->command->info('✅ Data mapping mata pelajaran → jurusan berhasil dibuat!');
    }
}