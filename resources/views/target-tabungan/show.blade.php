@extends('layouts.app')

@section('page-title', 'Detail Target')

@section('content')
<x-page-header title="Detail Target Tabungan" subtitle="Lihat progress dan riwayat setoran">
    <a href="{{ route('target-tabungan.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <a href="{{ route('target-tabungan.tabungan.create', $target->id) }}" class="btn btn-success">
        <i class="bi bi-piggy-bank"></i> Tambah Tabungan
    </a>
</x-page-header>

@php
    $persen = $target->target_nominal > 0
        ? ($target->nominal_terkumpul / $target->target_nominal) * 100
        : 0;

    $persen = min($persen, 100);
@endphp

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card panel-card">
            <div class="card-body">
                <h5 class="fw-bold">{{ $target->nama_target }}</h5>

                <hr>

                <small class="text-muted">Target Nominal</small>
                <h4 class="fw-bold text-primary">
                    Rp {{ number_format($target->target_nominal, 0, ',', '.') }}
                </h4>

                <small class="text-muted">Terkumpul</small>
                <h4 class="fw-bold text-success">
                    Rp {{ number_format($target->nominal_terkumpul, 0, ',', '.') }}
                </h4>

                <div class="d-flex justify-content-between mt-3">
                    <small>Progress</small>
                    <small>{{ number_format($persen, 0) }}%</small>
                </div>

                <div class="progress mt-2" style="height: 12px;">
                    <div class="progress-bar" style="width: {{ $persen }}%"></div>
                </div>

                <hr>

                <small class="text-muted">Tanggal Target</small>
                <p class="fw-semibold mb-0">
                    {{ $target->tanggal_target
                        ? \Carbon\Carbon::parse($target->tanggal_target)->translatedFormat('d F Y')
                        : '-' }}
                </p>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card panel-card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Riwayat Setoran</h5>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th class="text-end">Nominal</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($detail as $item)
                                <tr>
                                    <td>{{ $detail->firstItem() + $loop->index }}</td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                                    </td>

                                    <td>{{ $item->keterangan ?? '-' }}</td>

                                    <td class="text-end fw-bold text-success">
                                        + Rp {{ number_format($item->nominal,0,',','.') }}
                                    </td>

                                    <td class="text-end">

                                        <a href="{{ route('tabungan.edit',$item->id) }}"
                                            class="btn btn-warning btn-sm">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                        <button
                                            class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapus{{ $item->id }}">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </td>

                                </tr>
                                <div class="modal fade" id="hapus{{ $item->id }}" tabindex="-1">

                                    <div class="modal-dialog modal-dialog-centered">

                                        <div class="modal-content border-0 rounded-4">

                                            <div class="modal-header">

                                                <h5 class="modal-title fw-bold">

                                                    Hapus Setoran

                                                </h5>

                                                <button
                                                    class="btn-close"
                                                    data-bs-dismiss="modal">
                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                <p>Yakin ingin menghapus setoran ini?</p>

                                                <div class="bg-light rounded p-3">

                                                    <strong>

                                                        Rp {{ number_format($item->nominal,0,',','.') }}

                                                    </strong>

                                                    <br>

                                                    <small>

                                                        {{ $item->keterangan }}

                                                    </small>

                                                </div>

                                            </div>

                                            <div class="modal-footer">

                                                <button
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal">

                                                    Batal

                                                </button>

                                                <form
                                                    action="{{ route('tabungan.destroy',$item->id) }}"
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
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="bi bi-piggy-bank" style="font-size:60px;color:#b6bfd2"></i>
                                        <h5 class="mt-3">Belum ada setoran</h5>
                                        <p class="text-muted">Tambahkan tabungan pertama untuk target ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($detail->count())
                    <div class="mt-3">
                        {{ $detail->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection