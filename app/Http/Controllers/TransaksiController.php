<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index(Request $request)
{
    $query = Transaksi::with('kategori')
        ->where('user_id', Auth::id());

    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('deskripsi', 'like', '%' . $request->search . '%')
                ->orWhereHas('kategori', function ($kategori) use ($request) {
                    $kategori->where('nama', 'like', '%' . $request->search . '%');
                })
                ->orWhere('jenis', 'like', '%' . $request->search . '%');
        });
    }

    $transaksi = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('transaksi.index', compact('transaksi'));
}

    public function pemasukan(Request $request)
    {
        $query = Transaksi::with('kategori')
            ->where('user_id', Auth::id())
            ->where('jenis', 'pemasukan');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('deskripsi', 'like', '%' . $request->search . '%')
                    ->orWhereHas('kategori', function ($kategori) use ($request) {
                        $kategori->where('nama', 'like', '%' . $request->search . '%');
                    });
            });
        }

        $transaksi = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pemasukan.index', compact('transaksi'));
    }

    public function pengeluaran(Request $request)
    {
        $query = Transaksi::with('kategori')
            ->where('user_id', Auth::id())
            ->where('jenis', 'pengeluaran');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('deskripsi', 'like', '%' . $request->search . '%')
                    ->orWhereHas('kategori', function ($kategori) use ($request) {
                        $kategori->where('nama', 'like', '%' . $request->search . '%');
                    });
            });
        }

        $transaksi = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pengeluaran.index', compact('transaksi'));
    }

    public function createPemasukan()
    {
        $kategori = Kategori::where('user_id', Auth::id())
            ->where('jenis', 'pemasukan')
            ->orderBy('nama')
            ->get();

        return view('pemasukan.create', compact('kategori'));
    }

    public function storePemasukan(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kategori_id' => 'required|exists:kategoris,id',
            'nominal' => 'required|numeric|min:1',
            'deskripsi' => 'required|max:255',
        ]);

        Transaksi::create([
            'user_id' => Auth::id(),
            'kategori_id' => $request->kategori_id,
            'tanggal' => $request->tanggal,
            'jenis' => 'pemasukan',
            'nominal' => $request->nominal,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil ditambahkan.');
    }

    public function editPemasukan(Transaksi $transaksi)
    {
        if ($transaksi->user_id != Auth::id() || $transaksi->jenis != 'pemasukan') {
            abort(403);
        }

        $kategori = Kategori::where('user_id', Auth::id())
            ->where('jenis', 'pemasukan')
            ->orderBy('nama')
            ->get();

        return view('pemasukan.edit', compact('transaksi', 'kategori'));
    }

    public function updatePemasukan(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->user_id != Auth::id() || $transaksi->jenis != 'pemasukan') {
            abort(403);
        }

        $request->validate([
            'tanggal' => 'required|date',
            'kategori_id' => 'required|exists:kategoris,id',
            'nominal' => 'required|numeric|min:1',
            'deskripsi' => 'required|max:255',
        ]);

        $transaksi->update([
            'kategori_id' => $request->kategori_id,
            'tanggal' => $request->tanggal,
            'nominal' => $request->nominal,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil diperbarui.');
    }

    public function destroyPemasukan(Transaksi $transaksi)
    {
        if ($transaksi->user_id != Auth::id() || $transaksi->jenis != 'pemasukan') {
            abort(403);
        }

        $transaksi->delete();

        return redirect()
            ->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil dihapus.');
    }

    public function createPengeluaran()
    {
        $kategori = Kategori::where('user_id', Auth::id())
            ->where('jenis', 'pengeluaran')
            ->orderBy('nama')
            ->get();

        return view('pengeluaran.create', compact('kategori'));
    }

    public function storePengeluaran(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kategori_id' => 'required|exists:kategoris,id',
            'nominal' => 'required|numeric|min:1',
            'deskripsi' => 'required|max:255',
        ]);

        Transaksi::create([
            'user_id' => Auth::id(),
            'kategori_id' => $request->kategori_id,
            'tanggal' => $request->tanggal,
            'jenis' => 'pengeluaran',
            'nominal' => $request->nominal,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function editPengeluaran(Transaksi $transaksi)
    {
        if ($transaksi->user_id != Auth::id() || $transaksi->jenis != 'pengeluaran') {
            abort(403);
        }

        $kategori = Kategori::where('user_id', Auth::id())
            ->where('jenis', 'pengeluaran')
            ->orderBy('nama')
            ->get();

        return view('pengeluaran.edit', compact('transaksi', 'kategori'));
    }

    public function updatePengeluaran(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->user_id != Auth::id() || $transaksi->jenis != 'pengeluaran') {
            abort(403);
        }

        $request->validate([
            'tanggal' => 'required|date',
            'kategori_id' => 'required|exists:kategoris,id',
            'nominal' => 'required|numeric|min:1',
            'deskripsi' => 'required|max:255',
        ]);

        $transaksi->update([
            'kategori_id' => $request->kategori_id,
            'tanggal' => $request->tanggal,
            'nominal' => $request->nominal,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroyPengeluaran(Transaksi $transaksi)
    {
        if ($transaksi->user_id != Auth::id() || $transaksi->jenis != 'pengeluaran') {
            abort(403);
        }

        $transaksi->delete();

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }
}