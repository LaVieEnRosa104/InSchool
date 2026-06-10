<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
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

        return view('admin.siswas.index', compact('siswas', 'search', 'kelas'));
    }

    public function create()
    {
        return view('admin.siswas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:10|unique:siswas,nis',
            'nama' => 'required|string|max:255',
            'kelas' => 'required|in:X,XI,XII',
        ]);

        Siswa::create($validated);

        return redirect()->route('admin.siswas.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        return view('admin.siswas.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:10', Rule::unique('siswas')->ignore($siswa->id)],
            'nama' => 'required|string|max:255',
            'kelas' => 'required|in:X,XI,XII',
        ]);

        $siswa->update($validated);

        return redirect()->route('admin.siswas.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('admin.siswas.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}