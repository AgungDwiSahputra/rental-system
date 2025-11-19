<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Penitipan;
use App\Models\Penyewaan;

class DashboardController extends Controller
{
    public function index()
    {
        // Total kendaraan
        $totalKendaraan = Kendaraan::count();

        // Total kendaraan dititipkan aktif
        $totalTitipAktif = Penitipan::aktif()->count();

        // Total kendaraan tersewa aktif
        $totalSewaAktif = Penyewaan::aktif()->count();

        // Total kendaraan tersedia (tidak sedang disewa aktif)
        $kendaraanTersewaIds = Penyewaan::aktif()
            ->with('penitipan.kendaraan')
            ->get()
            ->pluck('penitipan.kendaraan.id_kendaraan')
            ->unique();
        $totalTersedia = Kendaraan::whereNotIn('id_kendaraan', $kendaraanTersewaIds)->count();

        // List transaksi terbaru (gabungan penitipan dan sewa, urutkan by created_at desc, limit 5)
        $recentPenitipan = Penitipan::with('kendaraan')->latest()->take(5)->get();
        $recentSewa = Penyewaan::with('penitipan.kendaraan')->latest()->take(5)->get();

        $recentTransactions = collect()
            ->merge($recentPenitipan->map(fn ($p) => ['type' => 'penitipan', 'data' => $p, 'date' => $p->created_at]))
            ->merge($recentSewa->map(fn ($s) => ['type' => 'sewa', 'data' => $s, 'date' => $s->created_at]))
            ->sortByDesc('date')
            ->take(5);

        return view('dashboard', compact(
            'totalKendaraan',
            'totalTitipAktif',
            'totalSewaAktif',
            'totalTersedia',
            'recentTransactions'
        ));
    }
}
