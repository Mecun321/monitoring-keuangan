@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">Total Saldo</small>
                    <h4 class="fw-bold mt-2 mb-1">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</h4>
                    <small class="text-muted">Saldo saat ini</small>
                </div>
                <div class="icon-box bg-primary-subtle text-primary">💳</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100 bg-success-subtle">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">Total Pemasukan</small>
                    <h4 class="fw-bold mt-2 mb-1 text-success">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</h4>
                    <small class="text-muted">Bulan ini</small>
                </div>
                <div class="icon-box bg-white text-success">📥</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100 bg-danger-subtle">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">Total Pengeluaran</small>
                    <h4 class="fw-bold mt-2 mb-1 text-danger">Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</h4>
                    <small class="text-muted">Bulan ini</small>
                </div>
                <div class="icon-box bg-white text-danger">📤</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100 bg-primary-subtle">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">Sisa Saldo</small>
                    <h4 class="fw-bold mt-2 mb-1 text-primary">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</h4>
                    <small class="text-muted">Bulan ini</small>
                </div>
                <div class="icon-box bg-white text-primary">📊</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card panel-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-1">Grafik Keuangan</h5>
                        <small class="text-muted">Perbandingan pemasukan, pengeluaran, dan saldo</small>
                    </div>
                    <select class="form-select form-select-sm" style="width: 160px;">
                        <option>6 Bulan Terakhir</option>
                        <option>12 Bulan Terakhir</option>
                    </select>
                </div>

                <canvas id="grafikKeuangan" height="120"></canvas>
            </div>
        </div>

        <div class="card panel-card mt-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-1">Transaksi Terbaru</h5>
                        <small class="text-muted">Daftar aktivitas keuangan terakhir</small>
                    </div>
                    <a href="{{ route('transaksi.index') }}" class="text-primary fw-bold text-decoration-none">
                        Lihat semua
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Deskripsi</th>
                                <th>Kategori</th>
                                <th>Jenis</th>
                                <th class="text-end">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transaksiTerbaru as $item)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                                    <td class="fw-semibold">{{ $item->deskripsi }}</td>
                                    <td>{{ $item->kategori->nama ?? '-' }}</td>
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
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card panel-card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Progress Target Tabungan</h5>

                @if ($targetTabungan)
                    @php
                        $persen = $targetTabungan->target_nominal > 0
                            ? ($targetTabungan->nominal_terkumpul / $targetTabungan->target_nominal) * 100
                            : 0;

                        $persen = min($persen, 100);
                    @endphp

                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold">{{ $targetTabungan->nama_target }}</span>
                        <span class="fw-bold">{{ number_format($persen, 0) }}%</span>
                    </div>

                    <div class="progress mb-4" style="height: 12px;">
                        <div class="progress-bar" style="width: {{ $persen }}%; border-radius: 12px;"></div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Terkumpul</small>
                            <h6 class="text-primary fw-bold">
                                Rp {{ number_format($targetTabungan->nominal_terkumpul, 0, ',', '.') }}
                            </h6>
                        </div>

                        <div class="text-end">
                            <small class="text-muted">Target</small>
                            <h6 class="fw-bold">
                                Rp {{ number_format($targetTabungan->target_nominal, 0, ',', '.') }}
                            </h6>
                        </div>
                    </div>

                    <hr>

                    <small class="text-muted">Tanggal Target</small>
                    <p class="mb-0 fw-semibold">
                        {{ $targetTabungan->tanggal_target
                            ? \Carbon\Carbon::parse($targetTabungan->tanggal_target)->translatedFormat('d F Y')
                            : '-' }}
                    </p>
                @else
                    <p class="text-muted mb-0">Belum ada target tabungan.</p>
                @endif
            </div>
        </div>

        <div class="card panel-card mt-4">
            <div class="card-body">
                <h5 class="fw-bold mb-1">Ringkasan Kategori</h5>
                <small class="text-muted">Pengeluaran bulan ini</small>

                <div class="mt-3">
                    <canvas id="kategoriChart" height="190"></canvas>
                </div>

                <div class="mt-3">
                    @forelse ($ringkasanKategori as $item)
                        @php
                            $totalKategori = $ringkasanKategori->sum('total');
                            $persen = $totalKategori > 0 ? ($item->total / $totalKategori) * 100 : 0;
                        @endphp

                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item->kategori->nama ?? 'Tanpa Kategori' }}</span>
                            <strong>
                                {{ number_format($persen, 0) }}%
                                <small class="text-muted">
                                    Rp {{ number_format($item->total, 0, ',', '.') }}
                                </small>
                            </strong>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada pengeluaran bulan ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
const rupiah = (value) => {
    return 'Rp ' + value.toLocaleString('id-ID');
};
const kategoriLabels = @json($ringkasanKategori->map(fn($item) => $item->kategori->nama ?? 'Tanpa Kategori'));
const kategoriData = @json($ringkasanKategori->map(fn($item) => (int) $item->total));
const bulanLabels = @json($bulanLabels);
const dataPemasukan = @json($dataPemasukan);
const dataPengeluaran = @json($dataPengeluaran);
const dataSaldo = @json($dataSaldo);

new Chart(document.getElementById('grafikKeuangan'), {
    data: {
        labels: bulanLabels,
        datasets: [
            {
                type: 'bar',
                label: 'Pemasukan',
                data: dataPemasukan,
                borderWidth: 0,
                borderRadius: 8
            },
            {
                type: 'bar',
                label: 'Pengeluaran',
                data: dataPengeluaran,
                borderWidth: 0,
                borderRadius: 8
            },
            {
                type: 'line',
                label: 'Saldo',
                data: dataSaldo,
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 4
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ' + rupiah(context.raw);
                    }
                }
            }
        },
        scales: {
            y: {
                ticks: {
                    callback: function(value) {
                        return value / 1000000 + ' jt';
                    }
                }
            }
        }
    }
});

new Chart(document.getElementById('kategoriChart'), {
    type: 'doughnut',
    data: {
        labels: kategoriLabels,
        datasets: [{
            data: kategoriData,
            borderWidth: 4
        }]
    },
    options: {
        cutout: '65%',
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.label + ': ' + rupiah(context.raw);
                    }
                }
            }
        }
    }
});
</script>
@endsection