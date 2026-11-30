<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Jadwal;
use App\Models\PengumumanDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $openJabatans = Jabatan::openForRegistration()
            ->orderBy('id')
            ->get();

        $announcements = PengumumanDetail::with('pengumuman')
            ->publishedNow()
            ->latest('published_at')
            ->take(3)
            ->get();

        $upcomingJadwals = Jadwal::with('jabatan')
            ->upcomingWithinDays(15)
            ->get();

        return view('pelamar.beranda', [
            'user' => $user,
            'isProfileComplete' => $user->isProfileComplete(),
            'openJabatans' => $openJabatans,
            'announcements' => $announcements,
            'upcomingJadwals' => $upcomingJadwals,
        ]);
    }
}

