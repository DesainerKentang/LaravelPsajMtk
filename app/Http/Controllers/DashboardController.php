<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\HasilKuis;
use App\Models\ProgressMateri; // ✅ TAMBAH INI

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalMapel = MataPelajaran::count();
        $totalMateri = Materi::count();

        $totalKuisSelesai = HasilKuis::where('pengguna_id', $user->id)->count();

        $rataRataNilai = HasilKuis::where('pengguna_id', $user->id)
            ->avg('nilai');

        $aktivitasTerakhir = HasilKuis::where('pengguna_id', $user->id)
            ->latest('selesai_pada')
            ->first();

        // ✅ PROGRESS MATERI
        $materiSelesai = ProgressMateri::where('user_id', Auth::id())
            ->where('status', 'selesai')
            ->count();

        $progress = $totalMateri > 0
            ? round(($materiSelesai / $totalMateri) * 100)
            : 0;

        $mapel = MataPelajaran::withCount('materi')->get();


        return view('dashboard.index', compact(
            'user',
            'totalMapel',
            'totalMateri',
            'totalKuisSelesai',
            'rataRataNilai',
            'aktivitasTerakhir',
            'progress',
            'mapel'
        ));
    }
}
