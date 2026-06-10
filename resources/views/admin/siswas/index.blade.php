@extends('layouts.app')

@section('title', 'Manajemen Siswa')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">📚 Manajemen Data Siswa</h1>
        <p class="text-gray-600">Kelola data siswa untuk observasi minat dan bakat</p>
    </div>
    <a href="{{ route('admin.siswas.create') }}" class="px-5 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg shadow transition flex items-center">
        <span class="mr-2">➕</span> Tambah Siswa Baru
    </a>
</div>

<!-- Pencarian & Filter -->
<div class="bg-white rounded-xl shadow p-6 mb-6">
    <form method="GET" action="{{ route('admin.siswas.index') }}">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Search Input -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Nama/NIS</label>
                <input type="text" name="search" value="{{ $search }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                    placeholder="Ketik nama atau NIS siswa...">
            </div>
            <!-- Filter Kelas -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filter Kelas</label>
                <select name="kelas"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                    <option value="">Semua Kelas</option>
                    <option value="X" {{ $kelas == 'X' ? 'selected' : '' }}>Kelas X</option>
                    <option value="XI" {{ $kelas == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                    <option value="XII" {{ $kelas == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                </select>
            </div>
            <!-- Tombol Aksi -->
            <div class="flex items-end space-x-3">
                <button type="submit" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg shadow transition">
                    🔍 Terapkan Filter
                </button>
                <a href="{{ route('admin.siswas.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition">
                    🔄 Reset
                </a>
            </div>
        </div>
    </form>
</div>

@if(session('success'))
<div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
    {{ session('success') }}
</div>
@endif

<!-- Tabel Data -->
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
                <tr class="hover:bg-gray-50">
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
                    <td class="px-6 py-4 text-sm space-x-3">
                        <a href="{{ route('admin.siswas.edit', $siswa) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">✏️ Edit</a>
                        <form action="{{ route('admin.siswas.destroy', $siswa) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus data ini?');">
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
                        <p class="text-lg">Belum ada data siswa.</p>
                        <p class="text-sm mt-1">Mulai dengan menambahkan data siswa pertama.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
    @if($siswas->hasPages())
    <div class="border-t px-6 py-4">
        {{ $siswas->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection