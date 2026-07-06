@extends('layouts.app')

@section('page-title', 'Edit Setoran')

@section('content')
<x-page-header title="Edit Setoran Tabungan" subtitle="Ubah data setoran target tabungan">
    <a href="{{ route('target-tabungan.show', $detail->target_tabungan_id) }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</x-page-header>

<div class="card panel-card">
    <div class="card-body">
        <form action="{{ route('tabungan.update', $detail->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal</label>
                <input type="date" name="tanggal"
                    class="form-control @error('tanggal') is-invalid @enderror"
                    value="{{ old('tanggal', $detail->tanggal) }}">

                @error('tanggal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nominal</label>

                <input type="text"
                    id="nominal_rupiah"
                    class="form-control @error('nominal') is-invalid @enderror"
                    value="Rp {{ number_format(old('nominal', $detail->nominal), 0, ',', '.') }}">

                <input type="hidden"
                    name="nominal"
                    id="nominal"
                    value="{{ old('nominal', $detail->nominal) }}">

                @error('nominal')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Keterangan</label>
                <textarea name="keterangan" rows="4"
                    class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $detail->keterangan) }}</textarea>

                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Update Setoran
            </button>

            <a href="{{ route('target-tabungan.show', $detail->target_tabungan_id) }}" class="btn btn-secondary">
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