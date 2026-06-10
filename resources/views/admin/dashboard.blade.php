@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard Administrator</h1>
    <p class="text-gray-600">Selamat datang kembali, <span class="font-semibold text-blue-600">{{ auth()->user()->nama }}</span>. Berikut ringkasan sistem hari ini.</p>
</div>

<h2 class="text-xl font-bold text-gray-800 mb-6">Menu Navigasi Utama</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <a href="{{ route('admin.users.index') }}" class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-300 transition-all duration-300">
        <div class="flex items-center mb-4">
            <div class="p-3 rounded-lg bg-blue-500 text-white group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <h3 class="ml-4 font-bold text-lg text-gray-800">Manajemen Pengguna</h3>
        </div>
        <p class="text-gray-600 text-sm">Tambah, edit, dan kelola akun wali kelas serta akses sistem.</p>
        <div class="mt-4 flex items-center text-blue-600 font-semibold text-sm">
            Buka Menu <span class="ml-2 group-hover:translate-x-2 transition-transform">→</span>
        </div>
    </a>

    <a href="{{ route('admin.siswas.index') }}" class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-green-300 transition-all duration-300">
        <div class="flex items-center mb-4">
            <div class="p-3 rounded-lg bg-green-500 text-white group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <h3 class="ml-4 font-bold text-lg text-gray-800">Manajemen Siswa</h3>
        </div>
        <p class="text-gray-600 text-sm">Pusat data akademik siswa dan manajemen kelas.</p>
        <div class="mt-4 flex items-center text-green-600 font-semibold text-sm">
            Buka Menu <span class="ml-2 group-hover:translate-x-2 transition-transform">→</span>
        </div>
    </a>

    <a href="{{ route('admin.nilais.index') }}" class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-yellow-300 transition-all duration-300">
        <div class="flex items-center mb-4">
            <div class="p-3 rounded-lg bg-yellow-500 text-white group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <h3 class="ml-4 font-bold text-lg text-gray-800">Manajemen Nilai</h3>
        </div>
        <p class="text-gray-600 text-sm">Penginputan nilai siswa, riwayat semester dan editing nilai.</p>
        <div class="mt-4 flex items-center text-yellow-600 font-semibold text-sm">
            Buka Menu <span class="ml-2 group-hover:translate-x-2 transition-transform">→</span>
        </div>
    </a>

    <a href="{{ route('admin.analisis-prediktif.index') }}" class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-purple-300 transition-all duration-300">
        <div class="flex items-center mb-4">
            <div class="p-3 rounded-lg bg-purple-500 text-white group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
            </div>
            <h3 class="ml-4 font-bold text-lg text-gray-800">Analisis Prediktif</h3>
        </div>
        <p class="text-gray-600 text-sm">Sistem cerdas untuk merekomendasikan jurusan kuliah berdasarkan bakat siswa.</p>
        <div class="mt-4 flex items-center text-purple-600 font-semibold text-sm">
            Buka Menu <span class="ml-2 group-hover:translate-x-2 transition-transform">→</span>
        </div>
    </a>

    <a href="{{ route('admin.monitoring.index') }}" class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-amber-300 transition-all duration-300">
        <div class="flex items-center mb-4">
            <div class="p-3 rounded-lg bg-amber-500 text-white group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            </div>
            <h3 class="ml-4 font-bold text-lg text-gray-800">Monitoring Metode</h3>
        </div>
        <p class="text-gray-600 text-sm">Pantau hasil evaluasi mandiri guru terhadap metode pembelajaran kelas.</p>
        <div class="mt-4 flex items-center text-amber-600 font-semibold text-sm">
            Buka Menu <span class="ml-2 group-hover:translate-x-2 transition-transform">→</span>
        </div>
    </a>
</div>
@endsection