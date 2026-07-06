<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('kategori')
            ->where('user_id', Auth::id());

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $transaksi = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $summaryQuery = Transaksi::where('user_id', Auth::id());

        if ($request->filled('tanggal_awal')) {
            $summaryQuery->whereDate('tanggal', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $summaryQuery->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('kategori_id')) {
            $summaryQuery->where('kategori_id', $request->kategori_id);
        }

        $totalPemasukan = (clone $summaryQuery)->where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = (clone $summaryQuery)->where('jenis', 'pengeluaran')->sum('nominal');
        $saldoBersih = $totalPemasukan - $totalPengeluaran;

        $kategori = Kategori::where('user_id', Auth::id())
            ->orderBy('nama')
            ->get();

        return view('laporan.index', compact(
            'transaksi',
            'kategori',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoBersih'
        ));
    }

    public function exportPdf(Request $request)
{
    $query = Transaksi::with('kategori')
        ->where('user_id', Auth::id());

    if ($request->filled('tanggal_awal')) {
        $query->whereDate('tanggal', '>=', $request->tanggal_awal);
    }

    if ($request->filled('tanggal_akhir')) {
        $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
    }

    if ($request->filled('jenis')) {
        $query->where('jenis', $request->jenis);
    }

    if ($request->filled('kategori_id')) {
        $query->where('kategori_id', $request->kategori_id);
    }

    $transaksi = $query->latest()->get();

    $totalPemasukan = $transaksi->where('jenis', 'pemasukan')->sum('nominal');
    $totalPengeluaran = $transaksi->where('jenis', 'pengeluaran')->sum('nominal');
    $saldoBersih = $totalPemasukan - $totalPengeluaran;

    $pdf = Pdf::loadView('laporan.pdf', compact(
        'transaksi',
        'totalPemasukan',
        'totalPengeluaran',
        'saldoBersih'
    ));

    return $pdf->download('laporan-keuangan.pdf');
}

public function exportExcel(Request $request)
{
    return Excel::download(
        new LaporanExport($request),
        'laporan-keuangan.xlsx'
    );
}
}