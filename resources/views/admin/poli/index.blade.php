@extends('layout.app')

@section('title', 'Master Data Poliklinik')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Master Data Poliklinik</h1>
        <p class="text-muted small mb-0 font-sans">Kelola daftar unit layanan poliklinik, pemetaan gedung, dan lokasi operasional rumah sakit.</p>
    </div>
    @role('Super Admin')
        <button class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahPoli">
            <i class="fa-solid fa-square-plus"></i> Tambah Poli
        </button>
    @endrole
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <div class="d-flex align-items-center text-danger fw-bold small mb-1">
            <i class="fa-solid fa-circle-xmark me-2 fs-5"></i> Penyimpanan Gagal!
        </div>
        <p class="mb-0 small text-secondary ps-4">Silakan periksa kembali isian form data poliklinik Anda.</p>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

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
                        <th class="ps-4 py-3 text-uppercase fw-bold" width="8%">No</th>
                        <th class="py-3 text-uppercase fw-bold" width="18%">Kode Poli</th>
                        <th class="py-3 text-uppercase fw-bold">Nama Poliklinik</th>
                        <th class="py-3 text-uppercase fw-bold">Lokasi / Gedung</th>
                        <th class="py-3 text-uppercase fw-bold text-center pe-4" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @forelse ($polis as $index => $poli)
                        <tr class="border-bottom border-light">
                            <td class="ps-4 text-secondary fw-medium">{{ $polis->firstItem() + $index }}</td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace px-2.5 py-1.5 rounded-2 fw-medium" style="font-size: 0.82rem;">{{ $poli->kode_poli }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $poli->nama_poli }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center text-secondary">
                                    <span class="bg-danger bg-opacity-10 text-danger rounded-circle p-1.5 d-inline-flex align-items-center justify-content-center me-2" style="width: 26px; height: 26px;">
                                        <i class="fa-solid fa-location-dot" style="font-size: 0.75rem;"></i>
                                    </span>
                                    <span>{{ $poli->lokasi }}</span>
                                </div>
                            </td>
                            <td class="text-center pe-4">
                                @role('Super Admin')
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-light btn-sm rounded-3 border text-warning shadow-sm-hover" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEditPoli"
                                                data-id="{{ $poli->id }}"
                                                data-kode="{{ $poli->kode_poli }}"
                                                data-nama="{{ $poli->nama_poli }}"
                                                data-lokasi="{{ $poli->lokasi }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button class="btn btn-light btn-sm rounded-3 border text-danger shadow-sm-hover" 
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapusPoli"
                                                data-id="{{ $poli->id }}"
                                                data-kode="{{ $poli->kode_poli }}"
                                                data-nama="{{ $poli->nama_poli }}">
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
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="fa-solid fa-hotel fa-2x text-light mb-3"></i>
                                <p class="mb-0 small">Data unit layanan poliklinik belum tersedia.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center p-4 border-top border-light">
            <div class="text-muted small">
                Menampilkan {{ $polis->firstItem() ?? 0 }} sampai {{ $polis->lastItem() ?? 0 }} dari {{ $polis->total() }} data
            </div>
            <div class="mb-0">
                {{ $polis->links() }}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahPoli" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('poli.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom border-light p-4">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="fa-solid fa-plus text-primary"></i> Tambah Poliklinik
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info d-flex align-items-start gap-2 rounded-3 py-2.5 mb-3 small">
                        <i class="fa-solid fa-circle-info mt-1 fs-6"></i>
                        <span>Kode Poliklinik akan dibuat secara berurutan otomatis oleh sistem internal.</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">Nama Poli</label>
                            <input type="text" name="nama_poli" class="form-control rounded-3" required placeholder="Contoh: Poli Anak / Poli Umum">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">Lokasi / Gedung</label>
                            <input type="text" name="lokasi" class="form-control rounded-3" required placeholder="Contoh: Gedung B Lantai 2">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-light p-3">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditPoli" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formEditPoli" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom border-light p-4">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="fa-solid fa-pen-to-square text-warning"></i> Perbarui Poliklinik
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">Kode Poli</label>
                            <input type="text" id="edit_kode_poli" class="form-control rounded-3 bg-light text-muted font-monospace fw-bold" readonly>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">Nama Poli</label>
                            <input type="text" name="nama_poli" id="edit_nama_poli" class="form-control rounded-3 fw-bold" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">Lokasi / Gedung</label>
                            <input type="text" name="lokasi" id="edit_lokasi_poli" class="form-control rounded-3" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-light p-3">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-3 text-white px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapusPoli" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formHapusPoli" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body text-center p-5">
                    <div class="text-danger mb-3">
                        <i class="fa-solid fa-circle-exclamation fa-3x"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Hapus Data Poliklinik?</h5>
                    <p class="text-muted small mb-4">
                        Tindakan ini permanen. Seluruh jadwal penugasan dokter pada poli ini mungkin terdampak.<br>
                        Poliklinik: <span class="text-dark fw-bold" id="hapus_nama_poli"></span> 
                        (<span id="hapus_kode_poli" class="font-monospace text-danger small"></span>)
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger rounded-3 px-4">Ya, Hapus</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Manipulasi Data Modal Edit Poli
        const modalEdit = document.getElementById('modalEditPoli');
        modalEdit.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            
            document.getElementById('formEditPoli').action = `/admin/poli/${id}`;
            document.getElementById('edit_kode_poli').value = button.getAttribute('data-kode');
            document.getElementById('edit_nama_poli').value = button.getAttribute('data-nama');
            document.getElementById('edit_lokasi_poli').value = button.getAttribute('data-lokasi');
        });

        // Manipulasi Data Modal Hapus Poli
        const modalHapus = document.getElementById('modalHapusPoli');
        modalHapus.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            
            document.getElementById('formHapusPoli').action = `/admin/poli/${id}`;
            document.getElementById('hapus_nama_poli').textContent = button.getAttribute('data-nama');
            document.getElementById('hapus_kode_poli').textContent = button.getAttribute('data-kode');
        });
    });
</script>

<style>
    .rounded-4 { border-radius: 1rem !important; }
    .px-2.5 { padding-left: 0.65rem !important; padding-right: 0.65rem !important; }
    .py-1.5 { padding-top: 0.35rem !important; padding-bottom: 0.35rem !important; }
    .p-1.5 { padding: 0.375rem !important; }
    
    /* Efek hover minimalis shadow pada tombol aksi */
    .shadow-sm-hover:hover {
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        background-color: #ffffff !important;
    }
    
    /* Mengatur style default pagination agar menyatu dengan tema */
    .pagination { margin-bottom: 0; }
    .page-link { border-radius: 0.375rem; margin: 0 2px; border: 1px solid #dee2e6; color: #495057; }
    .page-item.active .page-link { background-color: #0d6efd; border-color: #0d6efd; }
</style>
@endsection