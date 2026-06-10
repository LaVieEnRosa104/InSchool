@extends('layouts.app')

@section('title', 'Hasil Analisis - ' . $siswa->nama)

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-start flex-col md:flex-row gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">🎓 Hasil Analisis Prediktif</h1>
            <p class="text-gray-600">
                <span class="font-semibold">{{ $siswa->nama }}</span>
                | NIS: {{ $siswa->nis }}
                | Semester 5 (Kelas XII Ganjil 2024/2025)
            </p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.analisis-prediktif.index') }}" 
               class="px-5 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg">
                ⬅️ Kembali ke Daftar
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-green-500">
        <div class="text-sm text-gray-500">Mapel Berbakat</div>
        <div class="text-2xl font-bold text-green-600">{{ count($mapelBerbakat) }}</div>
        <div class="text-xs text-gray-500">Nilai ≥ 85</div>
    </div>
    
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-blue-500">
        <div class="text-sm text-gray-500">Rekomendasi</div>
        <div class="text-2xl font-bold text-blue-600">{{ count($rekomendasiJurusan) }}</div>
        <div class="text-xs text-gray-500">Jurusan terbaik</div>
    </div>
    
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-yellow-500">
        <div class="text-sm text-gray-500">Mapel #1</div>
        <div class="text-lg font-bold text-gray-800">
            @if(!empty($top3Mapel[0])) 
                {{ $top3Mapel[0] }}
            @endif
        </div>
        <div class="text-xs text-gray-500">
            Nilai: @if(!empty($top3Nilai[0])) {{ $top3Nilai[0] }} @endif
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-purple-500">
        <div class="text-sm text-gray-500">Rata-rata</div>
        <div class="text-2xl font-bold text-purple-600">
            @php
                $total = 0;
                foreach ($nilaiSemester5 as $nilai) {
                    $total += $nilai->nilai;
                }
                $rata = count($nilaiSemester5) > 0 ? round($total / count($nilaiSemester5), 1) : 0;
            @endphp
            {{ $rata }}
        </div>
        <div class="text-xs text-gray-500">Semua mapel</div>
    </div>
</div>
<div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl shadow p-6 mb-6 border border-blue-200">
    <div class="flex items-center mb-4">
        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-3">
            <span class="text-white text-xl">🏛️</span>
        </div>
        <h3 class="text-xl font-bold text-gray-800">Rekomendasi Jurusan Kuliah</h3>
    </div>
    
    <div class="space-y-4">
        @foreach($rekomendasiJurusan as $index => $jurusan)
        <div class="bg-white rounded-lg border border-gray-200 p-4 hover:shadow-md transition transform hover:-translate-y-1">
            <div class="flex items-start">
                <div class="mr-4">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg
                        {{ $jurusan['prioritas'] == 1 ? 'bg-gradient-to-r from-green-400 to-green-500 text-white' : '' }}
                        {{ $jurusan['prioritas'] == 2 ? 'bg-gradient-to-r from-blue-400 to-blue-500 text-white' : '' }}
                        {{ $jurusan['prioritas'] == 3 ? 'bg-gradient-to-r from-yellow-400 to-yellow-500 text-white' : '' }}
                        {{ $jurusan['prioritas'] > 3 ? 'bg-gradient-to-r from-gray-400 to-gray-500 text-white' : '' }}">
                        {{ $jurusan['prioritas'] }}
                    </div>
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-bold text-lg text-gray-800">{{ $jurusan['nama'] }}</h4>
                            <p class="text-sm text-gray-600 mt-1">{{ $jurusan['keterangan'] }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-3 py-1 text-xs font-medium rounded-full 
                                {{ $jurusan['prioritas'] == 1 ? 'bg-green-100 text-green-800' : '' }}
                                {{ $jurusan['prioritas'] == 2 ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $jurusan['prioritas'] == 3 ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $jurusan['prioritas'] > 3 ? 'bg-gray-100 text-gray-800' : '' }}">
                                Rekomendasi #{{ $jurusan['prioritas'] }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
<div class="mt-6 p-4 bg-white rounded-lg border border-gray-200">
        <h5 class="font-semibold text-gray-700 mb-3 flex items-center">
            <span class="mr-2">📊</span> Basis Analisis
        </h5>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <h6 class="text-sm font-medium text-gray-600 mb-1">Top 3 Mata Pelajaran:</h6>
                <div class="space-y-1">
                    @foreach($top3Mapel as $index => $mapel)
                    <div class="flex justify-between items-center">
                        <span class="text-sm">{{ $mapel }}</span>
                        <span class="px-2 py-1 text-xs font-medium rounded 
                            {{ $index == 0 ? 'bg-green-100 text-green-800' : '' }}
                            {{ $index == 1 ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $index == 2 ? 'bg-yellow-100 text-yellow-800' : '' }}">
                            {{ $top3Nilai[$index] ?? 0 }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
            <div>
                <h6 class="text-sm font-medium text-gray-600 mb-1">Mapel Berbakat:</h6>
                <div class="flex flex-wrap gap-1">
                    @forelse($mapelBerbakat as $mapel)
                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded">✓ {{ $mapel }}</span>
                    @empty
                    <span class="text-sm text-gray-500">Tidak ada mapel dengan nilai ≥85</span>
                    @endforelse
                </div>
            </div>
        </div>
        
        <div class="mt-3 text-xs text-gray-500">
            <span class="font-medium">Algoritma:</span> Kombinasi pola mapel + bobot nilai + variasi unik per siswa
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden mb-6">
    <div class="px-6 py-4 bg-gray-50 border-b flex justify-between items-center">
        <h3 class="font-semibold text-gray-800 flex items-center">
            <span class="mr-2">📊</span> Detail Nilai Semester 5
        </h3>
        <div class="text-sm text-gray-600">
            Total: {{ count($nilaiSemester5) }} mata pelajaran
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">No</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Mata Pelajaran</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Nilai</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($nilaiSemester5 as $index => $nilai)
                @php
                    if ($nilai->nilai >= 85) {
                        $status = 'Berbakat';
                        $warna = 'text-green-600';
                        $bg = 'bg-green-100 text-green-800';
                        $ikon = '⭐';
                    } elseif ($nilai->nilai >= 70) {
                        $status = 'Cukup';
                        $warna = 'text-blue-600';
                        $bg = 'bg-blue-100 text-blue-800';
                        $ikon = '📘';
                    } else {
                        $status = 'Perlu Perhatian';
                        $warna = 'text-orange-600';
                        $bg = 'bg-orange-100 text-orange-800';
                        $ikon = '⚠️';
                    }
                    
                    $isTop3 = in_array($nilai->mata_pelajaran, array_slice($top3Mapel, 0, 3));
                    $isBerbakat = $nilai->nilai >= 85;
                @endphp
                <tr class="hover:bg-gray-50 {{ $isTop3 ? 'bg-blue-50' : '' }}">
                    <td class="px-6 py-4 text-sm text-gray-800">
                        {{ $index + 1 }}
                        @if($isTop3)
                            <span class="ml-1 text-yellow-500">🏆</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="font-medium text-gray-800">{{ $nilai->mata_pelajaran }}</div>
                        @if($isTop3)
                            <div class="text-xs text-blue-600">Top {{ array_search($nilai->mata_pelajaran, $top3Mapel) + 1 }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex items-center">
                            <span class="font-bold text-lg {{ $warna }} mr-2">{{ $nilai->nilai }}</span>
                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                <div class="h-2 rounded-full {{ str_replace('text-', 'bg-', $warna) }}" 
                                     style="width: {{ ($nilai->nilai / 100) * 100 }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $bg }}">
                            {{ $ikon }} {{ $status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        @if($isBerbakat)
                            <span class="text-green-600">Bakat utama</span>
                        @elseif($isTop3)
                            <span class="text-blue-600">Mapel unggulan</span>
                        @else
                            <span class="text-gray-500">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow p-6">
        <h4 class="font-semibold text-gray-800 mb-4">📈 Distribusi Nilai</h4>
        <div class="space-y-3">
            @php
                $kategori = [
                    'Berbakat (≥85)' => 0,
                    'Cukup (70-84)' => 0,
                    'Perlu Perhatian (<70)' => 0,
                ];
                
                foreach ($nilaiSemester5 as $nilai) {
                    if ($nilai->nilai >= 85) {
                        $kategori['Berbakat (≥85)']++;
                    } elseif ($nilai->nilai >= 70) {
                        $kategori['Cukup (70-84)']++;
                    } else {
                        $kategori['Perlu Perhatian (<70)']++;
                    }
                }
            @endphp
            
            @foreach($kategori as $label => $count)
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span>{{ $label }}</span>
                    <span class="font-medium">{{ $count }} mapel</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    @php
                        $persentase = count($nilaiSemester5) > 0 ? round(($count / count($nilaiSemester5)) * 100) : 0;
                        $warna = [
                            'Berbakat (≥85)' => 'bg-green-500',
                            'Cukup (70-84)' => 'bg-blue-500',
                            'Perlu Perhatian (<70)' => 'bg-orange-500',
                        ][$label];
                    @endphp
                    <div class="h-2 rounded-full {{ $warna }}" style="width: {{ $persentase }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
<div class="bg-white rounded-xl shadow p-6">
    <h4 class="font-semibold text-gray-800 mb-4">🎯 Pola Belajar Terdeteksi</h4>
    @php
        $pola = $polaBelajar ?? 'campuran';
        $deskripsiPola = [
            'eksakta' => 'Dominan mata pelajaran eksakta (Matematika). Cocok untuk jurusan teknik, sains, dan komputer.',
            'sosial' => 'Dominan mata pelajaran sosial (Sejarah, PKn). Cocok untuk jurusan hukum, politik, dan sosial.',
            'bahasa' => 'Dominan mata pelajaran bahasa. Cocok untuk jurusan sastra, komunikasi, dan hubungan internasional.',
            'seni' => 'Dominan mata pelajaran seni dan budaya. Cocok untuk jurusan desain, seni, dan arsitektur.',
            'campuran' => 'Kombinasi beragam mata pelajaran. Cocok untuk jurusan lintas disiplin.',
        ][$pola] ?? 'Kombinasi beragam mata pelajaran. Cocok untuk jurusan lintas disiplin.';
        
        $ikonPola = [
            'eksakta' => '🔬',
            'sosial' => '🏛️',
            'bahasa' => '📚',
            'seni' => '🎨',
            'campuran' => '🔍',
        ][$pola] ?? '🔍';
    @endphp
    
    <div class="flex items-start">
        <div class="text-3xl mr-3">{{ $ikonPola }}</div>
        <div>
            <h5 class="font-bold text-gray-700 capitalize">{{ $pola }}</h5>
            <p class="text-sm text-gray-600 mt-1">{{ $deskripsiPola }}</p>
        </div>
    </div>
    
    <div class="mt-4 pt-4 border-t border-gray-200">
        <h6 class="text-sm font-medium text-gray-600 mb-2">Pola Mapel:</h6>
        <div class="flex flex-wrap gap-2">
            @foreach($top3Mapel as $mapel)
            <span class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full">
                {{ $mapel }}
            </span>
            @endforeach
        </div>
    </div>
</div>
<div class="bg-gradient-to-r from-gold-pale to-yellow-100 rounded-xl shadow p-6 border border-yellow-200">
    <h4 class="font-semibold text-gray-800 mb-4 flex items-center">
        <span class="mr-2">💡</span> Catatan & Saran Pengembangan
    </h4>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <h5 class="text-sm font-medium text-gray-700 mb-2">Untuk Siswa:</h5>
            <ul class="text-sm text-gray-600 space-y-1">
                <li>• Pertimbangkan minat pribadi selain kemampuan akademik</li>
                <li>• Diskusikan dengan guru BK dan orang tua</li>
                <li>• Ikuti tes minat bakat lanjutan jika diperlukan</li>
                <li>• Eksplorasi jurusan melalui campus tour atau open house</li>
            </ul>
        </div>
        
        <div>
            <h5 class="text-sm font-medium text-gray-700 mb-2">Untuk Orang Tua:</h5>
            <ul class="text-sm text-gray-600 space-y-1">
                <li>• Dukung pilihan anak berdasarkan minat dan bakat</li>
                <li>• Pertimbangkan kondisi ekonomi dan prospek karir</li>
                <li>• Konsultasi dengan psikolog pendidikan jika perlu</li>
                <li>• Pantau perkembangan akademik hingga kelulusan</li>
            </ul>
        </div>
    </div>
    
    <div class="mt-4 pt-4 border-t border-yellow-300">
        <p class="text-sm text-gray-700">
            <span class="font-medium">Disclaimer:</span> Rekomendasi ini berdasarkan analisis data akademik semata. 
            Pertimbangan akhir tetap berada di tangan siswa dan orang tua/wali.
        </p>
    </div>
</div>

<div class="mt-6 flex justify-between">
    <div>
        <a href="{{ route('admin.analisis-prediktif.rekomendasi') }}" 
           class="px-5 py-3 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white font-medium rounded-lg shadow">
            📋 Lihat Semua Rekomendasi
        </a>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('admin.analisis-prediktif.index') }}" 
           class="px-5 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg">
            🔄 Analisis Siswa Lain
        </a>
        <button onclick="window.print()" 
                class="px-5 py-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-medium rounded-lg shadow">
            🖨️ Cetak Laporan
        </button>
    </div>
</div>

@push('styles')
<style>
@media print {
    .no-print {
        display: none !important;
    }
    
    body {
        background: white !important;
    }
    
    .bg-gradient-to-r, .hover\\:shadow-md, .transform {
        background: white !important;
        box-shadow: none !important;
        transform: none !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.transform');
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        }, index * 100);
    });
    
    window.addEventListener('beforeprint', function() {
        document.querySelectorAll('.no-print').forEach(el => {
            el.style.display = 'none';
        });
    });
    
    window.addEventListener('afterprint', function() {
        document.querySelectorAll('.no-print').forEach(el => {
            el.style.display = '';
        });
    });
});
</script>
@endpush
@endsection