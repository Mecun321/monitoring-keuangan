@extends('layouts.app')

@section('page-title', 'Tambah Target')

@section('content')
<x-page-header title="Tambah Target Tabungan" subtitle="Tambahkan target tabungan baru">
    <a href="{{ route('target-tabungan.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</x-page-header>

<div class="card panel-card">
    <div class="card-body">
        <form action="{{ route('target-tabungan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Target</label>
                <input type="text" name="nama_target"
                    class="form-control @error('nama_target') is-invalid @enderror"
                    placeholder="Contoh: Liburan Jepang, Laptop Baru"
                    value="{{ old('nama_target') }}">

                @error('nama_target')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Target Nominal</label>

                <input type="text"
                    id="target_nominal_rupiah"
                    class="form-control @error('target_nominal') is-invalid @enderror"
                    placeholder="Contoh: Rp 10.000.000">

                <input type="hidden" name="target_nominal" id="target_nominal">

                @error('target_nominal')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Tanggal Target</label>
                <input type="date" name="tanggal_target"
                    class="form-control @error('tanggal_target') is-invalid @enderror"
                    value="{{ old('tanggal_target') }}">

                @error('tanggal_target')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>

            <a href="{{ route('target-tabungan.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
const inputRupiah = document.getElementById('target_nominal_rupiah');
const inputNominal = document.getElementById('target_nominal');

inputRupiah.addEventListener('input', function () {
    let angka = this.value.replace(/[^0-9]/g, '');
    inputNominal.value = angka;
    this.value = angka ? 'Rp ' + new Intl.NumberFormat('id-ID').format(angka) : '';
});
</script>
@endsection