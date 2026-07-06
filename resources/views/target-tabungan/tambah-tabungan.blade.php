@extends('layouts.app')

@section('page-title', 'Tambah Tabungan')

@section('content')

<x-page-header
    title="Tambah Tabungan"
    subtitle="Tambahkan saldo ke target tabungan">

    <a href="{{ route('target-tabungan.index') }}"
        class="btn btn-light">

        <i class="bi bi-arrow-left"></i>
        Kembali

    </a>

</x-page-header>

<div class="row">

    <div class="col-lg-4">

        <div class="card panel-card">

            <div class="card-body">

                <h5 class="fw-bold">
                    {{ $target->nama_target }}
                </h5>

                <hr>

                <p class="mb-1 text-muted">
                    Target Nominal
                </p>

                <h4 class="text-primary fw-bold">
                    Rp {{ number_format($target->target_nominal,0,',','.') }}
                </h4>

                <p class="mb-1 text-muted mt-3">
                    Sudah Terkumpul
                </p>

                <h4 class="text-success fw-bold">
                    Rp {{ number_format($target->nominal_terkumpul,0,',','.') }}
                </h4>

                @php

                    $persen = 0;

                    if($target->target_nominal>0){

                        $persen = ($target->nominal_terkumpul/$target->target_nominal)*100;

                    }

                @endphp

                <div class="mt-4">

                    <div class="d-flex justify-content-between">

                        <small>Progress</small>

                        <small>{{ number_format($persen,0) }}%</small>

                    </div>

                    <div class="progress mt-2">

                        <div
                            class="progress-bar"
                            style="width:{{ $persen }}%">

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="card panel-card">

            <div class="card-body">

                <form action="{{ route('target-tabungan.tabungan.store',$target->id) }}"
                    method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Tanggal
                        </label>

                        <input
                            type="date"
                            name="tanggal"
                            class="form-control"
                            value="{{ date('Y-m-d') }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Nominal
                        </label>

                        <input
                            type="text"
                            id="nominal_rupiah"
                            class="form-control"
                            placeholder="Rp 500.000">

                        <input
                            type="hidden"
                            id="nominal"
                            name="nominal">

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Keterangan
                        </label>

                        <textarea
                            name="keterangan"
                            rows="4"
                            class="form-control"
                            placeholder="Contoh: Menabung dari gaji bulan Juni"></textarea>

                    </div>

                    <button
                        class="btn btn-success">

                        <i class="bi bi-piggy-bank"></i>

                        Simpan Tabungan

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection

@section('script')

<script>

const inputRupiah=document.getElementById('nominal_rupiah');
const inputNominal=document.getElementById('nominal');

inputRupiah.addEventListener('input',function(){

    let angka=this.value.replace(/[^0-9]/g,'');

    inputNominal.value=angka;

    this.value=angka
        ?'Rp '+new Intl.NumberFormat('id-ID').format(angka)
        :'';

});

</script>

@endsection