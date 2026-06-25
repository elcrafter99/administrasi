@extends('layout.app')

@section('title', 'Data Pendaftaran')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Pendaftaran Rawat Jalan</h1>
        <p class="text-muted small mb-0">Kelola nomor antrean, status, dan riwayat pendaftaran.</p>
    </div>
    @if(auth()->user()->hasAnyRole(['Super Admin', 'Petugas Pendaftaran']))
        <a href="{{ route('pendaftaran.create') }}" class="btn btn-success px-4 py-2 rounded-3 fw-semibold shadow-sm d-flex align-items-center gap-2">
            <i class="fa-solid fa-folder-plus"></i> Daftarkan Pasien
        </a>
    @endif
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <div class="d-flex align-items-center text-success fw-semibold small">
            <i class="fa-solid fa-circle-check me-2 fs-5"></i> {{ session('success') }}
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive rounded-4">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light border-bottom text-secondary" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase fw-bold">No. Reg</th>
                        <th class="py-3 text-uppercase fw-bold text-center">Antrean</th>
                        <th class="py-3 text-uppercase fw-bold">Pasien</th>
                        <th class="py-3 text-uppercase fw-bold">Poli & Dokter</th>
                        <th class="py-3 text-uppercase fw-bold">Keluhan</th>
                        <th class="py-3 text-uppercase fw-bold text-center">Status</th>
                        <th class="py-3 text-uppercase fw-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @forelse ($pendaftarans as $daftar)
                        <tr class="border-bottom border-light">
                            <td class="ps-4">
                                <span class="font-monospace text-primary fw-bold bg-primary bg-opacity-10 px-2 py-1 rounded-2" style="font-size: 0.82rem;">
                                    {{ $daftar->nomor_registrasi }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="bg-light border rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 40px; height: 40px;">
                                    <span class="fw-extrabold text-success">{{ $daftar->nomor_antrian }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $daftar->pasien->nama_pasien }}</div>
                                <div class="text-muted small">RM: {{ $daftar->pasien->no_rm }}</div>

                                @if($daftar->jenis_pembayaran === 'BPJS')
                                    <span class="badge bg-success bg-opacity-10 text-success fw-bold" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                        <i class="fa-solid fa-shield-halved me-1"></i> BPJS
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary fw-bold" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                        <i class="fa-solid fa-money-bill-wave me-1"></i> Tunai
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="text-dark fw-semibold small">{{ $daftar->poli->nama_poli }}</div>
                                <div class="text-secondary small">{{ $daftar->dokter->nama_dokter }}</div>
                            </td>
                            <td>
                                <div class="text-muted small" title="{{ $daftar->keluhan }}">
                                    {{ \Illuminate\Support\Str::limit($daftar->keluhan, 25) }}
                                </div>
                            </td>
                            <td class="text-center">
                                {{-- Izinkan Super Admin, Petugas, atau Dokter pemilik pendaftaran tersebut untuk mengubah status --}}
                                @if(auth()->user()->hasAnyRole(['Super Admin', 'Petugas Pendaftaran']) || (auth()->user()->hasRole('Dokter') && auth()->user()->dokter?->id === $daftar->dokter_id))
                                    <form action="{{ route('pendaftaran.updateStatus', $daftar->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <select name="status" class="form-select form-select-sm border-0 shadow-sm fw-bold 
                                            {{ $daftar->status === 'Menunggu' ? 'text-warning bg-warning bg-opacity-10' : '' }}
                                            {{ $daftar->status === 'Diperiksa' ? 'text-info bg-info bg-opacity-10' : '' }}
                                            {{ $daftar->status === 'Selesai' ? 'text-success bg-success bg-opacity-10' : '' }}
                                            {{ $daftar->status === 'Batal' ? 'text-danger bg-danger bg-opacity-10' : '' }}" 
                                            onchange="this.form.submit()">
                                            <option value="Menunggu" {{ $daftar->status === 'Menunggu' ? 'selected' : '' }}>⏳ Menunggu</option>
                                            <option value="Diperiksa" {{ $daftar->status === 'Diperiksa' ? 'selected' : '' }}>🩺 Diperiksa</option>
                                            <option value="Selesai" {{ $daftar->status === 'Selesai' ? 'selected' : '' }}>✅ Selesai</option>
                                            <option value="Batal" {{ $daftar->status === 'Batal' ? 'selected' : '' }}>❌ Batal</option>
                                        </select>
                                    </form>
                                @else
                                    <span class="badge bg-light text-dark">{{ $daftar->status }}</span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('pendaftaran.karcis', $daftar->id) }}" target="_blank" class="btn btn-sm btn-outline-success"><i class="fa-solid fa-ticket"></i></a>
                                    <a href="{{ route('pendaftaran.bukti', $daftar->id) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-print"></i></a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">Belum ada data pendaftaran hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $pendaftarans->links() }}
        </div>
    </div>
</div>

<style>
    .rounded-4 { border-radius: 1rem !important; }
    .fw-extrabold { font-weight: 800; }
</style>
@endsection