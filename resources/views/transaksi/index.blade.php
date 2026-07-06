@extends('layouts.app')

@section('page-title', 'Transaksi')

@section('content')
<x-page-header title="Transaksi" subtitle="Lihat seluruh riwayat pemasukan dan pengeluaran">
    <a href="{{ route('pemasukan.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg"></i> Pemasukan
    </a>

    <a href="{{ route('pengeluaran.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-lg"></i> Pengeluaran
    </a>
</x-page-header>

<div class="card panel-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Transaksi</h5>

            <form method="GET">
                <div class="input-group" style="width:300px">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-control" placeholder="Cari transaksi...">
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
                        <th>Jenis</th>
                        <th class="text-end">Nominal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksi as $item)
                        <tr>
                            <td>{{ $transaksi->firstItem() + $loop->index }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                            <td>{{ $item->kategori->nama ?? '-' }}</td>
                            <td class="fw-semibold">{{ $item->deskripsi }}</td>
                            <td>
                                @if ($item->jenis == 'pemasukan')
                                    <span class="badge bg-success-subtle text-success">Pemasukan</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Pengeluaran</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold {{ $item->jenis == 'pemasukan' ? 'text-success' : 'text-danger' }}">
                                {{ $item->jenis == 'pemasukan' ? '+' : '-' }}
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-receipt" style="font-size:60px;color:#b6bfd2"></i>
                                <h5 class="mt-3">Belum ada transaksi</h5>
                                <p class="text-muted">Tambahkan pemasukan atau pengeluaran pertama Anda.</p>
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