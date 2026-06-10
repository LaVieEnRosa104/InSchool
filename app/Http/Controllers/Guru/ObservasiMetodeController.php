<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\KuisionerMethod;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ObservasiMetodeController extends Controller
{
    public function index()
    {
        $pertanyaan = KuisionerMethod::getPertanyaan();
        $guru = Auth::user();
        
        return view('guru.observasi-metode.index', compact('pertanyaan', 'guru'));
    }
    
    public function store(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'kelas' => 'required|in:X,XI,XII',
            'mata_pelajaran' => 'required|string|max:100',
        ]);
        
        for ($i = 1; $i <= 20; $i++) {
            $request->validate([
                'q' . $i => 'required|integer|min:1|max:5',
            ]);
        }
        
        $totalSkor = 0;
        $jawaban = [];
        
        for ($i = 1; $i <= 20; $i++) {
            $jawaban['q' . $i] = $request->input('q' . $i);
            $totalSkor += $jawaban['q' . $i];
        }
        
        $kuisioner = KuisionerMethod::create(array_merge([
            'user_id' => $user->id,
            'tanggal' => $validated['tanggal'],
            'kelas' => $validated['kelas'],
            'mata_pelajaran' => $validated['mata_pelajaran'],
            'total_skor' => $totalSkor,
        ], $jawaban));
        
        return redirect()->route('guru.observasi-metode.index')
            ->with('success', 'Kuesioner berhasil dikirim!');
    }
}