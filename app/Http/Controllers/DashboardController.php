<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\TargetTabungan;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalPemasukan = Transaksi::where('user_id', $userId)
            ->where('jenis', 'pemasukan')
            ->sum('nominal');

        $totalPengeluaran = Transaksi::where('user_id', $userId)
            ->where('jenis', 'pengeluaran')
            ->sum('nominal');

        $totalSaldo = $totalPemasukan - $totalPengeluaran;

        $pemasukanBulanIni = Transaksi::where('user_id', $userId)
            ->where('jenis', 'pemasukan')
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('nominal');

        $pengeluaranBulanIni = Transaksi::where('user_id', $userId)
            ->where('jenis', 'pengeluaran')
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('nominal');

        $transaksiTerbaru = Transaksi::with('kategori')
            ->where('user_id', $userId)
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();

        $targetTabungan = \App\Models\TargetTabungan::where('user_id', $userId)
            ->latest()
            ->first();

        $ringkasanKategori = Transaksi::with('kategori')
            ->selectRaw('kategori_id, SUM(nominal) as total')
            ->where('user_id', $userId)
            ->where('jenis', 'pengeluaran')
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->groupBy('kategori_id')
            ->get();

        $bulanLabels = [];
        $dataPemasukan = [];
        $dataPengeluaran = [];
        $dataSaldo = [];

        $saldoBerjalan = 0;

        for ($i = 5; $i >= 0; $i--) {
            $tanggal = now()->subMonths($i);

            $bulanLabels[] = $tanggal->translatedFormat('M');

            $pemasukan = Transaksi::where('user_id', $userId)
                ->where('jenis', 'pemasukan')
                ->whereMonth('tanggal', $tanggal->month)
                ->whereYear('tanggal', $tanggal->year)
                ->sum('nominal');

            $pengeluaran = Transaksi::where('user_id', $userId)
                ->where('jenis', 'pengeluaran')
                ->whereMonth('tanggal', $tanggal->month)
                ->whereYear('tanggal', $tanggal->year)
                ->sum('nominal');

            $saldoBerjalan += $pemasukan - $pengeluaran;

            $dataPemasukan[] = (int) $pemasukan;
            $dataPengeluaran[] = (int) $pengeluaran;
            $dataSaldo[] = (int) $saldoBerjalan;
        }
        return view('dashboard', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'totalSaldo',
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'transaksiTerbaru',
            'targetTabungan',
            'ringkasanKategori',
            'bulanLabels',
            'dataPemasukan',
            'dataPengeluaran',
            'dataSaldo'
        ));
    }
}