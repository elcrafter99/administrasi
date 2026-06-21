@extends('layout.app')

@section('title', 'Data Pasien')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Manajemen Pasien</h1>
        <p class="text-muted small mb-0">Kelola master data rekam medis dan kepesertaan pasien rawat jalan.</p>
    </div>
    <button class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahPasien">
        <i class="fa-solid fa-user-plus"></i> Tambah Pasien
    </button>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <div class="d-flex border-bottom pb-2 mb-2 align-items-center text-danger fw-bold">
            <i class="fa-solid fa-circle-xmark me-2 fs-5"></i> Penyimpanan Gagal!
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

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive rounded-4">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light border-bottom text-secondary" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase fw-bold">No. RM</th>
                        <th class="py-3 text-uppercase fw-bold">NIK</th>
                        <th class="py-3 text-uppercase fw-bold">Nama Pasien</th>
                        <th class="py-3 text-uppercase fw-bold text-center">L/P</th>
                        <th class="py-3 text-uppercase fw-bold">No. HP</th>
                        <th class="py-3 text-uppercase fw-bold">Jenis Pasien</th>
                        <th class="py-3 text-uppercase fw-bold">No. BPJS</th>
                        <th class="py-3 text-uppercase fw-bold text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @forelse ($pasiens as $pasien)
                        <tr class="border-bottom border-light">
                            <td class="ps-4">
                                <span class="badge bg-light text-dark border font-monospace px-2.5 py-1.5 rounded-2 fw-medium" style="font-size: 0.82rem;">{{ $pasien->no_rm }}</span>
                            </td>
                            <td class="text-secondary font-monospace">{{ $pasien->nik }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $pasien->nama_pasien }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-opacity-10 {{ $pasien->jenis_kelamin === 'L' ? 'bg-primary text-primary' : 'bg-danger text-danger' }} rounded-circle p-2 px-2.5 small fw-bold">
                                    {{ $pasien->jenis_kelamin }}
                                </span>
                            </td>
                            <td class="text-secondary">{{ $pasien->no_hp }}</td>
                            <td>
                                <span class="badge {{ $pasien->jenis_pasien === 'BPJS' ? 'bg-success bg-opacity-10 text-success' : 'bg-info bg-opacity-10 text-info' }} px-3 py-1.5 rounded-pill fw-bold" style="font-size: 0.75rem;">
                                    {{ $pasien->jenis_pasien }}
                                </span>
                            </td>
                            <td class="text-secondary font-monospace">{{ $pasien->nomor_bpjs ?? '-' }}</td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-light btn-sm rounded-3 border text-warning shadow-sm-hover" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditPasien"
                                            data-id="{{ $pasien->id }}"
                                            data-norm="{{ $pasien->no_rm }}"
                                            data-nik="{{ $pasien->nik }}"
                                            data-nama="{{ $pasien->nama_pasien }}"
                                            data-jk="{{ $pasien->jenis_kelamin }}"
                                            data-tempat="{{ $pasien->tempat_lahir }}"
                                            data-tanggal="{{ $pasien->tanggal_lahir }}"
                                            data-alamat="{{ $pasien->alamat }}"
                                            data-nohp="{{ $pasien->no_hp }}"
                                            data-jenis="{{ $pasien->jenis_pasien }}"
                                            data-bpjs="{{ $pasien->nomor_bpjs }}">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button class="btn btn-light btn-sm rounded-3 border text-danger shadow-sm-hover" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalHapusPasien"
                                            data-id="{{ $pasien->id }}"
                                            data-nama="{{ $pasien->nama_pasien }}"
                                            data-norm="{{ $pasien->no_rm }}">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="fa-solid fa-users-slash fa-2x text-light mb-3"></i>
                                <p class="mb-0 small">Tidak ada data pasien yang terdaftar di database.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-4 px-1">
    <small class="text-muted">Menampilkan halaman {{ $pasiens->currentPage() }} dari {{ $pasiens->lastPage() }}</small>
    <div>
        {{ $pasiens->links() }}
    </div>
</div>

<div class="modal fade" id="modalTambahPasien" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('pasien.store') }}" method="POST">
                @csrf
                
                @php
                    $lastPasien = \App\Models\Pasien::latest('id')->first();
                    $nextNoRm = !$lastPasien ? 'RM-000001' : 'RM-' . str_pad(((int) substr($lastPasien->no_rm, 3)) + 1, 6, '0', STR_PAD_LEFT);
                @endphp
                <input type="hidden" name="no_rm" value="{{ $nextNoRm }}">

                <div class="modal-header border-bottom border-light p-4">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-plus text-primary"></i> Tambah Pasien Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert bg-primary bg-opacity-10 text-primary border-0 rounded-3 py-2 px-3 mb-4 small d-flex align-items-center gap-2">
                        <i class="fa-solid fa-circle-info"></i> <span><strong>No. RM Otomatis:</strong> Pasien baru diset dengan Kode <span class="badge bg-primary font-monospace fs-7">{{ $nextNoRm }}</span></span>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">Nomor Induk Kependudukan (NIK)</label>
                            <input type="text" name="nik" class="form-control rounded-3" required placeholder="Contoh: 3515xxxxxxxxxxxx">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label text-secondary small fw-bold">Nama Lengkap Pasien</label>
                            <input type="text" name="nama_pasien" class="form-control rounded-3" required placeholder="Nama lengkap sesuai KTP">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select rounded-3" required>
                                <option value="">-- Pilih Kelamin --</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control rounded-3" required placeholder="Kota kelahiran">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">Alamat Rumah Domisili</label>
                            <textarea name="alamat" class="form-control rounded-3" rows="2" required placeholder="Nama jalan, RT/RW, Kecamatan, Kota"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control rounded-3" required placeholder="Contoh: 081234567xxx">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">Jenis Kepesertaan</label>
                            <select name="jenis_pasien" id="tambah_jenis_pasien" class="form-select rounded-3" required>
                                <option value="NON-BPJS">NON-BPJS / UMUM</option>
                                <option value="BPJS">BPJS KESEHATAN</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">No. BPJS</label>
                            <input type="text" name="nomor_bpjs" id="tambah_nomor_bpjs" class="form-control rounded-3" placeholder="Terkunci untuk Umum" disabled>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-light p-3">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan Data Pasien</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditPasien" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formEditPasien" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom border-light p-4">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-pen text-warning"></i> Perbarui Data Pasien
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">No. Rekam Medis (RM)</label>
                            <input type="text" name="no_rm" id="edit_norm" class="form-control rounded-3 bg-light text-muted fw-bold" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Nomor Induk Kependudukan (NIK)</label>
                            <input type="text" name="nik" id="edit_nik" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label text-secondary small fw-bold">Nama Lengkap Pasien</label>
                            <input type="text" name="nama_pasien" id="edit_nama" class="form-control rounded-3 fw-bold" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="edit_jk" class="form-select rounded-3" required>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="edit_tempat" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="edit_tanggal" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">Alamat Rumah Domisili</label>
                            <textarea name="alamat" id="edit_alamat" class="form-control rounded-3" rows="2" required></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" id="edit_nohp" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">Jenis Kepesertaan</label>
                            <select name="jenis_pasien" id="edit_jenis" class="form-select rounded-3" required>
                                <option value="NON-BPJS">NON-BPJS</option>
                                <option value="BPJS">BPJS</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">No. BPJS</label>
                            <input type="text" name="nomor_bpjs" id="edit_bpjs" class="form-control rounded-3">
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

<div class="modal fade" id="modalHapusPasien" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formHapusPasien" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body text-center p-5">
                    <div class="text-danger mb-3">
                        <i class="fa-solid fa-circle-exclamation fa-3x animate-bounce"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Hapus Rekam Medis Pasien?</h5>
                    <p class="text-muted small mb-4">
                        Tindakan ini tidak bisa dibatalkan. Menghapus pasien: <br>
                        <span class="text-dark fw-bold" id="hapus_nama_pasien"></span> 
                        (<span id="hapus_no_rm" class="font-monospace text-danger small"></span>)
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger rounded-3 px-4">Ya, Hapus Permanen</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Logika Kunci Otomatis Input No BPJS pada Form Tambah
        const tambahJenis = document.getElementById('tambah_jenis_pasien');
        const tambahBpjs = document.getElementById('tambah_nomor_bpjs');
        
        tambahJenis.addEventListener('change', function() {
            if(this.value === 'BPJS') {
                tambahBpjs.removeAttribute('disabled');
                tambahBpjs.setAttribute('required', 'true');
                tambahBpjs.placeholder = "Masukkan 13 digit nomor kartu";
            } else {
                tambahBpjs.setAttribute('disabled', 'true');
                tambahBpjs.removeAttribute('required');
                tambahBpjs.placeholder = "Terkunci untuk Umum";
                tambahBpjs.value = '';
            }
        });

        // 2. Logika Kunci Otomatis Input No BPJS pada Form Edit
        const editJenis = document.getElementById('edit_jenis');
        const editBpjs = document.getElementById('edit_bpjs');
        
        editJenis.addEventListener('change', function() {
            if(this.value === 'BPJS') {
                editBpjs.removeAttribute('disabled');
                editBpjs.setAttribute('required', 'true');
            } else {
                editBpjs.setAttribute('disabled', 'true');
                editBpjs.removeAttribute('required');
                editBpjs.value = '';
            }
        });

        // 3. Pengisian Data Dinamis pada Modal Edit Pasien
        const modalEdit = document.getElementById('modalEditPasien');
        modalEdit.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            
            const id = button.getAttribute('data-id');
            const norm = button.getAttribute('data-norm');
            const nik = button.getAttribute('data-nik');
            const nama = button.getAttribute('data-nama');
            const jk = button.getAttribute('data-jk');
            const tempat = button.getAttribute('data-tempat');
            const tanggal = button.getAttribute('data-tanggal');
            const alamat = button.getAttribute('data-alamat');
            const nohp = button.getAttribute('data-nohp');
            const jenis = button.getAttribute('data-jenis');
            const bpjs = button.getAttribute('data-bpjs');

            document.getElementById('formEditPasien').action = `/admin/pasien/${id}`;
            
            document.getElementById('edit_norm').value = norm;
            document.getElementById('edit_nik').value = nik;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_jk').value = jk;
            document.getElementById('edit_tempat').value = tempat;
            document.getElementById('edit_tanggal').value = tanggal;
            document.getElementById('edit_alamat').value = alamat;
            document.getElementById('edit_nohp').value = nohp;
            document.getElementById('edit_jenis').value = jenis;
            document.getElementById('edit_bpjs').value = bpjs ?? '';

            if(jenis === 'BPJS') {
                editBpjs.removeAttribute('disabled');
            } else {
                editBpjs.setAttribute('disabled', 'true');
            }
        });

        // 4. Pengisian Data Dinamis pada Modal Hapus Pasien
        const modalHapus = document.getElementById('modalHapusPasien');
        modalHapus.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');
            const norm = button.getAttribute('data-norm');

            document.getElementById('formHapusPasien').action = `/admin/pasien/${id}`;
            document.getElementById('hapus_nama_pasien').textContent = nama;
            document.getElementById('hapus_no_rm').textContent = norm;
        });
    });
</script>

<style>
    .rounded-4 { border-radius: 1rem !important; }
    .px-2.5 { padding-left: 0.65rem !important; padding-right: 0.65rem !important; }
    .py-1.5 { padding-top: 0.35rem !important; padding-bottom: 0.35rem !important; }
    .fs-7 { font-size: 0.8rem !important; }
    
    /* Efek hover bayangan tombol aksi minimalis */
    .shadow-sm-hover:hover {
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        background-color: #ffffff !important;
    }
</style>
@endsection