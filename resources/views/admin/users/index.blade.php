@extends('layouts.app')

@section('title', 'Manajemen Pengguna - InSchool')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">👥 Manajemen Data Guru</h1>
        <p class="text-gray-600">Kelola data Guru yang dapat mengakses sistem InSchool</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow transition flex items-center">
        <span class="mr-2">➕</span> Tambah Guru Baru
    </a>
</div>

@if(session('success'))
<div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">NUPTK</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Nama Lengkap</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Wali Kelas</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-mono text-gray-800">{{ $user->nuptk }}</td>
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $user->nama }}</td>
                    <td class="px-6 py-4">
                        @if($user->wali_kelas)
                        <span class="px-3 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                            Kelas {{ $user->wali_kelas }}
                        </span>
                        @else
                        <span class="text-gray-400 text-sm">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm space-x-3">
                        <a href="{{ route('admin.users.edit', $user) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">✏️ Edit</a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus data guru ini?');">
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
                        <p class="text-lg">Belum ada data Guru.</p>
                        <p class="text-sm mt-1">Mulai dengan menambahkan data Guru pertama.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection