@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">👨‍🏫 Dashboard Guru</h1>
    <p class="text-gray-600">Halo, <span class="font-semibold">{{ auth()->user()->nama }}</span> - Wali Kelas <span class="font-bold text-blue-600">{{ auth()->user()->wali_kelas }}</span></p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-xl shadow border border-amber-200">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-amber-100 text-amber-600 mr-4">🔍</div>
            <div>
                <h3 class="font-bold text-lg text-gray-800">Observasi Minat & Bakat</h3>
                <p class="text-gray-600 text-sm">Analisis bakat siswa berdasarkan nilai</p>
            </div>
        </div>
    </div>
    <div class="bg-white p-6 rounded-xl shadow border border-teal-200">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-teal-100 text-teal-600 mr-4">📋</div>
            <div>
                <h3 class="font-bold text-lg text-gray-800">Observasi Metode Pembelajaran</h3>
                <p class="text-gray-600 text-sm">Isi kuisioner evaluasi metode</p>
            </div>
        </div>
    </div>
</div>
@endsection