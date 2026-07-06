@extends('layouts.app')

@section('page-title', 'Target Tabungan')

@section('content')
<x-page-header title="Target Tabungan" subtitle="Kelola target tabungan pribadi">
    <a href="{{ route('target-tabungan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Target
    </a>
</x-page-header>

<div class="card panel-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Target</h5>

            <form method="GET">
                <div class="input-group" style="width:300px">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-control" placeholder="Cari target...">
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Target</th>
                        <th class="text-end">Target</th>
                        <th class="text-end">Terkumpul</th>
                        <th>Progress</th>
                        <th>Tanggal Target</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($target as $item)
                        @php
                            $persen = $item->target_nominal > 0
                                ? ($item->nominal_terkumpul / $item->target_nominal) * 100
                                : 0;
                            $persen = min($persen, 100);
                        @endphp

                        <tr>
                            <td>{{ $target->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $item->nama_target }}</td>
                            <td class="text-end">Rp {{ number_format($item->target_nominal, 0, ',', '.') }}</td>
                            <td class="text-end text-primary fw-bold">
                                Rp {{ number_format($item->nominal_terkumpul, 0, ',', '.') }}
                            </td>
                            <td style="min-width:180px">
                                <div class="d-flex justify-content-between mb-1">
                                    <small>{{ number_format($persen, 0) }}%</small>
                                </div>
                                <div class="progress" style="height:10px;">
                                    <div class="progress-bar" style="width: {{ $persen }}%"></div>
                                </div>
                            </td>
                            <td>
                                {{ $item->tanggal_target
                                    ? \Carbon\Carbon::parse($item->tanggal_target)->translatedFormat('d F Y')
                                    : '-' }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('target-tabungan.show', $item->id) }}"
                                class="btn btn-success btn-sm">
                                    <i class="bi bi-piggy-bank"></i>
                                </a>

                                <a href="{{ route('target-tabungan.edit', $item->id) }}"
                                class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#hapusTarget{{ $item->id }}">

                                    <i class="bi bi-trash"></i>

                                </button>

                                <div class="modal fade" id="hapusTarget{{ $item->id }}" tabindex="-1">

                                    <div class="modal-dialog modal-dialog-centered">

                                        <div class="modal-content border-0 rounded-4">

                                            <div class="modal-header">

                                                <h5 class="modal-title fw-bold">

                                                    Hapus Target Tabungan

                                                </h5>

                                                <button
                                                    type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal">
                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                <p class="mb-2">
                                                    Apakah Anda yakin ingin menghapus target berikut?
                                                </p>

                                                <div class="bg-light rounded p-3">

                                                    <strong>{{ $item->nama_target }}</strong>

                                                    <br>

                                                    <small class="text-muted">
                                                        Target :
                                                        Rp {{ number_format($item->target_nominal,0,',','.') }}
                                                    </small>

                                                    <br>

                                                    <small class="text-success">
                                                        Terkumpul :
                                                        Rp {{ number_format($item->nominal_terkumpul,0,',','.') }}
                                                    </small>

                                                </div>

                                                <p class="text-danger mt-3 mb-0">
                                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                                    Semua riwayat tabungan pada target ini juga akan ikut terhapus.
                                                </p>

                                            </div>

                                            <div class="modal-footer">

                                                <button
                                                    type="button"
                                                    class="btn btn-light"
                                                    data-bs-dismiss="modal">

                                                    Batal

                                                </button>

                                                <form action="{{ route('target-tabungan.destroy', $item->id) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button class="btn btn-danger">

                                                        <i class="bi bi-trash"></i>

                                                        Hapus

                                                    </button>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-bullseye" style="font-size:60px;color:#b6bfd2"></i>
                                <h5 class="mt-3">Belum ada target tabungan</h5>
                                <p class="text-muted">Silakan tambahkan target tabungan pertama Anda.</p>

                                <a href="{{ route('target-tabungan.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Tambah Target
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($target->count())
            <div class="mt-3">
                {{ $target->links() }}
            </div>
        @endif
    </div>
</div>
@endsection