@extends('layouts.app')

@section('title', 'Detail Nilai Semester')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">📊 Detail Nilai Semester</h1>
        <p class="text-gray-600">
            {{ $siswa->nama }} (Kelas {{ $siswa->kelas }}) | 
            Semester <span class="font-semibold">{{ $semester }}</span> Tahun Ajaran <span class="font-semibold">{{ $tahunAjaran }}</span>
        </p>
    </div>
    <div class="space-x-4">
        <a href="{{ route('admin.nilais.show', $siswa) }}" class="px-5 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition">
            ⬅️ Kembali ke Daftar Semester
        </a>
        <a href="{{ route('admin.nilais.create', $siswa) }}" class="px-5 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg shadow transition">
            ➕ Tambah Nilai di Semester Ini
        </a>
    </div>
</div>

@if(session('success'))
<div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
    {{ session('success') }}
</div>
@endif

<!-- Tabel Nilai per Semester -->
<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Mata Pelajaran</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Nilai</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Kategori</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($nilais as $nilai)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $nilai->mata_pelajaran }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 text-xs font-medium rounded-full 
                            {{ $nilai->nilai >= 85 ? 'bg-green-100 text-green-800' : ($nilai->nilai >= 70 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ $nilai->nilai }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-800">
                        @if($nilai->nilai >= 85) Sangat Baik
                        @elseif($nilai->nilai >= 70) Baik  
                        @elseif($nilai->nilai >= 60) Cukup
                        @else Perlu Perbaikan
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm space-x-3">
                        <a href="{{ route('admin.nilais.edit', ['siswa' => $siswa, 'nilai' => $nilai]) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">✏️ Edit</a>
                        <form action="{{ route('admin.nilais.destroy', ['siswa' => $siswa, 'nilai' => $nilai]) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus nilai ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium">🗑️ Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-4xl mb-2">📭</div>
                        <p class="text-lg">Belum ada data nilai untuk semester ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Statistik Ringkas -->
    @if($nilais->isNotEmpty())
    <div class="border-t px-6 py-4 bg-gray-50">
        <div class="flex items-center justify-between">
            <div>
                <span class="text-sm text-gray-600">Rata-rata Nilai:</span>
                <span class="ml-2 text-lg font-bold">
                    {{ number_format($nilais->avg('nilai'), 2) }}
                </span>
            </div>
            <div>
                <span class="text-sm text-gray-600">Nilai Tertinggi:</span>
                <span class="ml-2 text-lg font-bold text-green-600">
                    {{ $nilais->max('nilai') }} 
                    <span class="text-sm font-normal">({{ $nilais->where('nilai', $nilais->max('nilai'))->first()->mata_pelajaran }})</span>
                </span>
            </div>
            <div>
                <span class="text-sm text-gray-600">Total Mapel:</span>
                <span class="ml-2 text-lg font-bold">{{ $nilais->count() }}</span>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection