@extends('layouts.app')

@section('title', 'Observasi Minat & Bakat')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">🎯 Observasi Minat & Bakat</h1>
    <p class="text-gray-600">Pilih siswa untuk melakukan analisis minat dan bakat</p>
</div>

<div class="bg-white rounded-xl shadow p-6 mb-6">
    <form method="GET" action="{{ route('guru.observasi-minat-bakat.index') }}">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Nama/NIS</label>
                <input type="text" name="search" value="{{ $search }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="Ketik nama atau NIS siswa...">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filter Kelas</label>
                <select name="kelas"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    @if($kelasGuru) disabled @endif>
                    <option value="">Semua Kelas</option>
                    <option value="X" {{ $kelas == 'X' ? 'selected' : '' }}>Kelas X</option>
                    <option value="XI" {{ $kelas == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                    <option value="XII" {{ $kelas == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                </select>
                @if($kelasGuru)
                    <p class="text-xs text-gray-500 mt-1">Anda adalah wali kelas {{ $kelasGuru }}</p>
                @endif
            </div>
            
            <div class="flex items-end space-x-3">
                <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow transition">
                    🔍 Terapkan
                </button>
                <a href="{{ route('guru.observasi-minat-bakat.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition">
                    🔄 Reset
                </a>
            </div>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">NIS</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Nama Lengkap</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Kelas</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($siswas as $siswa)
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="px-6 py-4 text-sm font-mono text-gray-800">{{ $siswa->nis }}</td>
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $siswa->nama }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs font-medium rounded-full
                            {{ $siswa->kelas == 'X' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $siswa->kelas == 'XI' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $siswa->kelas == 'XII' ? 'bg-purple-100 text-purple-800' : '' }}">
                            Kelas {{ $siswa->kelas }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('guru.observasi-minat-bakat.show', $siswa) }}" 
                           class="px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-medium rounded-lg transition shadow-sm hover:shadow">
                            📊 Analisis
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-4xl mb-2">📭</div>
                        <p class="text-lg">Tidak ada data siswa.</p>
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