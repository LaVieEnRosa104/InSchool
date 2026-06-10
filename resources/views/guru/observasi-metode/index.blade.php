@extends('layouts.app')

@section('title', 'Observasi Metode Pembelajaran')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">📋 Observasi Metode Pembelajaran</h1>
    <p class="text-gray-600">Isi kuesioner evaluasi metode pembelajaran (20 pertanyaan)</p>
</div>

@if(session('success'))
<div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
    ✅ {{ session('success') }}
</div>
@endif

<form action="{{ route('guru.observasi-metode.store') }}" method="POST">
    @csrf
    
    <!-- Informasi Dasar -->
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">📋 Informasi Kuesioner</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal *</label>
                <input type="date" name="tanggal" required 
                       value="{{ date('Y-m-d') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold-pale outline-none">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kelas *</label>
                <select name="kelas" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold-pale outline-none">
                    <option value="X" {{ $guru->wali_kelas == 'X' ? 'selected' : '' }}>Kelas X</option>
                    <option value="XI" {{ $guru->wali_kelas == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                    <option value="XII" {{ $guru->wali_kelas == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Mata Pelajaran *</label>
                <input type="text" name="mata_pelajaran" required 
                       placeholder="Contoh: Matematika"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold-pale outline-none">
            </div>
        </div>
    </div>
    
    <!-- Kuesioner 20 Pertanyaan -->
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-6">📝 20 Pertanyaan Evaluasi</h3>
        
        <div class="space-y-6">
            @for($i = 1; $i <= 20; $i++)
            <div id="card" class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                <div class="flex justify-between items-start mb-3">
                    <p class="text-gray-700">
                        <span class="font-bold">Q{{ $i }}:</span> 
                        {{ $pertanyaan[$i] }}
                    </p>
                    <span class="text-xs text-gray-500">Skor: <span id="score{{ $i }}">0</span>/5</span>
                </div>
                
                <div class="flex flex-wrap gap-2">
                    @for($j = 1; $j <= 5; $j++)
                    <label class="inline-flex items-center">
                        <input type="radio" name="q{{ $i }}" value="{{ $j }}" 
                               class="hidden" 
                               onclick="document.getElementById('score{{ $i }}').textContent = this.value">
                        <div id="tombol-kusioner" class="w-10 h-10 border border-gray-300 rounded-lg flex items-center justify-center cursor-pointer hover:bg-gray-200 radio-btn" 
                             data-for="q{{ $i }}"
                             data-value="{{ $j }}">
                            {{ $j }}
                        </div>
                    </label>
                    @endfor
                    
                    <div class="ml-4 flex-1 text-xs text-gray-500">
                        <div class="flex justify-between">
                            <span>Sangat Buruk</span>
                            <span>Sangat Baik</span>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
    
    <!-- Preview Total Skor -->
    <div class="bg-gradient-to-r from-gold-pale to-yellow-100 rounded-xl shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">📊 Total Skor</h3>
        <div class="text-center">
            <div class="text-4xl font-bold text-gray-800 mb-2" id="totalSkor">0</div>
            <div class="text-gray-600">dari 100 poin maksimal</div>
            <div class="mt-2 text-sm" id="keterangan">-</div>
        </div>
    </div>
    
    <!-- Tombol Submit -->
    <div class="text-center">
        <button type="submit" 
                class="px-8 py-4 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold rounded-lg shadow transition text-lg">
            📤 Kirim Kuesioner ke Admin
        </button>
        <p class="text-sm text-gray-500 mt-2">Data akan dikirim ke admin untuk monitoring</p>
    </div>
</form>

<script>
    // Style radio buttons

    
    
    const radioBtns = document.querySelectorAll('.radio-btn');
    radioBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const name = this.getAttribute('data-for');
            const value = this.getAttribute('data-value');
            
            // Uncheck all in group
            document.querySelectorAll(`[data-for="${name}"]`).forEach(b => {
                b.classList.remove('bg-blue-500', 'text-white');
                b.classList.add('border-gray-300');
            });
            
            // Check this one
            this.classList.add('bg-blue-500', 'text-white');
            this.classList.remove('border-gray-300');
            
            // Update hidden radio
            document.querySelector(`input[name="${name}"][value="${value}"]`).checked = true;
            
            // Update total skor
            updateTotalSkor();
        });
    });
    
    function updateTotalSkor() {
        let total = 0;
        let answered = 0;
        
        for (let i = 1; i <= 20; i++) {
            const radio = document.querySelector(`input[name="q${i}"]:checked`);
            if (radio) {
                total += parseInt(radio.value);
                answered++;
            }
        }

        
        document.getElementById('totalSkor').textContent = total;
        
        // Update keterangan
        const rata = answered > 0 ? total / answered : 0;
        let keterangan = '-';
        let warna = 'text-gray-500';
        
        if (rata >= 4.5) {
            keterangan = 'Sangat Baik';
            warna = 'text-green-600';
        } else if (rata >= 3.5) {
            keterangan = 'Baik';
            warna = 'text-blue-600';
        } else if (rata >= 2.5) {
            keterangan = 'Cukup';
            warna = 'text-yellow-600';
        } else if (rata >= 1.5) {
            keterangan = 'Buruk';
            warna = 'text-orange-600';
        } else if (rata > 0) {
            keterangan = 'Sangat Buruk';
            warna = 'text-red-600';
        }
        
        const keteranganEl = document.getElementById('keterangan');
        keteranganEl.textContent = keterangan;
        keteranganEl.className = `mt-2 text-sm font-bold ${warna}`;
    }
    
    // Validasi sebelum submit
    document.querySelector('form').addEventListener('submit', function(e) {
        let allAnswered = true;
        
        for (let i = 1; i <= 20; i++) {
            if (!document.querySelector(`input[name="q${i}"]:checked`)) {
                allAnswered = false;
                break;
            }
        }
        
        if (!allAnswered) {
            // e.preventDefault();
            // alert('Harap jawab semua 20 pertanyaan!');
        }
    });

</script>

@push('scripts')
@endpush
@endsection