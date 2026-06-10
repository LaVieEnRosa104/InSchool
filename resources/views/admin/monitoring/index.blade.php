@extends('layouts.app')

@section('title', 'Monitoring Observasi Metode')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">📊 Monitoring Observasi Metode</h1>
    <p class="text-gray-600">Lihat hasil kuesioner metode pembelajaran dari guru</p>
</div>

<div class="bg-white rounded-xl shadow p-6 mb-6">
    <form method="GET" action="{{ route('admin.monitoring.index') }}">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Guru/Mapel</label>
                <input type="text" name="search" value="{{ $search }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold-pale outline-none"
                    placeholder="Nama guru atau mata pelajaran...">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filter Kelas</label>
                <select name="kelas"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold-pale outline-none">
                    <option value="">Semua Kelas</option>
                    <option value="X" {{ $kelas == 'X' ? 'selected' : '' }}>Kelas X</option>
                    <option value="XI" {{ $kelas == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                    <option value="XII" {{ $kelas == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                </select>
            </div>
            
            <div class="flex items-end space-x-3">
                <button type="submit" class="px-6 py-3 bg-gold-pale hover:bg-yellow-100 text-gray-800 font-medium rounded-lg shadow">
                    🔍 Cari
                </button>
                <a href="{{ route('admin.monitoring.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg">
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
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">No</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Guru</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Tanggal</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Kelas & Mapel</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Total Skor</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($kuisioners as $index => $k)
                @php
                    $keterangan = $k->getKeterangan();
                    $warnaStatus = [
                        'Sangat Baik' => 'bg-green-100 text-green-800',
                        'Baik' => 'bg-blue-100 text-blue-800',
                        'Cukup' => 'bg-yellow-100 text-yellow-800',
                        'Buruk' => 'bg-orange-100 text-orange-800',
                        'Sangat Buruk' => 'bg-red-100 text-red-800',
                    ][$keterangan['status']] ?? 'bg-gray-100 text-gray-800';
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-800">{{ ($kuisioners->currentPage() - 1) * $kuisioners->perPage() + $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm">
                        <div class="font-medium text-gray-800">{{ $k->user->nama }}</div>
                        <div class="text-xs text-gray-500">NUPTK: {{ $k->user->nuptk }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-800">
                        {{ $k->tanggal->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="font-medium">Kelas {{ $k->kelas }}</div>
                        <div class="text-gray-600">{{ $k->mata_pelajaran }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="font-bold text-lg {{ $keterangan['warna'] == 'green' ? 'text-green-600' : '' }}
                            {{ $keterangan['warna'] == 'blue' ? 'text-blue-600' : '' }}
                            {{ $keterangan['warna'] == 'yellow' ? 'text-yellow-600' : '' }}
                            {{ $keterangan['warna'] == 'orange' ? 'text-orange-600' : '' }}
                            {{ $keterangan['warna'] == 'red' ? 'text-red-600' : '' }}">
                            {{ $k->total_skor }}/100
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $warnaStatus }}">
                            {{ $keterangan['status'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.monitoring.show', $k) }}" 
                               class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded">
                                Lihat Detail
                            </a>
                            <form action="{{ route('admin.monitoring.destroy', $k) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded"
                                        onclick="return confirm('Hapus data ini?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-4xl mb-2">📭</div>
                        <p class="text-lg">Belum ada data kuesioner.</p>
                        <p class="text-sm mt-1">Guru belum mengirim kuesioner.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($kuisioners->hasPages())
    <div class="border-t px-6 py-4">
        {{ $kuisioners->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection