@extends('layouts.app')

@section('title', 'Hasil Analisis - ' . $siswa->nama)

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">📊 Hasil Analisis Minat & Bakat</h1>
            <p class="text-gray-600">
                <span class="font-semibold">{{ $siswa->nama }}</span>
                | Tahun Ajaran: {{ $tahunAjaran }} - Semester: {{ $semester }}
                | Rata-rata Nilai: <span class="font-bold text-blue-600">{{ $bakat['rata_rata'] }}</span>
            </p>
        </div>
        <div class="space-x-3">
            <a href="{{ route('guru.observasi-minat-bakat.show', $siswa) }}" 
               class="px-5 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition">
                ↩️ Pilih Semester Lain
            </a>
            <a href="{{ route('guru.observasi-minat-bakat.index') }}" 
               class="px-5 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition">
                ⬅️ Kembali ke Daftar
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- BOX 1: ANALISIS BAKAT -->
    <div class="bg-white rounded-xl shadow p-6 transform transition duration-300 hover:shadow-lg">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-gradient-to-r from-yellow-400 to-yellow-500 rounded-lg flex items-center justify-center mr-3">
                <span class="text-white text-xl">⭐</span>
            </div>
            <h3 class="text-xl font-bold text-gray-800">Bakat & Minat Siswa</h3>
        </div>
        
        <div class="space-y-4">
            <!-- Mata Pelajaran Berbakat -->
            @if(count($bakat['berbakat']) > 0)
            <div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-lg p-4">
                <h4 class="font-semibold text-green-800 mb-2 flex items-center">
                    <span class="mr-2">✅</span> Mata Pelajaran Berbakat (≥85)
                </h4>
                <div class="space-y-2">
                    @foreach($bakat['berbakat'] as $item)
                    <div class="flex justify-between items-center bg-white p-3 rounded border border-green-100">
                        <span class="font-medium">{{ $item['mapel'] }}</span>
                        <span class="px-3 py-1 bg-green-500 text-white text-sm font-medium rounded-full">
                            {{ $item['nilai'] }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            
            <!-- Mata Pelajaran Cukup -->
            @if(count($bakat['cukup']) > 0)
            <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-lg p-4">
                <h4 class="font-semibold text-blue-800 mb-2 flex items-center">
                    <span class="mr-2">📘</span> Mata Pelajaran Cukup (70-84)
                </h4>
                <div class="space-y-2">
                    @foreach($bakat['cukup'] as $item)
                    <div class="flex justify-between items-center bg-white p-3 rounded border border-blue-100">
                        <span>{{ $item['mapel'] }}</span>
                        <span class="px-3 py-1 bg-blue-500 text-white text-sm font-medium rounded-full">
                            {{ $item['nilai'] }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            
            <!-- Perlu Perhatian -->
            @if(count($bakat['perlu_perhatian']) > 0)
            <div class="bg-gradient-to-r from-orange-50 to-orange-100 border border-orange-200 rounded-lg p-4">
                <h4 class="font-semibold text-orange-800 mb-2 flex items-center">
                    <span class="mr-2">⚠️</span> Perlu Perhatian (<70)
                </h4>
                <div class="space-y-2">
                    @foreach($bakat['perlu_perhatian'] as $item)
                    <div class="flex justify-between items-center bg-white p-3 rounded border border-orange-100">
                        <span>{{ $item['mapel'] }}</span>
                        <span class="px-3 py-1 bg-orange-500 text-white text-sm font-medium rounded-full">
                            {{ $item['nilai'] }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
    
    <!-- BOX 2: PERKEMBANGAN -->
    <div class="bg-white rounded-xl shadow p-6 transform transition duration-300 hover:shadow-lg">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-gradient-to-r from-purple-400 to-purple-500 rounded-lg flex items-center justify-center mr-3">
                <span class="text-white text-xl">📈</span>
            </div>
            <h3 class="text-xl font-bold text-gray-800">Perkembangan Akademik</h3>
        </div>
        
        @if($perkembangan)
            <div class="mb-4 p-3 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600">
                    <span class="font-medium">Perbandingan:</span> Semester {{ $semester }} {{ $tahunAjaran }}
                    vs {{ $perkembangan['semester_sebelumnya']['semester'] }} {{ $perkembangan['semester_sebelumnya']['tahun_ajaran'] }}
                </p>
            </div>
            
            <div class="space-y-3">
                @foreach($perkembangan['perbandingan'] as $item)
                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-medium">{{ $item['mapel'] }}</span>
                        <div class="flex items-center space-x-3">
                            <span class="text-sm text-gray-500">Sebelumnya: {{ $item['nilai_sebelumnya'] }}</span>
                            <span class="text-lg font-bold">→</span>
                            <span class="text-lg font-bold text-blue-600">{{ $item['nilai_sekarang'] }}</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <span class="text-2xl mr-2">{{ $item['ikon'] }}</span>
                            <span class="font-medium 
                                {{ $item['status'] == 'meningkat' ? 'text-green-600' : '' }}
                                {{ $item['status'] == 'menurun' ? 'text-red-600' : '' }}
                                {{ $item['status'] == 'stabil' ? 'text-gray-600' : '' }}">
                                {{ ucfirst($item['status']) }}
                            </span>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            {{ $item['selisih'] > 0 ? 'bg-green-100 text-green-800' : '' }}
                            {{ $item['selisih'] < 0 ? 'bg-red-100 text-red-800' : '' }}
                            {{ $item['selisih'] == 0 ? 'bg-gray-100 text-gray-800' : '' }}">
                            {{ $item['selisih'] > 0 ? '+' : '' }}{{ $item['selisih'] }} poin
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                <h4 class="font-semibold text-blue-800 mb-2">📋 Ringkasan Perkembangan</h4>
                @php
                    $meningkat = count(array_filter($perkembangan['perbandingan'], function($item) {
                        return $item['status'] == 'meningkat';
                    }));
                    $menurun = count(array_filter($perkembangan['perbandingan'], function($item) {
                        return $item['status'] == 'menurun';
                    }));
                    $stabil = count(array_filter($perkembangan['perbandingan'], function($item) {
                        return $item['status'] == 'stabil';
                    }));
                @endphp
                <div class="grid grid-cols-3 gap-3 text-center">
                    <div class="bg-white p-3 rounded border border-green-200">
                        <div class="text-2xl font-bold text-green-600">{{ $meningkat }}</div>
                        <div class="text-sm text-green-700">Meningkat</div>
                    </div>
                    <div class="bg-white p-3 rounded border border-red-200">
                        <div class="text-2xl font-bold text-red-600">{{ $menurun }}</div>
                        <div class="text-sm text-red-700">Menurun</div>
                    </div>
                    <div class="bg-white p-3 rounded border border-gray-200">
                        <div class="text-2xl font-bold text-gray-600">{{ $stabil }}</div>
                        <div class="text-sm text-gray-700">Stabil</div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-8">
                <div class="text-4xl mb-2">📅</div>
                <p class="text-lg text-gray-600 mb-2">Tidak ada data untuk dibandingkan</p>
                <p class="text-sm text-gray-500">
                    @if($siswa->kelas == 'X' && $semester == 'Ganjil' && $tahunAjaran == '2022/2023')
                        Ini adalah semester pertama siswa (Kelas X Semester 1)
                    @else
                        Data semester sebelumnya tidak tersedia untuk perbandingan
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>

<!-- DETAIL DATA NILAI -->
<div class="mt-6 bg-white rounded-xl shadow overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h3 class="font-semibold text-gray-800">📋 Detail Data Nilai Semester {{ $semester }} {{ $tahunAjaran }}</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">No</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Mata Pelajaran</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Nilai</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Kategori</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($nilaiSekarang as $index => $nilai)
                @php
                    $kategori = '';
                    if ($nilai->nilai >= 85) {
                        $kategori = 'Berbakat';
                        $warna = 'bg-green-100 text-green-800';
                    } elseif ($nilai->nilai >= 70) {
                        $kategori = 'Cukup';
                        $warna = 'bg-blue-100 text-blue-800';
                    } else {
                        $kategori = 'Perlu Perhatian';
                        $warna = 'bg-orange-100 text-orange-800';
                    }
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $nilai->mata_pelajaran }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="font-bold text-lg {{ $nilai->nilai >= 85 ? 'text-green-600' : ($nilai->nilai >= 70 ? 'text-blue-600' : 'text-orange-600') }}">
                            {{ $nilai->nilai }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $warna }}">
                            {{ $kategori }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animasi untuk kartu hasil
    const cards = document.querySelectorAll('.transform');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>
@endpush
@endsection