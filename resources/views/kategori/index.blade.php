@extends('layouts.app')

@section('page-title', 'Kategori')

@section('content')
<x-page-header title="Kategori" subtitle="Kelola kategori pemasukan dan pengeluaran">
    <a href="{{ route('kategori.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </a>
</x-page-header>

<div class="card panel-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Kategori</h5>
                <form method="GET">
                    <div class="input-group" style="width:300px">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Cari kategori...">
                    </div>
                </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Kategori</th>
                        <th>Jenis</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kategori as $item)
                        <tr>
                            <td>{{ $kategori->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $item->nama }}</td>
                            <td>
                                @if ($item->jenis == 'pemasukan')
                                    <span class="badge bg-success-subtle text-success">
                                        Pemasukan
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">
                                        Pengeluaran
                                    </span>
                                @endif
                            </td>
                            <td>{{ $item->created_at->translatedFormat('d F Y') }}</td>
                            <td class="text-end">

                                <a href="{{ route('kategori.edit', $item->id) }}"
                                    class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#hapusKategori{{ $item->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>

                                <!-- Modal -->
                                <div class="modal fade" id="hapusKategori{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 rounded-4">

                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">
                                                    Hapus Kategori
                                                </h5>

                                                <button
                                                    type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal">
                                                </button>
                                            </div>

                                            <div class="modal-body">

                                                <p class="mb-2">
                                                    Apakah Anda yakin ingin menghapus kategori:
                                                </p>

                                                <h5 class="fw-bold text-danger">
                                                    {{ $item->nama }}
                                                </h5>

                                                <small class="text-muted">
                                                    Data yang dihapus tidak dapat dikembalikan.
                                                </small>

                                            </div>

                                            <div class="modal-footer">

                                                <button
                                                    type="button"
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal">
                                                    Batal
                                                </button>

                                                <form action="{{ route('kategori.destroy', $item->id) }}" method="POST">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-danger">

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
                            <td colspan="5" class="text-center py-5">

                                <i class="bi bi-folder2-open"
                                style="font-size:60px;color:#b6bfd2"></i>

                                <h5 class="mt-3">
                                    Belum ada kategori
                                </h5>

                                <p class="text-muted">
                                    Silakan tambahkan kategori pertama Anda.
                                </p>

                                <a href="{{ route('kategori.create') }}"
                                class="btn btn-primary">

                                    <i class="bi bi-plus-circle"></i>

                                    Tambah Kategori

                                </a>

                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kategori->count())
            <div class="mt-3">
                {{ $kategori->links() }}
            </div>
        @endif
    </div>
</div>
@endsection