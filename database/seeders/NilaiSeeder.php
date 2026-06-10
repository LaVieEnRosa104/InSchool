<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\Nilai;
use Illuminate\Database\Seeder;

class NilaiSeeder extends Seeder
{
    private $mataPelajaranByKelas = [
        'X' => [
            'Pendidikan Agama dan Budi Pekerti',
            'Pendidikan Pancasila',
            'Bahasa Indonesia',
            'Matematika (Umum)',
            'Bahasa Inggris',
            'Ilmu Pengetahuan Alam',
            'Ilmu Pengetahuan Sosial',
            'Informatika',
            'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)',
            'Seni dan Prakarya',
        ],
        'XI' => [
            'Pendidikan Agama dan Budi Pekerti',
            'Pendidikan Pancasila',
            'Bahasa Indonesia',
            'Matematika',
            'Bahasa Inggris',
            'Sejarah',
            'Seni dan Budaya',
            'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)',
        ],
        'XII' => [
            'Pendidikan Agama dan Budi Pekerti',
            'Pendidikan Pancasila',
            'Bahasa Indonesia',
            'Matematika',
            'Bahasa Inggris',
            'Sejarah',
            'Seni dan Budaya',
            'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)',
        ],
    ];

    private $tahunSemesterMapping = [
        ['tahun_ajaran' => '2022/2023', 'semester' => 'Ganjil', 'kelas' => 'X', 'tingkat' => 1],
        ['tahun_ajaran' => '2022/2023', 'semester' => 'Genap', 'kelas' => 'X', 'tingkat' => 2],
        
        ['tahun_ajaran' => '2023/2024', 'semester' => 'Ganjil', 'kelas' => 'XI', 'tingkat' => 3],
        ['tahun_ajaran' => '2023/2024', 'semester' => 'Genap', 'kelas' => 'XI', 'tingkat' => 4],
        
        ['tahun_ajaran' => '2024/2025', 'semester' => 'Ganjil', 'kelas' => 'XII', 'tingkat' => 5],
        ['tahun_ajaran' => '2024/2025', 'semester' => 'Genap', 'kelas' => 'XII', 'tingkat' => 6],
    ];

    public function run(): void
    {
        Nilai::truncate();
        $this->command->info('🗑️  Data nilai lama dihapus.');

        $allSiswa = Siswa::all();
        if ($allSiswa->isEmpty()) {
            $this->command->error('❌ Tidak ada data siswa. Jalankan seeder siswa terlebih dahulu!');
            return;
        }
        $this->command->info("📚 Memproses {$allSiswa->count()} siswa...");

        $totalNilaiCreated = 0;

        foreach ($allSiswa as $siswa) {
            $jumlahSemesterDibuat = 0;
            
            if ($siswa->kelas == 'X') {
                $jumlahSemesterDibuat = 2;
            } elseif ($siswa->kelas == 'XI') {
                $jumlahSemesterDibuat = 4;
            } elseif ($siswa->kelas == 'XII') {
                $jumlahSemesterDibuat = 6;
            }

            $this->command->info("   👨‍🎓 {$siswa->nama} (Kelas {$siswa->kelas}): Membuat {$jumlahSemesterDibuat} semester");

            $mapelBakat = $this->tentukanMapelBakat($siswa);

            for ($i = 0; $i < $jumlahSemesterDibuat; $i++) {
                $semesterData = $this->tahunSemesterMapping[$i];
                
                $kelasSemester = $semesterData['kelas'];
                $mapels = $this->mataPelajaranByKelas[$kelasSemester] ?? [];

                foreach ($mapels as $mapel) {
                    $isBakatMapel = in_array($mapel, $mapelBakat);

                    $nilai = $this->generateNilai($siswa, $mapel, $isBakatMapel, $semesterData['tingkat']);

                    $existing = Nilai::where('siswa_id', $siswa->id)
                        ->where('mata_pelajaran', $mapel)
                        ->where('tahun_ajaran', $semesterData['tahun_ajaran'])
                        ->where('semester', $semesterData['semester'])
                        ->first();

                    if (!$existing) {
                        Nilai::create([
                            'siswa_id' => $siswa->id,
                            'mata_pelajaran' => $mapel,
                            'semester' => $semesterData['semester'],
                            'tahun_ajaran' => $semesterData['tahun_ajaran'],
                            'nilai' => $nilai,
                        ]);
                        $totalNilaiCreated++;
                    }
                }
            }
        }

        $this->command->newLine();
        $this->command->info("🎉 SELESAI! Total {$totalNilaiCreated} data nilai berhasil dibuat.");
        $this->command->info("📊 Ringkasan:");
        $this->command->info("   • Kelas X  : 2 semester (1-2)");
        $this->command->info("   • Kelas XI : 4 semester (1-4)");
        $this->command->info("   • Kelas XII: 6 semester (1-6)");
    }

    private function tentukanMapelBakat(Siswa $siswa): array
    {
        mt_srand($siswa->id); 
        
        $kelasSiswa = $siswa->kelas;
        $mapels = $this->mataPelajaranByKelas[$kelasSiswa] ?? [];
        
        if (empty($mapels)) {
            return [];
        }

        $jumlahBakat = rand(1, 2);
        $mapelBakat = [];

        $indices = array_rand($mapels, min($jumlahBakat, count($mapels)));
        $indices = is_array($indices) ? $indices : [$indices];

        foreach ($indices as $index) {
            $mapelBakat[] = $mapels[$index];
        }

        mt_srand(); 
        return $mapelBakat;
    }

    private function generateNilai(Siswa $siswa, string $mapel, bool $isBakat, int $tingkat): int
    {
        mt_srand($siswa->id + crc32($mapel) + $tingkat);
        
        if ($isBakat) {
            $min = 80 + min(10, $tingkat * 2);
            $max = 95 + min(5, $tingkat);
        } else {
            $min = 65;
            $max = 85;
            
            if (rand(1, 5) === 1) {
                $min = 55;
                $max = 70;
            }
        }
        
        $nilai = rand($min, $max);
        
        $nilai = max(0, min(100, $nilai));
        
        mt_srand();
        return $nilai;
    }
}