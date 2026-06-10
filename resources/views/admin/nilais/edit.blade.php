@extends('layouts.app')

@section('title', 'Edit Nilai')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">✏️ Edit Nilai</h1>
    <p class="text-gray-600">Untuk siswa: <span class="font-semibold">{{ $siswa->nama }} (Kelas {{ $siswa->kelas }})</span></p>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <form action="{{ route('admin.nilais.update', ['siswa' => $siswa, 'nilai' => $nilai]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Mata Pelajaran -->
            <div>
                <label for="mata_pelajaran" class="block text-sm font-medium text-gray-700 mb-2">Mata Pelajaran *</label>
                <select name="mata_pelajaran" id="mata_pelajaran" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach($mapels as $mapel)
                    <option value="{{ $mapel }}" {{ old('mata_pelajaran', $nilai->mata_pelajaran) == $mapel ? 'selected' : '' }}>{{ $mapel }}</option>
                    @endforeach
                </select>
                @error('mata_pelajaran')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Semester -->
            <div>
                <label for="semester" class="block text-sm font-medium text-gray-700 mb-2">Semester *</label>
                <select name="semester" id="semester" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                    <option value="">-- Pilih Semester --</option>
                    <option value="Ganjil" {{ old('semester', $nilai->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="Genap" {{ old('semester', $nilai->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
                </select>
                @error('semester')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tahun Ajaran -->
            <div>
                <label for="tahun_ajaran" class="block text-sm font-medium text-gray-700 mb-2">Tahun Ajaran *</label>
                <input type="text" name="tahun_ajaran" id="tahun_ajaran" value="{{ old('tahun_ajaran', $nilai->tahun_ajaran) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                    placeholder="Contoh: 2023/2024">
                <p class="mt-1 text-xs text-gray-500">Format: 2023/2024</p>
                @error('tahun_ajaran')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nilai -->
            <div>
                <label for="nilai" class="block text-sm font-medium text-gray-700 mb-2">Nilai *</label>
                <input type="number" name="nilai" id="nilai" value="{{ old('nilai', $nilai->nilai) }}" min="0" max="100" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                    placeholder="0 - 100">
                @error('nilai')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-8 pt-6 border-t flex justify-end space-x-4">
            <a href="{{ route('admin.nilais.show', $siswa) }}" class="px-6 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg shadow transition">
                Perbarui Nilai
            </button>
        </div>
    </form>
</div>
@endsection