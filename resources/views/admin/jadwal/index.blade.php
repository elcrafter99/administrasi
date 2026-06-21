@extends('layout.app')

@section('title', 'Jadwal Dokter')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Jadwal Praktik Dokter</h1>
        <p class="text-muted small mb-0">Atur manajemen waktu operasional praktik klinis dokter spesialis dan unit poliklinik.</p>
    </div>
    @role('Super Admin')
        <a href="{{ route('jadwal.create') }}" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm d-flex align-items-center gap-2">
            <i class="fa-solid fa-calendar-plus"></i> Tambah Jadwal
        </a>
    @endrole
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
                        <th class="ps-4 py-3 text-uppercase fw-bold" width="6%">No</th>
                        <th class="py-3 text-uppercase fw-bold">Nama Dokter</th>
                        <th class="py-3 text-uppercase fw-bold">Poliklinik</th>
                        <th class="py-3 text-uppercase fw-bold">Hari Praktik</th>
                        <th class="py-3 text-uppercase fw-bold">Jam Operasional</th>
                        <th class="py-3 text-uppercase fw-bold text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @forelse ($jadwals as $index => $jadwal)
                        <tr class="border-bottom border-light">
                            <td class="ps-4 text-secondary fw-medium">{{ $jadwals->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-bold text-dark mb-1">{{ $jadwal->dokter->nama_dokter }}</div>
                                <span class="badge bg-info bg-opacity-10 text-info px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.75rem;">
                                    {{ $jadwal->dokter->spesialis }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2.5 py-1.5 rounded-2 fw-medium">
                                    <i class="fa-solid fa-hospital text-secondary me-1"></i> {{ $jadwal->poli->nama_poli }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1.5 rounded-3 fw-bold text-uppercase" style="font-size: 0.78rem; letter-spacing: 0.5px;">
                                    {{ $jadwal->hari }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1.5 font-monospace text-dark fw-medium" style="font-size: 0.85rem;">
                                    <i class="fa-regular fa-clock text-secondary me-1"></i>
                                    <span>{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}</span>
                                    <span class="text-muted text-opacity-50">-</span>
                                    <span>{{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</span>
                                    <span class="text-secondary small ms-1">WIB</span>
                                </div>
                            </td>
                            <td class="text-center pe-4">
                                @role('Super Admin')
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn btn-light btn-sm rounded-3 border text-warning shadow-sm-hover">
                                            <i class="fa-solid fa-calendar-check"></i>
                                        </a>
                                        <button class="btn btn-light btn-sm rounded-3 border text-danger shadow-sm-hover" 
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapusJadwal"
                                                data-id="{{ $jadwal->id }}"
                                                data-dokter="{{ $jadwal->dokter->nama_dokter }}"
                                                data-hari="{{ $jadwal->hari }}">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </div>
                                @else
                                    <span class="badge bg-light text-muted border px-2.5 py-1.5 rounded-3 fw-medium small">
                                        <i class="fa-solid fa-lock me-1"></i> Terkunci
                                    </span>
                                @endrole
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fa-solid fa-calendar-xmark fa-2x text-light mb-3"></i>
                                <p class="mb-0 small">Master data jadwal praktik dokter belum tersedia.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center p-4 border-top border-light">
            <div class="text-muted small">
                Menampilkan {{ $jadwals->firstItem() ?? 0 }} sampai {{ $jadwals->lastItem() ?? 0 }} dari {{ $jadwals->total() }} data
            </div>
            <div>
                {{ $jadwals->links() }}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapusJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formHapusJadwal" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body text-center p-5">
                    <div class="text-danger mb-3">
                        <i class="fa-solid fa-circle-exclamation fa-3x"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Hapus Jadwal Praktik?</h5>
                    <p class="text-muted small mb-4">
                        Tindakan ini tidak dapat dibatalkan.<br>
                        Dokter: <span class="text-dark fw-bold" id="hapus_info_dokter"></span> <br>Hari: <span id="hapus_info_hari" class="badge bg-light text-danger border fw-bold"></span>
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger rounded-3 px-4">Ya, Hapus Jadwal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalHapus = document.getElementById('modalHapusJadwal');
        modalHapus.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const dokter = button.getAttribute('data-dokter');
            const hari = button.getAttribute('data-hari');

            // Menggunakan URL absolut bawaan window.location agar tereksekusi dengan benar ke server
            const baseUrl = window.location.origin;
            document.getElementById('formHapusJadwal').action = `${baseUrl}/admin/jadwal/${id}`;
            
            document.getElementById('hapus_info_dokter').textContent = dokter;
            document.getElementById('hapus_info_hari').textContent = hari;
        });
    });
</script>

<style>
    .rounded-4 { border-radius: 1rem !important; }
    .shadow-sm-hover:hover { box-shadow: 0 2px 6px rgba(0,0,0,0.08); background-color: #ffffff !important; }
    .pagination { margin-bottom: 0; }
</style>
@endsection