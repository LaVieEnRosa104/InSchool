<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Nilai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ObservasiMinatBakatController extends Controller
{
    public function index(Request $request)
    {
         $guru = Auth::user();
        
        $search = $request->get('search');
        $kelas = $request->get('kelas');
        
         $kelasGuru = $guru->wali_kelas;
        
        $siswas = Siswa::query()
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            })
            ->when($kelas, function ($query) use ($kelas) {
                $query->where('kelas', $kelas);
            })
            ->when($kelasGuru, function ($query) use ($kelasGuru) {
                 $query->where('kelas', $kelasGuru);
            })
            ->orderBy('kelas')
            ->orderBy('nama')
            ->paginate(15);
        
        return view('guru.observasi-minat-bakat.index', compact('siswas', 'search', 'kelas', 'kelasGuru'));
    }
    
     public function show(Siswa $siswa)
    {
         $guru = Auth::user();
        if ($guru->wali_kelas && $siswa->kelas !== $guru->wali_kelas) {
            abort(403, 'Anda hanya dapat mengakses siswa di kelas Anda.');
        }
        
         $semesters = Nilai::where('siswa_id', $siswa->id)
            ->select('tahun_ajaran', 'semester')
            ->distinct()
            ->orderBy('tahun_ajaran', 'desc')
            ->orderByRaw("CASE WHEN semester = 'Ganjil' THEN 1 ELSE 2 END")
            ->get();
        
        return view('guru.observasi-minat-bakat.show', compact('siswa', 'semesters'));
    }
    
     public function analisis(Request $request, Siswa $siswa)
    {
         $request->validate([
            'tahun_ajaran' => 'required|string',
            'semester' => 'required|in:Ganjil,Genap',
        ]);
        
        $tahunAjaran = $request->tahun_ajaran;
        $semester = $request->semester;
        
         $nilaiSekarang = $siswa->nilais()
            ->where('tahun_ajaran', $tahunAjaran)
            ->where('semester', $semester)
            ->orderBy('mata_pelajaran')
            ->get();
        
        if ($nilaiSekarang->isEmpty()) {
            return back()->with('error', 'Data nilai tidak ditemukan untuk semester yang dipilih.');
        }
        
         $bakat = $this->analisisBakat($nilaiSekarang);
        
         $perkembangan = $this->analisisPerkembangan($siswa, $tahunAjaran, $semester);
        
        return view('guru.observasi-minat-bakat.hasil', compact(
            'siswa', 
            'tahunAjaran', 
            'semester', 
            'nilaiSekarang',
            'bakat',
            'perkembangan'
        ));
    }
    
     private function analisisBakat($nilaiSekarang)
    {
        $hasil = [
            'berbakat' => [],
            'cukup' => [],
            'perlu_perhatian' => [],
            'rata_rata' => 0,
            'total_nilai' => 0,
        ];
        
        foreach ($nilaiSekarang as $nilai) {
            $hasil['total_nilai'] += $nilai->nilai;
            
            if ($nilai->nilai >= 85) {
                $hasil['berbakat'][] = [
                    'mapel' => $nilai->mata_pelajaran,
                    'nilai' => $nilai->nilai,
                    'kategori' => 'Sangat Baik',
                ];
            } elseif ($nilai->nilai >= 70) {
                $hasil['cukup'][] = [
                    'mapel' => $nilai->mata_pelajaran,
                    'nilai' => $nilai->nilai,
                    'kategori' => 'Cukup',
                ];
            } else {
                $hasil['perlu_perhatian'][] = [
                    'mapel' => $nilai->mata_pelajaran,
                    'nilai' => $nilai->nilai,
                    'kategori' => 'Perlu Perhatian',
                ];
            }
        }
        
        $hasil['rata_rata'] = $nilaiSekarang->count() > 0 
            ? round($hasil['total_nilai'] / $nilaiSekarang->count(), 2)
            : 0;
            
        return $hasil;
    }
    
     private function analisisPerkembangan($siswa, $tahunAjaran, $semester)
    {
         $semesterSebelumnya = $this->getSemesterSebelumnya($tahunAjaran, $semester, $siswa->kelas);
        
        if (!$semesterSebelumnya) {
            return null; 
        }
        
       $nilaiSekarang = $siswa->nilais()
            ->where('tahun_ajaran', $tahunAjaran)
            ->where('semester', $semester)
            ->get()
            ->keyBy('mata_pelajaran');
        
         $nilaiSebelumnya = $siswa->nilais()
            ->where('tahun_ajaran', $semesterSebelumnya['tahun_ajaran'])
            ->where('semester', $semesterSebelumnya['semester'])
            ->get()
            ->keyBy('mata_pelajaran');
        
       $perbandingan = [];
        
        foreach ($nilaiSekarang as $mapel => $nilai) {
            if (isset($nilaiSebelumnya[$mapel])) {
                $selisih = $nilai->nilai - $nilaiSebelumnya[$mapel]->nilai;
                
                $perbandingan[] = [
                    'mapel' => $mapel,
                    'nilai_sekarang' => $nilai->nilai,
                    'nilai_sebelumnya' => $nilaiSebelumnya[$mapel]->nilai,
                    'selisih' => $selisih,
                    'status' => $selisih > 0 ? 'meningkat' : ($selisih < 0 ? 'menurun' : 'stabil'),
                    'ikon' => $selisih > 0 ? '📈' : ($selisih < 0 ? '📉' : '➡️'),
                ];
            }
        }
        
        return [
            'perbandingan' => $perbandingan,
            'semester_sebelumnya' => $semesterSebelumnya,
            'total_mapel_dibandingkan' => count($perbandingan),
        ];
    }
    
     private function getSemesterSebelumnya($tahunAjaran, $semester, $kelasSiswa)
    {
         $tahunTingkat = [
            '2022/2023' => ['X' => 1, 'XI' => null, 'XII' => null],
            '2023/2024' => ['X' => 3, 'XI' => 1, 'XII' => null],
            '2024/2025' => ['X' => 5, 'XI' => 3, 'XII' => 1],
        ];
        
         $tingkat = $tahunTingkat[$tahunAjaran][$kelasSiswa] ?? null;
        
        if (!$tingkat) {
            return null;
        }
        
         if ($tingkat == 1 && $semester == 'Ganjil') {
            return null;
        }
        
         if ($semester == 'Genap') {
             return [
                'tahun_ajaran' => $tahunAjaran,
                'semester' => 'Ganjil',
                'keterangan' => 'Semester Ganjil tahun yang sama',
            ];
        } else {
            $tahunParts = explode('/', $tahunAjaran);
            $tahunSebelumnya = ($tahunParts[0] - 1) . '/' . ($tahunParts[1] - 1);
            
            return [
                'tahun_ajaran' => $tahunSebelumnya,
                'semester' => 'Genap',
                'keterangan' => 'Semester Genap tahun sebelumnya',
            ];
        }
    }
}