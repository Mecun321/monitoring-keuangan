@extends('layouts.app')

@section('page-title', 'Tambah Pengeluaran')

@section('content')
<x-page-header title="Tambah Pengeluaran" subtitle="Tambahkan data uang keluar">
    <a href="{{ route('pengeluaran.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</x-page-header>

<div class="card panel-card">
    <div class="card-body">
        <form action="{{ route('pengeluaran.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal</label>
                <input type="date" name="tanggal"
                    class="form-control @error('tanggal') is-invalid @enderror"
                    value="{{ old('tanggal', date('Y-m-d')) }}">

                @error('tanggal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategori as $item)
                        <option value="{{ $item->id }}" {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>

                @error('kategori_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nominal</label>

                <input type="text"
                    id="nominal_rupiah"
                    class="form-control @error('nominal') is-invalid @enderror"
                    placeholder="Contoh: Rp 50.000">

                <input type="hidden" name="nominal" id="nominal">

                @error('nominal')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Deskripsi</label>
                <input type="text" name="deskripsi"
                    class="form-control @error('deskripsi') is-invalid @enderror"
                    placeholder="Contoh: Beli sepatu" value="{{ old('deskripsi') }}">

                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-danger">
                <i class="bi bi-save"></i> Simpan
            </button>

            <a href="{{ route('pengeluaran.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
    const inputRupiah = document.getElementById('nominal_rupiah');
    const inputNominal = document.getElementById('nominal');

    inputRupiah.addEventListener('input', function () {
        let angka = this.value.replace(/[^0-9]/g, '');
        inputNominal.value = angka;
        this.value = angka ? 'Rp ' + new Intl.NumberFormat('id-ID').format(angka) : '';
    });
</script>
@endsection