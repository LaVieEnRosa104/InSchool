@extends('layouts.app')

@section('title', 'Tambah Guru Baru - InSchool')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">➕ Tambah Data Guru Baru</h1>
    <p class="text-gray-600">Isi form berikut untuk mendaftarkan Guru baru ke sistem</p>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- NUPTK -->
            <div>
                <label for="nuptk" class="block text-sm font-medium text-gray-700 mb-2">NUPTK *</label>
                <input type="text" name="nuptk" id="nuptk" value="{{ old('nuptk') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="Masukkan 16 digit angka NUPTK">
                @error('nuptk')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="Nama lengkap Guru">
                @error('nama')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Wali Kelas (Opsional) -->
            <div>
                <label for="wali_kelas" class="block text-sm font-medium text-gray-700 mb-2">Wali Kelas</label>
                <select name="wali_kelas" id="wali_kelas"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    <option value="">-- Pilih Kelas (Opsional) --</option>
                    <option value="X" {{ old('wali_kelas') == 'X' ? 'selected' : '' }}>Kelas X</option>
                    <option value="XI" {{ old('wali_kelas') == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                    <option value="XII" {{ old('wali_kelas') == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                </select>
                @error('wali_kelas')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                <input type="password" name="password" id="password" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="Buat password minimal 6 karakter">
                @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="Ketik ulang password">
            </div>
        </div>

        <div class="mt-8 pt-6 border-t flex justify-end space-x-4">
            <a href="{{ route('admin.users.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow transition">
                Simpan Data Guru
            </button>
        </div>
    </form>
</div>
@endsection