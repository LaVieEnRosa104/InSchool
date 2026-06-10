@extends('layouts.app')

@section('title', 'Riwayat Semester Siswa')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">📅 Riwayat Semester Siswa</h1>
        <p class="text-gray-600">
            <span class="font-semibold">{{ $siswa->nama }}</span> 
            | NIS: {{ $siswa->nis }} 
            | Kelas: {{ $siswa->kelas }} Saat Ini
        </p>
        <div class="mt-2 flex items-center space-x-4">
            <div class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">
                Total Semester: {{ $semesterCount }}
            </div>
            <div class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full">
                Terisi: {{ $semesterSelesai }} semester
            </div>
            <div class="px-3 py-1 bg-purple-100 text-purple-800 text-sm rounded-full">
                Progress: {{ round(($semesterSelesai/$semesterCount)*100) }}%
            </div>
        </div>
    </div>
    <div class="space-x-4">
        <a href="{{ route('admin.nilais.index') }}" class="px-5 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition">
            ⬅️ Kembali ke Daftar Siswa
        </a>
        <a href="{{ route('admin.nilais.create', $siswa) }}" class="px-5 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg shadow transition">
            ➕ Tambah Nilai
        </a>
    </div>
</div>

@if(session('success'))
<div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
    {{ session('success') }}
</div>
@endif

<!-- Informasi Riwayat Kelas -->
<div class="bg-white rounded-xl shadow p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">📚 Riwayat Kelas</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @php
            $riwayatKelas = [
                ['kelas' => 'X', 'semester' => '1-2', 'tahun' => '2022/2023', 'warna' => 'blue'],
                ['kelas' => 'XI', 'semester' => '3-4', 'tahun' => '2023/2024', 'warna' => 'green'],
                ['kelas' => 'XII', 'semester' => '5-6', 'tahun' => '2024/2025', 'warna' => 'purple'],
            ];
        @endphp
        
        @foreach($riwayatKelas as $riwayat)
        <div class="border rounded-lg p-4 {{ $siswa->kelas == $riwayat['kelas'] ? 'border-' . $riwayat['warna'] . '-300 bg-' . $riwayat['warna'] . '-50' : 'border-gray-200' }}">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-full bg-{{ $riwayat['warna'] }}-100 text-{{ $riwayat['warna'] }}-600 flex items-center justify-center mr-3">
                    {{ $riwayat['kelas'] }}
                </div>
                <div>
                    <h4 class="font-medium text-gray-800">Kelas {{ $riwayat['kelas'] }}</h4>
                    <p class="text-sm text-gray-600">Semester {{ $riwayat['semester'] }}</p>
                    <p class="text-xs text-gray-500">{{ $riwayat['tahun'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Tabel Daftar Semester -->
<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">No</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Tahun Ajaran</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Semester</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Kelas</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Jumlah Mapel</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @php
                    $semesterMapping = [
                        ['tahun' => '2022/2023', 'semester' => 'Ganjil', 'kelas' => 'X', 'tingkat' => 1],
                        ['tahun' => '2022/2023', 'semester' => 'Genap', 'kelas' => 'X', 'tingkat' => 2],
                        ['tahun' => '2023/2024', 'semester' => 'Ganjil', 'kelas' => 'XI', 'tingkat' => 3],
                        ['tahun' => '2023/2024', 'semester' => 'Genap', 'kelas' => 'XI', 'tingkat' => 4],
                        ['tahun' => '2024/2025', 'semester' => 'Ganjil', 'kelas' => 'XII', 'tingkat' => 5],
                        ['tahun' => '2024/2025', 'semester' => 'Genap', 'kelas' => 'XII', 'tingkat' => 6],
                    ];
                @endphp
                
                @for($i = 0; $i < $semesterCount; $i++)
                    @php
                        $semesterData = $semesterMapping[$i];
                        $isSemesterAda = $semesters->contains(function($item) use ($semesterData) {
                            return $item->tahun_ajaran == $semesterData['tahun'] && 
                                   $item->semester == $semesterData['semester'];
                        });
                        
                        if ($isSemesterAda) {
                            $count = $siswa->nilais()
                                ->where('tahun_ajaran', $semesterData['tahun'])
                                ->where('semester', $semesterData['semester'])
                                ->count();
                        } else {
                            $count = 0;
                        }
                    @endphp
                    
                    <tr class="hover:bg-gray-50 {{ !$isSemesterAda ? 'bg-gray-50' : '' }}">
                        <td class="px-6 py-4 text-sm text-gray-800">
                            <span class="font-mono">{{ $i + 1 }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $semesterData['tahun'] }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 text-xs font-medium rounded-full 
                                {{ $semesterData['semester'] == 'Ganjil' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                {{ $semesterData['semester'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 text-xs font-medium rounded-full 
                                {{ $semesterData['kelas'] == 'X' ? 'bg-blue-100 text-blue-800' : 
                                   ($semesterData['kelas'] == 'XI' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800') }}">
                                Kelas {{ $semesterData['kelas'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($isSemesterAda)
                                <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                    ✅ Data Tersedia
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">
                                    ⏳ Belum Diisi
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800">
                            {{ $count }} mapel
                        </td>
                        <td class="px-6 py-4 text-sm">
    @if($isSemesterAda)
        {{-- Perbaikan: pastikan semua bracket dan parentheses tertutup dengan benar --}}
        <a href="{{ route('admin.nilais.semester.show', [
    'siswa' => $siswa->id,
    'tahunAjaran' => str_replace('/', '-', $semesterData['tahun']),
    'semester' => $semesterData['semester']
]) }}"
   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition inline-block">
    👁️ Lihat Nilai
</a>

    @else
        {{-- Baris 155-156 juga perlu diperiksa --}}
        <a href="{{ route('admin.nilais.create', $siswa) }}?tahun={{ $semesterData['tahun'] }}&semester={{ $semesterData['semester'] }}"
           class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white font-medium rounded-lg transition inline-block">
            ➕ Isi Nilai
        </a>
    @endif
</td>
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>

<!-- Legenda -->
<div class="mt-6 p-4 bg-gray-50 rounded-lg">
    <h4 class="font-medium text-gray-700 mb-2">📝 Keterangan:</h4>
    <div class="flex flex-wrap gap-4">
        <div class="flex items-center">
            <div class="w-3 h-3 bg-blue-100 border border-blue-300 rounded mr-2"></div>
            <span class="text-sm text-gray-600">Semester Ganjil</span>
        </div>
        <div class="flex items-center">
            <div class="w-3 h-3 bg-green-100 border border-green-300 rounded mr-2"></div>
            <span class="text-sm text-gray-600">Semester Genap</span>
        </div>
        <div class="flex items-center">
            <div class="w-3 h-3 bg-gray-100 border border-gray-300 rounded mr-2"></div>
            <span class="text-sm text-gray-600">Belum Ada Data</span>
        </div>
    </div>
</div>
@endsection