@extends('layout.app')

@section('title', 'Laporan Administrasi')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-extrabold text-dark">Laporan Administrasi</h3>
            <p class="text-muted small">Rekapitulasi data pendaftaran pasien rawat jalan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.pdf', request()->query()) }}" class="btn btn-danger rounded-3 px-3 shadow-sm" target="_blank">
                <i class="fa-solid fa-file-pdf me-2"></i> PDF
            </a>
            <a href="{{ route('laporan.excel', request()->query()) }}" class="btn btn-success rounded-3 px-3 shadow-sm">
                <i class="fa-solid fa-file-excel me-2"></i> Excel
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="{{ route('laporan.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-secondary">Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control bg-light border-0 rounded-3" value="{{ $tanggalMulai }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-secondary">Sampai</label>
                    <input type="date" name="tanggal_selesai" class="form-control bg-light border-0 rounded-3" value="{{ $tanggalSelesai }}">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-secondary">Jenis Pembayaran</label>
                    <select name="jenis_pasien" class="form-select bg-light border-0 rounded-3">
                        <option value="SEMUA" {{ $jenisPasien == 'SEMUA' ? 'selected' : '' }}>Semua Jenis</option>
                        <option value="BPJS" {{ $jenisPasien == 'BPJS' ? 'selected' : '' }}>BPJS Kesehatan</option>
                        <option value="Tunai" {{ $jenisPasien == 'Tunai' ? 'selected' : '' }}>Tunai (Non-BPJS)</option>
                    </select>
                </div>
                
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-dark w-100 rounded-3 py-2 fw-bold">
                        <i class="fa-solid fa-magnifying-glass me-2"></i> Tampilkan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary small text-uppercase">
                    <tr>
                        <th class="ps-4 py-3">#</th>
                        <th class="py-3">No. Registrasi</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3">Pasien</th>
                        <th class="py-3">Jenis Pembayaran</th> <th class="py-3">Tujuan</th>
                        <th class="py-3 pe-4">Dokter</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($laporans as $index => $lap)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td><span class="badge bg-light text-dark font-monospace">{{ $lap->nomor_registrasi }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($lap->tanggal_daftar)->format('d M Y') }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $lap->pasien->nama_pasien }}</div>
                                <div class="small text-muted font-monospace">RM: {{ $lap->pasien->no_rm }}</div>
                            </td>
                            
                            <td>
                                @if($lap->jenis_pembayaran === 'BPJS')
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 fw-bold">
                                        <i class="fa-solid fa-shield-halved me-1"></i> BPJS
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 fw-bold">
                                        <i class="fa-solid fa-money-bill-wave me-1"></i> Tunai
                                    </span>
                                @endif
                            </td>
                            
                            <td>{{ $lap->poli->nama_poli }}</td>
                            <td class="pe-4">{{ $lap->dokter->nama_dokter }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-folder-open fa-2x mb-3 d-block opacity-50"></i>
                                Tidak ada data yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection