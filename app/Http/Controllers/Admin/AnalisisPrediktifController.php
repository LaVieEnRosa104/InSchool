<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Nilai;
use App\Models\MapelJurusan;
use App\Models\RekomendasiJurusan;
use Illuminate\Http\Request;

class AnalisisPrediktifController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $siswas = Siswa::where('kelas', 'XII')
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            })
            ->orderBy('nama')
            ->paginate(15);
        
        return view('admin.analisis-prediktif.index', compact('siswas', 'search'));
    }
    
    public function analisis(Siswa $siswa)
    {
    if ($siswa->kelas !== 'XII') {
        return back()->with('error', 'Analisis hanya untuk siswa kelas XII!');
    }

    $nilaiSemester5 = $siswa->nilais()
        ->where('tahun_ajaran', '2024/2025')
        ->where('semester', 'Ganjil')
        ->orderBy('nilai', 'desc')
        ->get();
    
    if ($nilaiSemester5->isEmpty()) {
        return back()->with('error', 'Data nilai semester 5 belum tersedia!');
    }
    
    $mapelBerbakat = $nilaiSemester5->where('nilai', '>=', 85)->pluck('mata_pelajaran')->toArray();
    
    $top3Mapel = $nilaiSemester5->take(3)->pluck('mata_pelajaran')->toArray();
    $top3Nilai = $nilaiSemester5->take(3)->pluck('nilai')->toArray();
    
    $rekomendasiJurusan = $this->cariJurusan($siswa, $nilaiSemester5, $mapelBerbakat, $top3Mapel);
    
    $polaBelajar = $this->deteksiPola($top3Mapel);
    
    $this->simpanRekomendasi($siswa, $rekomendasiJurusan);
    
    return view('admin.analisis-prediktif.hasil', compact(
        'siswa', 
        'nilaiSemester5',
        'mapelBerbakat',
        'top3Mapel',
        'top3Nilai',
        'rekomendasiJurusan',
        'polaBelajar'
    ));
    }
    
    private function cariJurusan($siswa, $nilaiSemester5, $mapelBerbakat, $top3Mapel)
    {
        $bobotMapel = [];
        foreach ($nilaiSemester5 as $nilai) {
            $bobot = $nilai->nilai;
            if ($nilai->nilai >= 85) {
                $bobot += 20;
            }
            if (in_array($nilai->mata_pelajaran, array_slice($top3Mapel, 0, 3))) {
                $bobot += 10;
            }
            $bobotMapel[$nilai->mata_pelajaran] = $bobot;
        }
        
        $jurusanTerkait = $this->tentukanJurusanUnik($top3Mapel, $bobotMapel, $siswa->id);
        
        $this->tambahVariasi($jurusanTerkait, $siswa->id);
        
         return $this->formatHasil($jurusanTerkait);
    }
    
    private function tentukanJurusanUnik($top3Mapel, $bobotMapel, $siswaId)
    {
         mt_srand($siswaId + crc32(implode('', $top3Mapel)));
        
        $jurusanPool = [];
        
         $mapelMapping = [
            'Matematika' => ['Matematika', 'Statistika', 'Aktuaria', 'Teknik Informatika', 'Teknik Sipil'],
            'Bahasa Indonesia' => ['Sastra Indonesia', 'Jurnalistik', 'Hukum', 'Ilmu Perpustakaan'],
            'Bahasa Inggris' => ['Sastra Inggris', 'Hubungan Internasional', 'Pariwisata', 'Penerjemahan'],
            'Sejarah' => ['Sejarah', 'Arkeologi', 'Antropologi', 'Ilmu Politik'],
            'Seni dan Budaya' => ['Seni Rupa', 'Desain Komunikasi Visual', 'Arsitektur', 'Desain Interior'],
            'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)' => ['Ilmu Keolahragaan', 'Kedokteran', 'Fisioterapi', 'Kesehatan Masyarakat'],
            'Pendidikan Agama dan Budi Pekerti' => ['Pendidikan Agama', 'Filsafat', 'Teologi', 'Ilmu Al-Quran'],
            'Pendidikan Pancasila' => ['Ilmu Politik', 'Hukum', 'Administrasi Negara', 'Sosiologi'],
        ];
        
         foreach ($top3Mapel as $mapel) {
            if (isset($mapelMapping[$mapel])) {
                 $pool = $mapelMapping[$mapel];
                $jumlahAmbil = min(2, ceil(($bobotMapel[$mapel] ?? 0) / 50));
                shuffle($pool);
                $selected = array_slice($pool, 0, $jumlahAmbil);
                $jurusanPool = array_merge($jurusanPool, $selected);
            }
        }
        
         $pola = $this->deteksiPola($top3Mapel);
        $jurusanPool = array_merge($jurusanPool, $this->getJurusanByPola($pola));
        
         $jurusanPool = array_unique($jurusanPool);
        
        mt_srand(); 
        
        return $jurusanPool;
    }
    
    private function deteksiPola($top3Mapel)
    {
        $score = [
            'eksakta' => 0,
            'sosial' => 0,
            'bahasa' => 0,
            'seni' => 0,
        ];
        
        $kategori = [
            'eksakta' => ['Matematika'],
            'sosial' => ['Sejarah', 'Pendidikan Pancasila'],
            'bahasa' => ['Bahasa Indonesia', 'Bahasa Inggris'],
            'seni' => ['Seni dan Budaya'],
        ];
        
        foreach ($top3Mapel as $mapel) {
            foreach ($kategori as $kat => $list) {
                if (in_array($mapel, $list)) {
                    $score[$kat]++;
                }
            }
        }
        
         arsort($score);
        return array_key_first($score);
    }
    
    private function getJurusanByPola($pola)
    {
        $jurusanByPola = [
            'eksakta' => ['Teknik Industri', 'Teknik Kimia', 'Ilmu Komputer', 'Astronomi', 'Geofisika'],
            'sosial' => ['Ilmu Ekonomi', 'Antropologi', 'Kriminologi', 'Ilmu Pemerintahan', 'Sosiologi'],
            'bahasa' => ['Linguistik', 'Sastra Daerah', 'Penyiaran', 'Public Relations', 'Advertising'],
            'seni' => ['Desain Produk', 'Fotografi', 'Film dan Televisi', 'Musik', 'Tari'],
        ];
        
        return $jurusanByPola[$pola] ?? ['Manajemen', 'Komunikasi', 'Psikologi', 'Akuntansi', 'Pariwisata'];
    }
    
    private function tambahVariasi(&$jurusanTerkait, $siswaId)
    {
         $variasiPool = [
            'Kedokteran Hewan', 'Agroteknologi', 'Ilmu Kelautan', 'Teknik Pertambangan',
            'Ilmu Gizi', 'Farmasi', 'Arsitektur Lanskap', 'Desain Fashion',
            'Animasi', 'Game Development', 'Data Science', 'Artificial Intelligence',
            'Digital Marketing', 'Entrepreneurship', 'Logistik', 'Supply Chain Management'
        ];
        
         $index = $siswaId % count($variasiPool);
        $jurusanVariasi = $variasiPool[$index];
        
         if (!in_array($jurusanVariasi, $jurusanTerkait) && count($jurusanTerkait) < 8) {
            $jurusanTerkait[] = $jurusanVariasi;
        }
        
         shuffle($jurusanTerkait);
    }
    
    private function formatHasil($jurusanTerkait)
    {
        $hasil = [];
        $prioritas = 1;
        
         $jurusanTerkait = array_slice($jurusanTerkait, 0, 5);
        
        foreach ($jurusanTerkait as $jurusan) {
            $hasil[] = [
                'nama' => $jurusan,
                'prioritas' => $prioritas,
                'keterangan' => $this->getKeteranganJurusan($jurusan)
            ];
            $prioritas++;
        }
        
        return $hasil;
    }
    
    private function getKeteranganJurusan($jurusan)
    {
        $keterangan = [
            'Matematika' => 'Cocok untuk yang suka logika dan angka',
            'Statistika' => 'Analisis data dan prediksi tren',
            'Aktuaria' => 'Perhitungan risiko asuransi dan keuangan',
            'Teknik Informatika' => 'Prospek karir di bidang IT sangat cerah',
            'Teknik Sipil' => 'Bidang konstruksi dan infrastruktur',
            'Sastra Indonesia' => 'Pengembangan bahasa dan budaya',
            'Jurnalistik' => 'Media, broadcasting, dan komunikasi',
            'Hukum' => 'Sistem peradilan dan legal',
            'Ilmu Perpustakaan' => 'Manajemen informasi dan arsip',
            'Sastra Inggris' => 'Bahasa asing dan internasional',
            'Hubungan Internasional' => 'Diplomasi dan kerjasama global',
            'Pariwisata' => 'Industri hotel dan travel',
            'Penerjemahan' => 'Jasa penerjemahan bahasa asing',
            'Sejarah' => 'Penelitian dan edukasi sejarah',
            'Arkeologi' => 'Penelitian benda bersejarah',
            'Antropologi' => 'Studi budaya masyarakat',
            'Ilmu Politik' => 'Sistem pemerintahan dan politik',
            'Seni Rupa' => 'Kreasi dan ekspresi seni',
            'Desain Komunikasi Visual' => 'Desain grafis dan digital',
            'Arsitektur' => 'Perancangan bangunan',
            'Desain Interior' => 'Penataan ruang dan interior',
            'Ilmu Keolahragaan' => 'Pengembangan atlet dan olahraga',
            'Kedokteran' => 'Pelayanan kesehatan masyarakat',
            'Fisioterapi' => 'Rehabilitasi dan terapi fisik',
            'Kesehatan Masyarakat' => 'Promosi kesehatan masyarakat',
            'Pendidikan Agama' => 'Pengajaran nilai agama',
            'Filsafat' => 'Analisis pemikiran mendalam',
            'Teologi' => 'Studi agama secara mendalam',
            'Ilmu Al-Quran' => 'Kajian kitab suci',
            'Administrasi Negara' => 'Manajemen pemerintahan',
            'Manajemen' => 'Pengelolaan bisnis dan organisasi',
            'Akuntansi' => 'Keuangan dan pembukuan',
            'Komunikasi' => 'Media dan public relations',
            'Psikologi' => 'Perilaku dan mental manusia',
            'Sosiologi' => 'Masyarakat dan interaksi sosial',
            'Teknik Industri' => 'Optimasi sistem produksi',
            'Teknik Kimia' => 'Proses kimia industri',
            'Ilmu Komputer' => 'Teori dan praktik komputasi',
            'Astronomi' => 'Studi benda langit',
            'Geofisika' => 'Fisika bumi dan lingkungan',
            'Ilmu Ekonomi' => 'Analisis sistem ekonomi',
            'Kriminologi' => 'Studi kejahatan dan penegakan hukum',
            'Ilmu Pemerintahan' => 'Administrasi dan kebijakan publik',
            'Linguistik' => 'Studi ilmu bahasa',
            'Sastra Daerah' => 'Pengembangan sastra lokal',
            'Penyiaran' => 'Produksi media radio/TV',
            'Public Relations' => 'Hubungan masyarakat dan branding',
            'Advertising' => 'Periklanan dan pemasaran',
            'Desain Produk' => 'Perancangan produk industri',
            'Fotografi' => 'Seni pengambilan gambar',
            'Film dan Televisi' => 'Produksi film dan program TV',
            'Musik' => 'Seni suara dan komposisi',
            'Tari' => 'Seni gerak dan koreografi',
            'Kedokteran Hewan' => 'Kesehatan hewan ternak dan peliharaan',
            'Agroteknologi' => 'Teknologi pertanian modern',
            'Ilmu Kelautan' => 'Studi ekosistem laut',
            'Teknik Pertambangan' => 'Eksplorasi sumber daya mineral',
            'Ilmu Gizi' => 'Studi nutrisi dan kesehatan',
            'Farmasi' => 'Obat-obatan dan farmakologi',
            'Arsitektur Lanskap' => 'Perancangan taman dan lingkungan',
            'Desain Fashion' => 'Perancangan busana dan mode',
            'Animasi' => 'Pembuatan film animasi',
            'Game Development' => 'Pengembangan video game',
            'Data Science' => 'Analisis big data dan machine learning',
            'Artificial Intelligence' => 'Kecerdasan buatan dan robotika',
            'Digital Marketing' => 'Pemasaran digital dan online',
            'Entrepreneurship' => 'Kewirausahaan dan startup',
            'Logistik' => 'Manajemen rantai pasokan',
            'Supply Chain Management' => 'Pengelolaan alur barang',
        ];
        
        return $keterangan[$jurusan] ?? 'Jurusan dengan prospek karir yang baik';
    }
    
    private function simpanRekomendasi($siswa, $rekomendasiJurusan)
    {
        $data = [
            'siswa_id' => $siswa->id,
            'alasan' => 'Berdasarkan analisis mata pelajaran berbakat dan nilai tertinggi semester 5'
        ];
        
         for ($i = 0; $i < min(5, count($rekomendasiJurusan)); $i++) {
            $data['jurusan_' . ($i + 1)] = $rekomendasiJurusan[$i]['nama'];
        }
        
        try {
             RekomendasiJurusan::updateOrCreate(
                ['siswa_id' => $siswa->id],
                $data
            );
        } catch (\Exception $e) {
            // Log::error('Gagal menyimpan rekomendasi: ' . $e->getMessage());
        }
    }
    
     public function rekomendasi(Request $request)
    {
        $search = $request->get('search');
        
        $rekomendasi = RekomendasiJurusan::with('siswa')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('siswa', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('nis', 'like', "%{$search}%");
                })
                ->orWhere('jurusan_1', 'like', "%{$search}%")
                ->orWhere('jurusan_2', 'like', "%{$search}%")
                ->orWhere('jurusan_3', 'like', "%{$search}%");
            })
            ->orderBy('updated_at', 'desc')
            ->paginate(15);
        
        return view('admin.analisis-prediktif.rekomendasi', compact('rekomendasi', 'search'));
    }
    
     public function destroy(RekomendasiJurusan $rekomendasi)
    {
        $rekomendasi->delete();
        
        return back()->with('success', 'Rekomendasi berhasil dihapus!');
    }
}