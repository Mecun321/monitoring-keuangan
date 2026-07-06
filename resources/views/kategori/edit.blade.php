@extends('layouts.app')

@section('page-title', 'Edit Kategori')

@section('content')

<x-page-header
    title="Edit Kategori"
    subtitle="Ubah data kategori pemasukan atau pengeluaran">

    <a href="{{ route('kategori.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>

</x-page-header>

<div class="card panel-card">
    <div class="card-body">

        <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="nama"
                    class="form-control @error('nama') is-invalid @enderror"
                    value="{{ old('nama', $kategori->nama) }}"
                    placeholder="Contoh : Gaji, Belanja, Transportasi">

                @error('nama')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Jenis Kategori
                </label>

                <select
                    name="jenis"
                    class="form-select @error('jenis') is-invalid @enderror">

                    <option value="">-- Pilih Jenis --</option>

                    <option
                        value="pemasukan"
                        {{ old('jenis', $kategori->jenis) == 'pemasukan' ? 'selected' : '' }}>
                        Pemasukan
                    </option>

                    <option
                        value="pengeluaran"
                        {{ old('jenis', $kategori->jenis) == 'pengeluaran' ? 'selected' : '' }}>
                        Pengeluaran
                    </option>

                </select>

                @error('jenis')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="d-flex gap-2">

                <button class="btn btn-primary">
                    <i class="bi bi-check-circle"></i>
                    Update Kategori
                </button>

                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
                    Batal
                </a>

            </div>

        </form>

    </div>
</div>

@endsection