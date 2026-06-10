<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $kelas = $request->get('kelas');

        $siswas = Siswa::query()
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('nis', 'like', "%{$search}%");
            })
            ->when($kelas, function ($query) use ($kelas) {
                $query->where('kelas', $kelas);
            })
            ->orderBy('kelas')
            ->orderBy('nama')
            ->paginate(15);

        return view('admin.nilais.index', compact('siswas', 'search', 'kelas'));
    }

    public function show(Siswa $siswa)
    {
        $semesters = Nilai::where('siswa_id', $siswa->id)
        ->select('tahun_ajaran', 'semester')
        ->distinct()
        ->orderBy('tahun_ajaran', 'desc')
        ->orderByRaw("CASE WHEN semester = 'Ganjil' THEN 1 ELSE 2 END")
        ->get();

    $semesterCount = $this->hitungTotalSemester($siswa->kelas);
    $semesterSelesai = $semesters->count();

    return view('admin.nilais.show', compact('siswa', 'semesters', 'semesterCount', 'semesterSelesai'));
    }

    public function showSemester(Siswa $siswa, $tahunAjaran, $semester)
{
    $tahunAjaran = str_replace('-', '/', $tahunAjaran);

    $nilais = $siswa->nilais()
        ->where('tahun_ajaran', $tahunAjaran)
        ->where('semester', $semester)
        ->orderBy('mata_pelajaran')
        ->get();

    if ($nilais->isEmpty()) {
        abort(404);
    }

    return view('admin.nilais.semester-show', compact(
        'siswa',
        'nilais',
        'tahunAjaran',
        'semester'
    ));
}


private function hitungTotalSemester($kelas)
{
    return match($kelas) {
        'X' => 2,   
        'XI' => 4,  
        'XII' => 6, 
        default => 0,
    };
}
    public function create(Siswa $siswa, Request $request)
{
    $mapels = $this->getMataPelajaranByKelas($siswa->kelas);

    $tahunAjaran = $request->get('tahun');
    $semester = $request->get('semester');

    return view('admin.nilais.create', compact('siswa', 'mapels', 'tahunAjaran', 'semester'));
}

    
    public function store(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'mata_pelajaran' => 'required|string',
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|string|regex:/^\d{4}\/\d{4}$/',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        $validated['siswa_id'] = $siswa->id;

        $existing = Nilai::where('siswa_id', $siswa->id)
            ->where('mata_pelajaran', $validated['mata_pelajaran'])
            ->where('semester', $validated['semester'])
            ->where('tahun_ajaran', $validated['tahun_ajaran'])
            ->first();

        if ($existing) {
            return back()->withErrors(['mata_pelajaran' => 'Nilai untuk mata pelajaran, semester, dan tahun ajaran ini sudah ada.'])->withInput();
        }

        Nilai::create($validated);

        return redirect()->route('admin.nilais.show', $siswa)
            ->with('success', 'Nilai berhasil ditambahkan.');
    }

    
    public function edit(Siswa $siswa, Nilai $nilai)
    {
        if ($nilai->siswa_id != $siswa->id) {
            abort(404);
        }

        $mapels = $this->getMataPelajaranByKelas($siswa->kelas);

        return view('admin.nilais.edit', compact('siswa', 'nilai', 'mapels'));
    }

    
    public function update(Request $request, Siswa $siswa, Nilai $nilai)
    {
        if ($nilai->siswa_id != $siswa->id) {
            abort(404);
        }

        $validated = $request->validate([
            'mata_pelajaran' => 'required|string',
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|string|regex:/^\d{4}\/\d{4}$/',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        $existing = Nilai::where('siswa_id', $siswa->id)
            ->where('mata_pelajaran', $validated['mata_pelajaran'])
            ->where('semester', $validated['semester'])
            ->where('tahun_ajaran', $validated['tahun_ajaran'])
            ->where('id', '!=', $nilai->id)
            ->first();

        if ($existing) {
            return back()->withErrors(['mata_pelajaran' => 'Nilai untuk mata pelajaran, semester, dan tahun ajaran ini sudah ada.'])->withInput();
        }

        $nilai->update($validated);

        return redirect()->route('admin.nilais.show', $siswa)
            ->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa, Nilai $nilai)
    {
        if ($nilai->siswa_id != $siswa->id) {
            abort(404);
        }

        $nilai->delete();

        return redirect()->route('admin.nilais.show', $siswa)
            ->with('success', 'Nilai berhasil dihapus.');
    }

    private function getMataPelajaranByKelas($kelas)
    {
        $mapels = [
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

        return $mapels[$kelas] ?? [];
    }
}