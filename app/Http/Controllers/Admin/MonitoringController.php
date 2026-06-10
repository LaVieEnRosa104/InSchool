<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KuisionerMethod;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
     public function index(Request $request)
    {
        $search = $request->get('search');
        $kelas = $request->get('kelas');
        
        $kuisioners = KuisionerMethod::with('user')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                })
                ->orWhere('mata_pelajaran', 'like', "%{$search}%");
            })
            ->when($kelas, function ($query) use ($kelas) {
                $query->where('kelas', $kelas);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.monitoring.index', compact('kuisioners', 'search', 'kelas'));
    }
    
     public function show(KuisionerMethod $kuisioner)
    {
        $pertanyaan = KuisionerMethod::getPertanyaan();
        $keterangan = $kuisioner->getKeterangan();
        
        return view('admin.monitoring.show', compact('kuisioner', 'pertanyaan', 'keterangan'));
    }
    
    public function destroy(KuisionerMethod $kuisioner)
    {
        $kuisioner->delete();
        
        return redirect()->route('admin.monitoring.index')
            ->with('success', 'Data kuesioner berhasil dihapus!');
    }
}