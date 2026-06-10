@extends('layouts.app')

@section('title', 'Daftar Rekomendasi Jurusan')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-start flex-col md:flex-row gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">📋 Daftar Rekomendasi Jurusan</h1>
            <p class="text-gray-600">Semua rekomendasi jurusan yang sudah dianalisis</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.analisis-prediktif.index') }}" 
               class="px-5 py-3 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-medium rounded-lg shadow">
                🎓 Analisis Baru
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-6 mb-6">
    <form method="GET" action="{{ route('admin.analisis-prediktif.rekomendasi') }}">
        <div class="flex gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ $search }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold-pale outline-none"
                    placeholder="Cari nama siswa atau NIS...">
            </div>
            <div>
                <button type="submit" class="px-6 py-3 bg-gold-pale hover:bg-yellow-100 text-gray-800 font-medium rounded-lg shadow">
                    🔍 Cari
                </button>
                <a href="{{ route('admin.analisis-prediktif.rekomendasi') }}" 
                   class="px-6 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg ml-2">
                    🔄 Reset
                </a>
            </div>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-blue-500">
        <div class="text-sm text-gray-500">Total Rekomendasi</div>
        <div class="text-2xl font-bold text-gray-800">{{ $rekomendasi->total() }}</div>
        <div class="text-xs text-gray-500">Siswa</div>
    </div>
    
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-green-500">
        <div class="text-sm text-gray-500">Jurusan Populer #1</div>
        <div class="text-lg font-bold text-gray-800">
            @php
                $allJurusan = [];
                foreach ($rekomendasi as $r) {
                    if ($r->jurusan_1) $allJurusan[] = $r->jurusan_1;
                    if ($r->jurusan_2) $allJurusan[] = $r->jurusan_2;
                    if ($r->jurusan_3) $allJurusan[] = $r->jurusan_3;
                    if ($r->jurusan_4) $allJurusan[] = $r->jurusan_4;
                    if ($r->jurusan_5) $allJurusan[] = $r->jurusan_5;
                }
                $counts = array_count_values($allJurusan);
                arsort($counts);
                $topJurusan = empty($counts) ? '-' : array_key_first($counts);
            @endphp
            {{ $topJurusan }}
        </div>
        <div class="text-xs text-gray-500">Paling sering direkomendasikan</div>
    </div>
    
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-yellow-500">
        <div class="text-sm text-gray-500">Rata-rata Rekomendasi</div>
        <div class="text-2xl font-bold text-gray-800">
            @php
                $totalJurusan = count($allJurusan);
                $totalSiswa = $rekomendasi->total();
                $rata = $totalSiswa > 0 ? round($totalJurusan / $totalSiswa, 1) : 0;
            @endphp
            {{ $rata }}
        </div>
        <div class="text-xs text-gray-500">Jurusan per siswa</div>
    </div>
    
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-purple-500">
        <div class="text-sm text-gray-500">Terakhir Update</div>
        <div class="text-lg font-bold text-gray-800">
            @php
                $terakhir = $rekomendasi->first();
                $tanggal = $terakhir ? $terakhir->updated_at->format('d/m/Y') : '-';
            @endphp
            {{ $tanggal }}
        </div>
        <div class="text-xs text-gray-500">Rekomendasi terbaru</div>
    </div>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">No</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Siswa</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Rekomendasi Jurusan</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Tanggal</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($rekomendasi as $index => $r)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-800">
                        {{ ($rekomendasi->currentPage() - 1) * $rekomendasi->perPage() + $index + 1 }}
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="font-medium text-gray-800">{{ $r->siswa->nama }}</div>
                        <div class="text-xs text-gray-500">
                            NIS: {{ $r->siswa->nis }} | Kelas: {{ $r->siswa->kelas }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="space-y-1">
                            @if($r->jurusan_1)
                            <div class="flex items-center">
                                <span class="w-6 h-6 bg-green-100 text-green-800 rounded-full text-xs flex items-center justify-center mr-2">1</span>
                                <span class="font-medium">{{ $r->jurusan_1 }}</span>
                            </div>
                            @endif
                            
                            @if($r->jurusan_2)
                            <div class="flex items-center">
                                <span class="w-6 h-6 bg-blue-100 text-blue-800 rounded-full text-xs flex items-center justify-center mr-2">2</span>
                                <span>{{ $r->jurusan_2 }}</span>
                            </div>
                            @endif
                            
                            @if($r->jurusan_3)
                            <div class="flex items-center">
                                <span class="w-6 h-6 bg-yellow-100 text-yellow-800 rounded-full text-xs flex items-center justify-center mr-2">3</span>
                                <span>{{ $r->jurusan_3 }}</span>
                            </div>
                            @endif
                            
                            @if($r->jurusan_4 || $r->jurusan_5)
                            <div class="text-xs text-gray-500 mt-1">
                                + {{ ($r->jurusan_4 ? 1 : 0) + ($r->jurusan_5 ? 1 : 0) }} rekomendasi lainnya
                            </div>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-800">
                        {{ $r->updated_at->format('d/m/Y') }}
                        <div class="text-xs text-gray-500">
                            {{ $r->updated_at->format('H:i') }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.analisis-prediktif.analisis', $r->siswa) }}" 
                               class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded">
                                🔍 Lihat Detail
                            </a>
                            <form action="{{ route('admin.analisis-prediktif.destroy', $r) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded"
                                        onclick="return confirm('Hapus rekomendasi untuk {{ $r->siswa->nama }}?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-4xl mb-2">📭</div>
                        <p class="text-lg">Belum ada rekomendasi jurusan.</p>
                        <p class="text-sm mt-1">Mulai dengan menganalisis siswa kelas XII.</p>
                        <a href="{{ route('admin.analisis-prediktif.index') }}" 
                           class="inline-block mt-4 px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-medium rounded-lg shadow">
                            🎓 Analisis Sekarang
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($rekomendasi->hasPages())
    <div class="border-t px-6 py-4">
        {{ $rekomendasi->withQueryString()->links() }}
    </div>
    @endif
</div>

@if($rekomendasi->isNotEmpty())
<div class="mt-6 bg-white rounded-xl shadow p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">📊 Jurusan Paling Populer</h3>
    
    @php
        $jurusanCounts = [];
        foreach ($rekomendasi as $r) {
            $jurusanList = array_filter([$r->jurusan_1, $r->jurusan_2, $r->jurusan_3, $r->jurusan_4, $r->jurusan_5]);
            foreach ($jurusanList as $jurusan) {
                $jurusanCounts[$jurusan] = ($jurusanCounts[$jurusan] ?? 0) + 1;
            }
        }
        arsort($jurusanCounts);
        $top5Jurusan = array_slice($jurusanCounts, 0, 5, true);
    @endphp
    
    <div class="space-y-3">
        @foreach($top5Jurusan as $jurusan => $count)
        @php
            $persentase = round(($count / $rekomendasi->total()) * 100);
            $warna = [
                'Matematika' => 'bg-blue-500',
                'Teknik Informatika' => 'bg-purple-500',
                'Ekonomi' => 'bg-green-500',
                'Hukum' => 'bg-red-500',
                'Kedokteran' => 'bg-yellow-500',
                'Teknik Sipil' => 'bg-indigo-500',
                'Sastra Inggris' => 'bg-pink-500',
                'Psikologi' => 'bg-teal-500',
                'Manajemen' => 'bg-orange-500',
                'Akuntansi' => 'bg-cyan-500',
            ][$jurusan] ?? 'bg-gray-500';
        @endphp
        <div>
            <div class="flex justify-between text-sm mb-1">
                <span class="font-medium">{{ $jurusan }}</span>
                <span class="text-gray-600">{{ $count }} siswa ({{ $persentase }}%)</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="h-2 rounded-full {{ $warna }}" style="width: {{ $persentase }}%"></div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="mt-4 text-xs text-gray-500">
        * Berdasarkan {{ $rekomendasi->total() }} siswa yang sudah dianalisis
    </div>
</div>
@endif

<div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-6">
    <h4 class="font-semibold text-blue-800 mb-2">ℹ️ Informasi Penggunaan</h4>
    <ul class="text-sm text-blue-700 space-y-1">
        <li>• <strong>Lihat Detail:</strong> Klik untuk melihat analisis lengkap dan dasar rekomendasi</li>
        <li>• <strong>Hapus:</strong> Menghapus rekomendasi namun tidak mempengaruhi data nilai siswa</li>
        <li>• <strong>Analisis Ulang:</strong> Analisis dapat diulang jika ada perubahan data nilai</li>
        <li>• <strong>Export Data:</strong> (Fitur coming soon) Ekspor ke PDF/Excel untuk laporan</li>
    </ul>
</div>
@endsection