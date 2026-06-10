@extends('layouts.app')

@section('title', 'Observasi Minat & Bakat - ' . $siswa->nama)

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">🎯 Observasi Minat & Bakat</h1>
            <p class="text-gray-600">
                <span class="font-semibold">{{ $siswa->nama }}</span>
                | NIS: {{ $siswa->nis }}
                | Kelas: {{ $siswa->kelas }}
            </p>
        </div>
        <a href="{{ route('guru.observasi-minat-bakat.index') }}" 
           class="px-5 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition">
            ⬅️ Kembali ke Daftar Siswa
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">📅 Pilih Data Nilai untuk Dianalisis</h3>
    
    <form action="{{ route('guru.observasi-minat-bakat.analisis', $siswa) }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Ajaran</label>
                <select name="tahun_ajaran" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition observasi-select">
                    <option value="">-- Pilih Tahun Ajaran --</option>
                    @foreach($semesters->pluck('tahun_ajaran')->unique() as $tahun)
                        <option value="{{ $tahun }}">{{ $tahun }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                <select name="semester" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition observasi-select">
                    <option value="">-- Pilih Semester --</option>
                    <option value="Ganjil">Ganjil</option>
                    <option value="Genap">Genap</option>
                </select>
            </div>
        </div>
        
        <div class="mt-8">
            <button type="submit" 
                    class="px-6 py-4 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold rounded-lg shadow transition w-full md:w-auto md:px-10">
                🚀 Mulai Analisis
            </button>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h3 class="font-semibold text-gray-800">📚 Data Semester Tersedia</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">No</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Tahun Ajaran</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Semester</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Jumlah Mapel</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($semesters as $index => $semester)
                @php
                    $count = $siswa->nilais()
                        ->where('tahun_ajaran', $semester->tahun_ajaran)
                        ->where('semester', $semester->semester)
                        ->count();
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $semester->tahun_ajaran }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 text-xs font-medium rounded-full
                            {{ $semester->semester == 'Ganjil' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                            {{ $semester->semester }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $count }} mata pelajaran</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-4xl mb-2">📭</div>
                        <p class="text-lg">Belum ada data nilai untuk siswa ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animasi untuk select
    const selects = document.querySelectorAll('.observasi-select');
    selects.forEach(select => {
        select.addEventListener('focus', function() {
            this.parentElement.classList.add('ring-2', 'ring-blue-200');
        });
        select.addEventListener('blur', function() {
            this.parentElement.classList.remove('ring-2', 'ring-blue-200');
        });
    });
});
</script>
@endpush
@endsection