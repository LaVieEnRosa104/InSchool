@extends('layouts.app')

@section('title', 'Detail Kuesioner - ' . $kuisioner->user->nama)

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-start flex-col md:flex-row gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">📋 Detail Kuesioner Observasi</h1>
            <p class="text-gray-600">
                <span class="font-semibold">{{ $kuisioner->user->nama }}</span>
                | {{ $kuisioner->tanggal->format('d F Y') }}
            </p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.monitoring.index') }}" 
               class="px-5 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg">
                ⬅️ Kembali ke Daftar
            </a>
        </div>
    </div>
</div>

<!-- Ringkasan -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-4">
        <div class="text-sm text-gray-500">Guru Pengisi</div>
        <div class="text-lg font-bold text-gray-800">{{ $kuisioner->user->nama }}</div>
        <div class="text-xs text-gray-500">NUPTK: {{ $kuisioner->user->nuptk }}</div>
    </div>
    
    <div class="bg-white rounded-xl shadow p-4">
        <div class="text-sm text-gray-500">Kelas & Mata Pelajaran</div>
        <div class="text-lg font-bold text-gray-800">Kelas {{ $kuisioner->kelas }}</div>
        <div class="text-gray-600">{{ $kuisioner->mata_pelajaran }}</div>
    </div>
    
    <div class="bg-white rounded-xl shadow p-4">
        <div class="text-sm text-gray-500">Hasil Evaluasi</div>
        <div class="text-2xl font-bold {{ $keterangan['warna'] == 'green' ? 'text-green-600' : '' }}
            {{ $keterangan['warna'] == 'blue' ? 'text-blue-600' : '' }}
            {{ $keterangan['warna'] == 'yellow' ? 'text-yellow-600' : '' }}
            {{ $keterangan['warna'] == 'orange' ? 'text-orange-600' : '' }}
            {{ $keterangan['warna'] == 'red' ? 'text-red-600' : '' }}">
            {{ $kuisioner->total_skor }}/100
        </div>
        <div class="text-sm {{ $keterangan['warna'] == 'green' ? 'text-green-700' : '' }}
            {{ $keterangan['warna'] == 'blue' ? 'text-blue-700' : '' }}
            {{ $keterangan['warna'] == 'yellow' ? 'text-yellow-700' : '' }}
            {{ $keterangan['warna'] == 'orange' ? 'text-orange-700' : '' }}
            {{ $keterangan['warna'] == 'red' ? 'text-red-700' : '' }}">
            {{ $keterangan['status'] }}
        </div>
    </div>
</div>

<!-- Detail Jawaban -->
<div class="bg-white rounded-xl shadow overflow-hidden mb-6">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h3 class="font-semibold text-gray-800">📝 20 Jawaban Kuesioner</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">No</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Pertanyaan</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Jawaban</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Skor</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @for($i = 1; $i <= 20; $i++)
                @php
                    $field = 'q' . $i;
                    $skor = $kuisioner->$field;
                    $warnaSkor = $skor >= 5 ? 'text-green-600' : 
                                ($skor >= 4 ? 'text-blue-600' : 
                                ($skor >= 3 ? 'text-yellow-600' : 
                                ($skor >= 2 ? 'text-orange-600' : 'text-red-600')));
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-800 font-mono">{{ $i }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $pertanyaan[$i] }}</td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex">
                            @for($j = 1; $j <= 5; $j++)
                                <div class="w-8 h-8 border rounded flex items-center justify-center text-sm mr-1
                                    {{ $j <= $skor ? 
                                        ($skor >= 5 ? 'bg-green-100 border-green-300 text-green-800' : 
                                         ($skor >= 4 ? 'bg-blue-100 border-blue-300 text-blue-800' : 
                                          ($skor >= 3 ? 'bg-yellow-100 border-yellow-300 text-yellow-800' : 
                                           ($skor >= 2 ? 'bg-orange-100 border-orange-300 text-orange-800' : 
                                            'bg-red-100 border-red-300 text-red-800')))) : 
                                        'bg-gray-100 border-gray-300 text-gray-400' }}">
                                    {{ $j }}
                                </div>
                            @endfor
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="font-bold text-lg {{ $warnaSkor }}">{{ $skor }}</span>/5
                    </td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>

<!-- Grafik Skor -->
<div class="bg-white rounded-xl shadow p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">📊 Distribusi Skor Pertanyaan</h3>
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        @php
            $skorCounts = [];
            for ($i = 1; $i <= 5; $i++) {
                $skorCounts[$i] = 0;
            }
            
            for ($i = 1; $i <= 20; $i++) {
                $field = 'q' . $i;
                $skor = $kuisioner->$field;
                $skorCounts[$skor]++;
            }
        @endphp
        
        @for($i = 1; $i <= 5; $i++)
        <div class="text-center">
            <div class="text-2xl font-bold 
                {{ $i == 5 ? 'text-green-600' : '' }}
                {{ $i == 4 ? 'text-blue-600' : '' }}
                {{ $i == 3 ? 'text-yellow-600' : '' }}
                {{ $i == 2 ? 'text-orange-600' : '' }}
                {{ $i == 1 ? 'text-red-600' : '' }}">
                {{ $skorCounts[$i] }}
            </div>
            <div class="text-sm text-gray-600">Skor {{ $i }}</div>
        </div>
        @endfor
    </div>
</div>
@endsection