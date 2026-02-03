<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use App\Models\ProgressMateri;
use Illuminate\Support\Facades\Auth;

class MateriController extends Controller
{
    /*
    |----------------------------------
    | PUBLIC LANDING (BELUM LOGIN)
    |----------------------------------
    */
    public function landingMatematika()
    {
        return view('landing');
    }

    public function landingPpkn()
    {
        return view('ppkn');
    }

    /*
    |----------------------------------
    | AUTHENTICATED USER
    |----------------------------------
    */
    public function index()
    {
        return 'Materi Index';
    }

    // ✅ SAAT MATERI DIBUKA
public function show(Materi $materi)
{
    // 1️⃣ Pastikan progress ada (kalau belum, buat status = sedang)
    ProgressMateri::updateOrCreate(
        [
            'user_id' => Auth::id(),
            'materi_id' => $materi->id,
        ],
        [
            'status' => 'sedang'
        ]
    );

    // 2️⃣ Ambil progress materi user ini
    $progress = ProgressMateri::where('user_id', Auth::id())
        ->where('materi_id', $materi->id)
        ->first();

    // 3️⃣ Kirim ke blade
    return view('materi.show', compact('materi', 'progress'));
}

    // ✅ SAAT TOMBOL "TANDAI SELESAI" DIKLIK
    public function selesai(Materi $materi)
    {
        ProgressMateri::where('user_id', Auth::id())
            ->where('materi_id', $materi->id)
            ->update(['status' => 'selesai']);

        return redirect()->back()->with('success', 'Materi selesai!');
    }
}
