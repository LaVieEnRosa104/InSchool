@extends('layouts.app')

@section('title', 'Edit Data Guru - InSchool')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">✏️ Edit Data Guru</h1>
    <p class="text-gray-600">Perbarui informasi untuk: <span class="font-semibold">{{ $user->nama }}</span></p>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- NUPTK -->
            <div>
                <label for="nuptk" class="block text-sm font-medium text-gray-700 mb-2">NUPTK *</label>
                <input type="text" name="nuptk" id="nuptk" value="{{ old('nuptk', $user->nuptk) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                @error('nuptk')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $user->nama) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                @error('nama')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Wali Kelas -->
            <div>
                <label for="wali_kelas" class="block text-sm font-medium text-gray-700 mb-2">Wali Kelas</label>
                <select name="wali_kelas" id="wali_kelas"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    <option value="">-- Pilih Kelas (Opsional) --</option>
                    <option value="X" {{ old('wali_kelas', $user->wali_kelas) == 'X' ? 'selected' : '' }}>Kelas X</option>
                    <option value="XI" {{ old('wali_kelas', $user->wali_kelas) == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                    <option value="XII" {{ old('wali_kelas', $user->wali_kelas) == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                </select>
                @error('wali_kelas')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password (Opsional) -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                <input type="password" name="password" id="password"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="Kosongkan jika tidak ingin mengubah">
                <p class="mt-1 text-xs text-gray-500">Minimal 6 karakter</p>
                @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="Ketik ulang password baru">
            </div>
        </div>

        <div class="mt-8 pt-6 border-t flex justify-end space-x-4">
            <a href="{{ route('admin.users.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow transition">
                Perbarui Data
            </button>
        </div>
    </form>
</div>
@endsection