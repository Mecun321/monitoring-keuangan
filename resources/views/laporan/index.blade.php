@extends('layouts.app')

@section('page-title', 'Laporan')

@section('content')

<x-page-header
    title="Laporan Keuangan"
    subtitle="Lihat ringkasan pemasukan dan pengeluaran">

    <a href="{{ route('laporan.pdf', request()->query()) }}" class="btn btn-danger">
        <i class="bi bi-file-earmark-pdf"></i> Export PDF
    </a>

    <button onclick="window.print()" class="btn btn-dark">
        <i class="bi bi-printer"></i> Print
    </button>

    <a href="{{ route('laporan.excel', request()->query()) }}" class="btn btn-success">
        <i class="bi bi-file-earmark-excel"></i> Export Excel
    </a>
</x-page-header>

<div class="card panel-card mb-4">

    <div class="card-body">

        <form method="GET">

            <div class="row">

                <div class="col-md-3">

                    <label class="form-label">Dari Tanggal</label>

                    <input
                        type="date"
                        name="tanggal_awal"
                        value="{{ request('tanggal_awal') }}"
                        class="form-control">

                </div>

                <div class="col-md-3">

                    <label class="form-label">Sampai</label>

                    <input
                        type="date"
                        name="tanggal_akhir"
                        value="{{ request('tanggal_akhir') }}"
                        class="form-control">

                </div>

                <div class="col-md-2">

                    <label class="form-label">Jenis</label>

                    <select
                        name="jenis"
                        class="form-select">

                        <option value="">Semua</option>

                        <option
                            value="pemasukan"
                            {{ request('jenis')=='pemasukan'?'selected':'' }}>

                            Pemasukan

                        </option>

                        <option
                            value="pengeluaran"
                            {{ request('jenis')=='pengeluaran'?'selected':'' }}>

                            Pengeluaran

                        </option>

                    </select>

                </div>

                <div class="col-md-2">

                    <label class="form-label">Kategori</label>

                    <select
                        name="kategori_id"
                        class="form-select">

                        <option value="">Semua</option>

                        @foreach($kategori as $k)

                            <option
                                value="{{ $k->id }}"
                                {{ request('kategori_id')==$k->id?'selected':'' }}>

                                {{ $k->nama }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-2 d-grid">

                    <label class="form-label">&nbsp;</label>

                    <button
                        class="btn btn-primary">

                        <i class="bi bi-search"></i>

                        Tampilkan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<div class="row mb-4">

    <div class="col-md-4">

        <div class="card panel-card">

            <div class="card-body">

                <small>Total Pemasukan</small>

                <h3 class="fw-bold text-success">

                    Rp {{ number_format($totalPemasukan,0,',','.') }}

                </h3>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card panel-card">

            <div class="card-body">

                <small>Total Pengeluaran</small>

                <h3 class="fw-bold text-danger">

                    Rp {{ number_format($totalPengeluaran,0,',','.') }}

                </h3>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card panel-card">

            <div class="card-body">

                <small>Saldo Bersih</small>

                <h3 class="fw-bold text-primary">

                    Rp {{ number_format($saldoBersih,0,',','.') }}

                </h3>

            </div>

        </div>

    </div>

</div>

<div class="card panel-card">

    <div class="card-body">

        <h5 class="fw-bold mb-3">

            Daftar Transaksi

        </h5>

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

                    @forelse($transaksi as $item)

                    <tr>

                        <td>{{ $transaksi->firstItem()+$loop->index }}</td>

                        <td>

                            {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}

                        </td>

                        <td>

                            {{ $item->kategori->nama }}

                        </td>

                        <td>

                            {{ $item->deskripsi }}

                        </td>

                        <td>

                            @if($item->jenis=='pemasukan')

                                <span class="badge bg-success-subtle text-success">

                                    Pemasukan

                                </span>

                            @else

                                <span class="badge bg-danger-subtle text-danger">

                                    Pengeluaran

                                </span>

                            @endif

                        </td>

                        <td class="text-end fw-bold {{ $item->jenis=='pemasukan'?'text-success':'text-danger' }}">

                            {{ $item->jenis=='pemasukan'?'+':'-' }}

                            Rp {{ number_format($item->nominal,0,',','.') }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="text-center py-5">

                            Tidak ada data.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($transaksi->count())

            <div class="mt-3">

                {{ $transaksi->links() }}

            </div>

        @endif

    </div>

</div>

@endsection