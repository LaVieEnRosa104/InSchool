<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $siswas = [
            ['nis' => 'X001', 'nama' => 'Aditya Fajar Nugraha', 'kelas' => 'X'],
            ['nis' => 'X002', 'nama' => 'Angga Murdiani', 'kelas' => 'X'],
            ['nis' => 'X003', 'nama' => 'Jang Miftahul Hoir', 'kelas' => 'X'],
            ['nis' => 'X004', 'nama' => 'M. Alkahfi Shohibul Wafa', 'kelas' => 'X'],
            ['nis' => 'X005', 'nama' => 'M. Daffa Alfathiri', 'kelas' => 'X'],
            ['nis' => 'X006', 'nama' => 'M. Dias Maulana Sukandar', 'kelas' => 'X'],
            ['nis' => 'X007', 'nama' => 'Aira Nadia', 'kelas' => 'X'],
            ['nis' => 'X008', 'nama' => 'Azzahra Febrini Sopyan', 'kelas' => 'X'],
            ['nis' => 'X009', 'nama' => 'Bunga Sherine Aprilia NS', 'kelas' => 'X'],
            ['nis' => 'X010', 'nama' => 'Deli Maulidi', 'kelas' => 'X'],
            ['nis' => 'X011', 'nama' => 'Fitriani Rahma', 'kelas' => 'X'],
            ['nis' => 'X012', 'nama' => 'Hamsah', 'kelas' => 'X'],
            ['nis' => 'X013', 'nama' => 'Irma Susanti', 'kelas' => 'X'],
            ['nis' => 'X014', 'nama' => 'Ismi Nurmeilani', 'kelas' => 'X'],
            ['nis' => 'X015', 'nama' => 'Linda', 'kelas' => 'X'],

            ['nis' => 'XI001', 'nama' => 'Alga Jeri Islamiani', 'kelas' => 'XI'],
            ['nis' => 'XI002', 'nama' => 'Irwansyah', 'kelas' => 'XI'],
            ['nis' => 'XI003', 'nama' => 'M. Lucky Hamdani', 'kelas' => 'XI'],
            ['nis' => 'XI004', 'nama' => 'Arsya Jaya Kharisma', 'kelas' => 'XI'],
            ['nis' => 'XI005', 'nama' => 'Idris', 'kelas' => 'XI'],
            ['nis' => 'XI006', 'nama' => 'M. Sahrul Oktaviana', 'kelas' => 'XI'],
            ['nis' => 'XI007', 'nama' => 'Alya Siti Nurhasanah', 'kelas' => 'XI'],
            ['nis' => 'XI008', 'nama' => 'Camila Putri Rachmalia', 'kelas' => 'XI'],
            ['nis' => 'XI009', 'nama' => 'Hana Siti Aisah', 'kelas' => 'XI'],
            ['nis' => 'XI010', 'nama' => 'Juwita Manda Sari', 'kelas' => 'XI'],
            ['nis' => 'XI011', 'nama' => 'Apriliani Putri Fahrurozi', 'kelas' => 'XI'],
            ['nis' => 'XI012', 'nama' => 'Fuji Sri', 'kelas' => 'XI'],
            ['nis' => 'XI013', 'nama' => 'Hasna Anaya Natasya', 'kelas' => 'XI'],
            ['nis' => 'XI014', 'nama' => 'Lela', 'kelas' => 'XI'],
            ['nis' => 'XI015', 'nama' => 'M. Reyhan Fairuz', 'kelas' => 'XI'],

            ['nis' => 'XII001', 'nama' => 'Saprudin Baedowi', 'kelas' => 'XII'],
            ['nis' => 'XII002', 'nama' => 'Chandra Ramadani Pratama', 'kelas' => 'XII'],
            ['nis' => 'XII003', 'nama' => 'Faisal Jaya Kusuma', 'kelas' => 'XII'],
            ['nis' => 'XII004', 'nama' => 'Muhamad Hardiansah R', 'kelas' => 'XII'],
            ['nis' => 'XII005', 'nama' => 'M. Keizha Satria Rf', 'kelas' => 'XII'],
            ['nis' => 'XII006', 'nama' => 'Miftahul Pallah', 'kelas' => 'XII'],
            ['nis' => 'XII007', 'nama' => 'Muhamad Alwan', 'kelas' => 'XII'],
            ['nis' => 'XII008', 'nama' => 'M. Agung Mustopa', 'kelas' => 'XII'],
            ['nis' => 'XII009', 'nama' => 'Ega Alamsah', 'kelas' => 'XII'],
            ['nis' => 'XII010', 'nama' => 'M. Hendriansyah', 'kelas' => 'XII'],
            ['nis' => 'XII011', 'nama' => 'Muhammad Jaelani Putra', 'kelas' => 'XII'],
            ['nis' => 'XII012', 'nama' => 'Nanda Nurul Ikhwan', 'kelas' => 'XII'],
            ['nis' => 'XII013', 'nama' => 'Adinda Putri Salsabila', 'kelas' => 'XII'],
            ['nis' => 'XII014', 'nama' => 'Anggita Siti Nuraliah', 'kelas' => 'XII'],
            ['nis' => 'XII015', 'nama' => 'Hilda Nursyahfa', 'kelas' => 'XII'],
        ];

        foreach ($siswas as $siswa) {
            Siswa::create($siswa);
        }

        $this->command->info('✅ BERHASIL! Data 45 siswa telah di-generate:');
        $this->command->info('   • Kelas X  : 15 siswa');
        $this->command->info('   • Kelas XI : 15 siswa');
        $this->command->info('   • Kelas XII: 15 siswa');
    }
}