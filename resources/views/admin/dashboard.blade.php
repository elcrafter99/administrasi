@extends('layout.app')

@section('title', 'Dashboard Statistik')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Dashboard</h1>
        <p class="text-muted small mb-0">Selamat datang kembali! Berikut ringkasan aktivitas klinis hari ini.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-light text-dark border p-2 px-3 rounded-3 fw-semibold shadow-sm">
            <i class="fa-solid fa-calendar text-primary me-2"></i>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </span>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-primary border-4">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase tracking-wider fw-bold small">Total Pasien</span>
                    <h3 class="mb-0 fw-extrabold text-dark mt-2">{{ $totalPasien }}</h3>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4">
                    <i class="fa-solid fa-users fa-xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-success border-4">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase tracking-wider fw-bold small">Antrian Hari Ini</span>
                    <h3 class="mb-0 fw-extrabold text-dark mt-2">{{ $antrianHariIni }}</h3>
                </div>
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-4">
                    <i class="fa-solid fa-clipboard-check fa-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-warning border-4">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase tracking-wider fw-bold small">Selesai Diperiksa</span>
                    <h3 class="mb-0 fw-extrabold text-dark mt-2">{{ $antrianSelesai }}</h3>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-4">
                    <i class="fa-solid fa-user-check fa-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-info border-4">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase tracking-wider fw-bold small">Dokter Aktif</span>
                    <h3 class="mb-0 fw-extrabold text-dark mt-2">{{ $totalDokter }}</h3>
                </div>
                <div class="bg-info bg-opacity-10 text-info p-3 rounded-4">
                    <i class="fa-solid fa-user-doctor fa-xl"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex align-items-center">
                <div class="p-2 bg-light rounded-3 me-3">
                    <i class="fa-solid fa-chart-pie text-secondary"></i>
                </div>
                <h5 class="mb-0 fw-bold text-dark">Rasio Jenis Pasien</h5>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-4" style="position: relative; min-height:320px;">
                <canvas id="rasioPasienChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex align-items-center">
                <div class="p-2 bg-light rounded-3 me-3">
                    <i class="fa-solid fa-hospital text-secondary"></i>
                </div>
                <h5 class="mb-0 fw-bold text-dark">Beban Antrian Poliklinik</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="table-responsive" style="max-height: 310px; overflow-y: auto;">
                    <ul class="list-group list-group-flush">
                        @forelse($dataPoli as $poli)
                            @php
                                // Menghitung rasio baris (asumsi batas psikologis antrian padat adalah 20)
                                $maxAntrianEstimasi = 20;
                                $persentase = min((($poli->pendaftaran_count ?? 0) / $maxAntrianEstimasi) * 100, 100);
                                $barColor = $persentase > 75 ? 'bg-danger' : ($persentase > 40 ? 'bg-warning' : 'bg-success');
                            @endphp
                            <li class="list-group-item px-0 py-3 border-bottom border-light">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark">{{ $poli->nama_poli }}</h6>
                                        <small class="text-muted"><i class="fa-solid fa-location-dot me-1 text-danger opacity-70"></i>{{ $poli->lokasi }}</small>
                                    </div>
                                    <span class="fw-bold text-dark fs-6">{{ $poli->pendaftaran_count ?? 0 }} <span class="text-muted fw-normal small">Antrian</span></span>
                                </div>
                                <div class="progress rounded-pill" style="height: 6px;">
                                    <div class="progress-bar {{ $barColor }} rounded-pill" role="progressbar" style="width: {{ $persentase }}%" aria-valuenow="{{ $persentase }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-5 border-0">
                                <i class="fa-solid fa-folder-open fa-2x mb-3 text-light"></i>
                                <p class="mb-0 small">Belum ada data unit poliklinik terdaftar hari ini.</p>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('rasioPasienChart').getContext('2d');
        
        const bpjsData = {{ $kunjunganBpjs ?? 0 }};
        const nonBpjsData = {{ $kunjunganNonBpjs ?? 0 }};

        const finalData = (bpjsData === 0 && nonBpjsData === 0) ? [1, 1] : [bpjsData, nonBpjsData];
        const finalLabels = (bpjsData === 0 && nonBpjsData === 0) ? ['Belum ada data', 'Belum ada data'] : ['Pasien BPJS', 'Pasien NON-BPJS'];
        
        // Menggunakan skema warna yang lebih soft/pastel modern
        const finalColors = (bpjsData === 0 && nonBpjsData === 0) ? ['#f1f3f5', '#e9ecef'] : ['#00b4d8', '#90e0ef'];

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: finalLabels,
                datasets: [{
                    data: finalData,
                    backgroundColor: finalColors,
                    borderWidth: 4,
                    borderColor: '#ffffff',
                    hoverBorderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%', // Membuat lingkaran doughnut lebih tipis & modern
                plugins: { 
                    legend: { 
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: { size: 12, weight: '500' }
                        }
                    },
                    tooltip: {
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                if (bpjsData === 0 && nonBpjsData === 0) return ' 0 Pasien';
                                return ' ' + context.label + ': ' + context.raw + ' Pasien';
                            }
                        }
                    }
                }
            }
        });
    });
</script>

<style>
    /* Tambahan utilitas CSS untuk mempercantik UI */
    .tracking-wider { letter-spacing: 0.05em; }
    .fw-extrabold { font-weight: 800; }
    .rounded-4 { border-radius: 0.85rem !important; }
</style>
@endsection