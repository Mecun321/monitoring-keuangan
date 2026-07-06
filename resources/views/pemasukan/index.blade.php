@extends('layouts.app')

@section('page-title', 'Pemasukan')

@section('content')
<x-page-header title="Pemasukan" subtitle="Kelola data pemasukan">
    <a href="{{ route('pemasukan.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg"></i> Tambah Pemasukan
    </a>
</x-page-header>

<div class="card panel-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Pemasukan</h5>

            <form method="GET">
                <div class="input-group" style="width:300px">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-control" placeholder="Cari pemasukan...">
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksi as $item)
                        <tr>
                            <td>{{ $transaksi->firstItem() + $loop->index }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                            <td>{{ $item->kategori->nama ?? '-' }}</td>
                            <td class="fw-semibold">{{ $item->deskripsi }}</td>
                            <td class="text-end fw-bold text-success">
                                Rp {{ number_format($item->nominal,0,',','.') }}
                            </td>
                            <td class="text-end">

                                <a href="{{ route('pemasukan.edit', $item->id) }}"
                                    class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#hapusPemasukan{{ $item->id }}">

                                    <i class="bi bi-trash"></i>

                                </button>
                                <div class="modal fade" id="hapusPemasukan{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 rounded-4">

                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">
                                                    Hapus Pemasukan
                                                </h5>

                                                <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal">
                                                </button>
                                            </div>

                                            <div class="modal-body">

                                                <p>Apakah Anda yakin ingin menghapus transaksi berikut?</p>

                                                <div class="bg-light rounded p-3">

                                                    <strong>{{ $item->deskripsi }}</strong>

                                                    <br>

                                                    <small class="text-muted">
                                                        {{ $item->kategori->nama }}
                                                    </small>

                                                    <br>

                                                    <span class="fw-bold text-success">
                                                        Rp {{ number_format($item->nominal,0,',','.') }}
                                                    </span>

                                                </div>

                                            </div>

                                            <div class="modal-footer">

                                                <button class="btn btn-secondary"
                                                    data-bs-dismiss="modal">
                                                    Batal
                                                </button>

                                                <form action="{{ route('pemasukan.destroy',$item->id) }}"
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
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-cash-coin" style="font-size:60px;color:#b6bfd2"></i>
                                <h5 class="mt-3">Belum ada pemasukan</h5>
                                <p class="text-muted">Silakan tambahkan data pemasukan pertama Anda.</p>

                                <a href="{{ route('pemasukan.create') }}" class="btn btn-success">
                                    <i class="bi bi-plus-circle"></i> Tambah Pemasukan
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transaksi->count())
            <div class="mt-3">
                {{ $transaksi->links() }}
            </div>
        @endif
    </div>
</div>
@endsection