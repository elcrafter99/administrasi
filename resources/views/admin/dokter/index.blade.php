@extends('layout.app')

@section('title', 'Master Data Dokter')

@section('content')
<!-- Header Section -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Master Data Dokter</h1>
        <p class="text-muted small mb-0">Kelola informasi dokter spesialis, nomor SIP, dan hak akses penugasan klinis.</p>
    </div>
    @role('Super Admin')
        <button class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahDokter">
            <i class="fa-solid fa-user-doctor"></i> Tambah Dokter
        </button>
    @endrole
</div>

<!-- Alert Notifikasi Sesi -->
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <div class="d-flex border-bottom pb-2 mb-2 align-items-center text-danger fw-bold">
            <i class="fa-solid fa-circle-xmark me-2 fs-5"></i> Gagal Menyimpan Data:
        </div>
        <ul class="mb-0 px-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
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

<!-- Card Table Konten -->
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive rounded-4">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light border-bottom text-secondary" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase fw-bold" width="7%">No</th>
                        <th class="py-3 text-uppercase fw-bold" width="15%">Kode Dokter</th>
                        <th class="py-3 text-uppercase fw-bold">Nama Dokter Spesialis</th>
                        <th class="py-3 text-uppercase fw-bold">Bidang Spesialisasi</th>
                        <th class="py-3 text-uppercase fw-bold">SIP (Surat Izin Praktik)</th>
                        <th class="py-3 text-uppercase fw-bold text-center pe-4" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @forelse ($dokters as $index => $dokter)
                        <tr class="border-bottom border-light">
                            <td class="ps-4 text-secondary fw-medium">{{ $index + 1 }}</td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace px-2.5 py-1.5 rounded-2 fw-medium" style="font-size: 0.82rem;">{{ $dokter->kode_dokter }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $dokter->nama_dokter }}</div>
                            </td>
                            <td>
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-1.5 rounded-pill fw-bold" style="font-size: 0.75rem; letter-spacing: 0.3px;">
                                    <i class="fa-solid fa-stethoscope me-1 small"></i> Spesialis {{ $dokter->spesialis }}
                                </span>
                            </td>
                            <td class="text-secondary font-monospace" style="font-size: 0.85rem;">{{ $dokter->sip }}</td>
                            <td class="text-center pe-4">
                                @role('Super Admin')
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-light btn-sm rounded-3 border text-warning shadow-sm-hover" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEditDokter"
                                                data-id="{{ $dokter->id }}"
                                                data-kode="{{ $dokter->kode_dokter }}"
                                                data-nama="{{ $dokter->nama_dokter }}"
                                                data-spesialis="{{ $dokter->spesialis }}"
                                                data-sip="{{ $dokter->sip }}">
                                            <i class="fa-solid fa-user-pen"></i>
                                        </button>
                                        <button class="btn btn-light btn-sm rounded-3 border text-danger shadow-sm-hover" 
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapusDokter"
                                                data-id="{{ $dokter->id }}"
                                                data-kode="{{ $dokter->kode_dokter }}"
                                                data-nama="{{ $dokter->nama_dokter }}">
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
                                <i class="fa-solid fa-user-md-slash fa-2x text-light mb-3"></i>
                                <p class="mb-0 small">Data dokter spesialis belum terdaftar di database.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH DOKTER ================= -->
<div class="modal fade" id="modalTambahDokter" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"> <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('dokter.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom border-light p-4">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="fa-solid fa-plus text-primary"></i> Tambah Dokter Baru & Akun Akses
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12"><small class="text-primary fw-bold text-uppercase tracking-wider">I. Informasi Klinis Dokter</small><hr class="mt-1 mb-2"></div>
                        
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">Kode Dokter</label>
                            <input type="text" name="kode_dokter" class="form-control rounded-3 font-monospace" required placeholder="Contoh: DOK-001" value="{{ old('kode_dokter') }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label text-secondary small fw-bold">Nama Dokter (Lengkap beserta Gelar)</label>
                            <input type="text" name="nama_dokter" class="form-control rounded-3" required placeholder="Contoh: dr. Ahmad, Sp.A" value="{{ old('nama_dokter') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Bidang Spesialisasi</label>
                            <input type="text" name="spesialis" class="form-control rounded-3" required placeholder="Contoh: Anak / Kandungan" value="{{ old('spesialis') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">SIP (Surat Izin Praktik)</label>
                            <input type="text" name="sip" class="form-control rounded-3 font-monospace" required placeholder="Contoh: SIP/449/002/2026" value="{{ old('sip') }}">
                        </div>

                        <div class="col-12 mt-4"><small class="text-primary fw-bold text-uppercase tracking-wider">II. Akun Autentikasi Sistem</small><hr class="mt-1 mb-2"></div>
                        
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Email Login</label>
                            <input type="email" name="email" class="form-control rounded-3" required placeholder="Contoh: dokter.ahmad@sistem.com" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Password Akun</label>
                            <input type="password" name="password" class="form-control rounded-3" required placeholder="Minimal 8 karakter">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-light p-3">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan Dokter & Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL EDIT DOKTER ================= -->
<div class="modal fade" id="modalEditDokter" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formEditDokter" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom border-light p-4">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-pen text-warning"></i> Perbarui Data Dokter
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">Kode Dokter</label>
                            <input type="text" name="kode_dokter" id="edit_kode" class="form-control rounded-3 bg-light text-muted font-monospace fw-bold" readonly required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">Nama Dokter</label>
                            <input type="text" name="nama_dokter" id="edit_nama" class="form-control rounded-3 fw-bold" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">Bidang Spesialisasi</label>
                            <input type="text" name="spesialis" id="edit_spesialis" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">SIP (Surat Izin Praktik)</label>
                            <input type="text" name="sip" id="edit_sip" class="form-control rounded-3 font-monospace" required>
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

<!-- ================= MODAL HAPUS DOKTER ================= -->
<div class="modal fade" id="modalHapusDokter" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formHapusDokter" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body text-center p-5">
                    <div class="text-danger mb-3">
                        <i class="fa-solid fa-circle-exclamation fa-3x"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Hapus Master Data Dokter?</h5>
                    <p class="text-muted small mb-4">
                        Data riwayat pemeriksaan mungkin terpengaruh. Menghapus dokter: <br>
                        <span class="text-dark fw-bold" id="hapus_nama_dokter"></span> 
                        (<span id="hapus_kode_dokter" class="font-monospace text-danger small"></span>)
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
        // Manipulasi Data Modal Edit Dokter
        const modalEdit = document.getElementById('modalEditDokter');
        modalEdit.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            
            const id = button.getAttribute('data-id');
            const kode = button.getAttribute('data-kode');
            const nama = button.getAttribute('data-nama');
            const spesialis = button.getAttribute('data-spesialis');
            const sip = button.getAttribute('data-sip');

            document.getElementById('formEditDokter').action = `/admin/dokter/${id}`;
            
            document.getElementById('edit_kode').value = kode;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_spesialis').value = spesialis;
            document.getElementById('edit_sip').value = sip;
        });

        // Manipulasi Data Modal Hapus Dokter
        const modalHapus = document.getElementById('modalHapusDokter');
        modalHapus.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            
            const id = button.getAttribute('data-id');
            const kode = button.getAttribute('data-kode');
            const nama = button.getAttribute('data-nama');

            document.getElementById('formHapusDokter').action = `/admin/dokter/${id}`;
            document.getElementById('hapus_nama_dokter').textContent = nama;
            document.getElementById('hapus_kode_dokter').textContent = kode;
        });
    });
</script>

<style>
    .rounded-4 { border-radius: 1rem !important; }
    .px-2.5 { padding-left: 0.65rem !important; padding-right: 0.65rem !important; }
    .py-1.5 { padding-top: 0.35rem !important; padding-bottom: 0.35rem !important; }
    
    /* Efek hover bayangan tombol aksi minimalis */
    .shadow-sm-hover:hover {
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        background-color: #ffffff !important;
    }
</style>
@endsection