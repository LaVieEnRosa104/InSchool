@extends('layouts.app')

@section('title', 'Analisis Prediktif - Rekomendasi Jurusan')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-start flex-col md:flex-row gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">🎓 Analisis Prediktif Jurusan</h1>
            <p class="text-gray-600">Analisis bakat siswa kelas XII untuk rekomendasi jurusan kuliah</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.analisis-prediktif.rekomendasi') }}" 
               class="px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow">
                📋 Lihat Semua Rekomendasi
            </a>
        </div>
    </div>
</div>

<!-- Search -->
<div class="bg-white rounded-xl shadow p-6 mb-6">
    <form method="GET" action="{{ route('admin.analisis-prediktif.index') }}">
        <div class="flex gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ $search }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold-pale outline-none"
                    placeholder="Cari siswa kelas XII...">
            </div>
            <div>
                <button type="submit" class="px-6 py-3 bg-gold-pale hover:bg-yellow-100 text-gray-800 font-medium rounded-lg shadow">
                    🔍 Cari
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Info -->
<div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
    <div class="flex items-center">
        <span class="text-blue-600 mr-2">ℹ️</span>
        <p class="text-sm text-blue-700">
            <strong>Catatan:</strong> Analisis menggunakan data nilai semester 5 (Kelas XII Semester Ganjil 2024/2025). 
            Sistem akan menganalisis mata pelajaran berbakat (nilai ≥85) dan memberikan rekomendasi jurusan kuliah.
        </p>
    </div>
</div>

<!-- Daftar Siswa -->
<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">No</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">NIS</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Nama Siswa</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($siswas as $index => $siswa)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-800">{{ ($siswas->currentPage() - 1) * $siswas->perPage() + $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-mono text-gray-800">{{ $siswa->nis }}</td>
                    <td class="px-6 py-4 text-sm">
                        <div class="font-medium text-gray-800">{{ $siswa->nama }}</div>
                        <div class="text-xs text-gray-500">Kelas XII</div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('admin.analisis-prediktif.analisis', $siswa) }}" 
                           class="px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-medium rounded-lg shadow">
                            🎯 Analisis Jurusan
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-4xl mb-2">🎓</div>
                        <p class="text-lg">Tidak ada siswa kelas XII.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($siswas->hasPages())
    <div class="border-t px-6 py-4">
        {{ $siswas->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection