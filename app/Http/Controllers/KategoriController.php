<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriController extends Controller
{
    public function index(Request $request)
{
    $query = Kategori::where('user_id', auth()->id());

    if ($request->search) {
        $query->where('nama', 'like', '%' . $request->search . '%');
    }

    $kategori = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('kategori.index', compact('kategori'));
}

    public function create()
{
    return view('kategori.create');
}

public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|max:100',
        'jenis' => 'required|in:pemasukan,pengeluaran',
    ]);

    Kategori::create([
        'user_id' => auth()->id(),
        'nama' => $request->nama,
        'jenis' => $request->jenis,
    ]);

    return redirect()
        ->route('kategori.index')
        ->with('success', 'Kategori berhasil ditambahkan.');
}

public function edit(Kategori $kategori)
{
    // Pastikan hanya kategori milik user yang bisa diedit
    if ($kategori->user_id != auth()->id()) {
        abort(403);
    }

    return view('kategori.edit', compact('kategori'));
}

public function update(Request $request, Kategori $kategori)
{
    if ($kategori->user_id != auth()->id()) {
        abort(403);
    }

    $request->validate([
        'nama' => 'required|max:100',
        'jenis' => 'required|in:pemasukan,pengeluaran',
    ]);

    $kategori->update([
        'nama' => $request->nama,
        'jenis' => $request->jenis,
    ]);

    return redirect()
        ->route('kategori.index')
        ->with('success', 'Kategori berhasil diubah.');
}

public function destroy(Kategori $kategori)
{
    if ($kategori->user_id != auth()->id()) {
        abort(403);
    }

    $kategori->delete();

    return redirect()
        ->route('kategori.index')
        ->with('success', 'Kategori berhasil dihapus.');
}
}