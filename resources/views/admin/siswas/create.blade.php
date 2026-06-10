@extends('layouts.app')

@section('title', 'Tambah Siswa Baru')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">➕ Tambah Data Siswa Baru</h1>
    <p class="text-gray-600">Isi form berikut untuk mendaftarkan siswa ke sistem</p>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <form action="{{ route('admin.siswas.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- NIS -->
            <div>
                <label for="nis" class="block text-sm font-medium text-gray-700 mb-2">NIS *</label>
                <input type="text" name="nis" id="nis" value="{{ old('nis') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                    placeholder="Contoh: 202410001">
                @error('nis')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama -->
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                    placeholder="Nama lengkap siswa">
                @error('nama')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kelas -->
            <div>
                <label for="kelas" class="block text-sm font-medium text-gray-700 mb-2">Kelas *</label>
                <select name="kelas" id="kelas" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                    <option value="">-- Pilih Kelas --</option>
                    <option value="X" {{ old('kelas') == 'X' ? 'selected' : '' }}>Kelas X</option>
                    <option value="XI" {{ old('kelas') == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                    <option value="XII" {{ old('kelas') == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                </select>
                @error('kelas')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-8 pt-6 border-t flex justify-end space-x-4">
            <a href="{{ route('admin.siswas.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg shadow transition">
                Simpan Data Siswa
            </button>
        </div>
    </form>
</div>
@endsection