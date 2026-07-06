<?php

namespace App\Http\Controllers;

use App\Models\TargetTabungan;
use App\Models\DetailTargetTabungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TargetTabunganController extends Controller
{
    public function index(Request $request)
    {
        $query = TargetTabungan::where('user_id', Auth::id());

        if ($request->filled('search')) {
            $query->where('nama_target', 'like', '%' . $request->search . '%');
        }

        $target = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('target-tabungan.index', compact('target'));
    }

    public function create()
    {
        return view('target-tabungan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_target' => 'required|max:100',
            'target_nominal' => 'required|numeric|min:1',
            'tanggal_target' => 'nullable|date',
        ]);

        TargetTabungan::create([
            'user_id' => Auth::id(),
            'nama_target' => $request->nama_target,
            'target_nominal' => $request->target_nominal,
            'nominal_terkumpul' => 0,
            'tanggal_target' => $request->tanggal_target,
        ]);

        return redirect()
            ->route('target-tabungan.index')
            ->with('success', 'Target tabungan berhasil ditambahkan.');
    }

    public function createTabungan(TargetTabungan $target)
{
    if ($target->user_id != auth()->id()) {
        abort(403);
    }

    return view('target-tabungan.tambah-tabungan', compact('target'));
}

public function storeTabungan(Request $request, TargetTabungan $target)
{
    if ($target->user_id != auth()->id()) {
        abort(403);
    }

    $request->validate([
        'tanggal' => 'required|date',
        'nominal' => 'required|numeric|min:1',
        'keterangan' => 'nullable|max:255',
    ]);

    DetailTargetTabungan::create([
        'target_tabungan_id' => $target->id,
        'user_id' => auth()->id(),
        'tanggal' => $request->tanggal,
        'nominal' => $request->nominal,
        'keterangan' => $request->keterangan,
    ]);

    $target->increment('nominal_terkumpul', $request->nominal);

    return redirect()
        ->route('target-tabungan.index')
        ->with('success', 'Tabungan berhasil ditambahkan.');
}

public function edit(TargetTabungan $target)
{
    if ($target->user_id != auth()->id()) {
        abort(403);
    }

    return view('target-tabungan.edit', compact('target'));
}

public function update(Request $request, TargetTabungan $target)
{
    if ($target->user_id != auth()->id()) {
        abort(403);
    }

    $request->validate([
        'nama_target' => 'required|max:100',
        'target_nominal' => 'required|numeric|min:1',
        'tanggal_target' => 'nullable|date',
    ]);

    $target->update([
        'nama_target' => $request->nama_target,
        'target_nominal' => $request->target_nominal,
        'tanggal_target' => $request->tanggal_target,
    ]);

    return redirect()
        ->route('target-tabungan.index')
        ->with('success', 'Target tabungan berhasil diperbarui.');
}

public function destroy(TargetTabungan $target)
{
    if ($target->user_id != auth()->id()) {
        abort(403);
    }

    $target->delete();

    return redirect()
        ->route('target-tabungan.index')
        ->with('success', 'Target tabungan berhasil dihapus.');
}

public function editTabungan(DetailTargetTabungan $detail)
{
    if ($detail->user_id != auth()->id()) {
        abort(403);
    }

    return view('target-tabungan.edit-tabungan', compact('detail'));
}

public function updateTabungan(Request $request, DetailTargetTabungan $detail)
{
    if ($detail->user_id != auth()->id()) {
        abort(403);
    }

    $request->validate([
        'tanggal' => 'required|date',
        'nominal' => 'required|numeric|min:1',
        'keterangan' => 'nullable|max:255',
    ]);

    $detail->update([
        'tanggal' => $request->tanggal,
        'nominal' => $request->nominal,
        'keterangan' => $request->keterangan,
    ]);

    $total = DetailTargetTabungan::where(
        'target_tabungan_id',
        $detail->target_tabungan_id
    )->sum('nominal');

    $detail->targetTabungan->update([
        'nominal_terkumpul' => $total
    ]);

    return redirect()
        ->route('target-tabungan.index')
        ->with('success', 'Setoran berhasil diperbarui.');
}

public function destroyTabungan(DetailTargetTabungan $detail)
{
    if ($detail->user_id != auth()->id()) {
        abort(403);
    }

    $target = $detail->targetTabungan;

    $detail->delete();

    $total = DetailTargetTabungan::where(
        'target_tabungan_id',
        $target->id
    )->sum('nominal');

    $target->update([
        'nominal_terkumpul' => $total
    ]);

    return redirect()
        ->route('target-tabungan.index')
        ->with('success', 'Setoran berhasil dihapus.');
}

public function show(TargetTabungan $target)
{
    if ($target->user_id != auth()->id()) {
        abort(403);
    }

    $detail = $target->detail()
        ->latest()
        ->paginate(10);

    return view('target-tabungan.show', compact('target', 'detail'));
}
}