@extends('layout.app')

@section('title', 'Ubah Jadwal Dokter')

@section('content')
<div class="pt-4 pb-3 mb-4 border-bottom">
    <h1 class="h3 fw-bold text-dark mb-1">Perbarui Jadwal Praktik</h1>
    <p class="text-muted small mb-0">Ubah alokasi waktu penugasan operasional dokter spesialis pada unit poliklinik tertentu.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <div class="fw-bold text-danger small mb-2"><i class="fa-solid fa-circle-xmark me-2"></i>Validasi Gagal:</div>
        <ul class="mb-0 px-3 small text-secondary">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <form action="{{ url('admin/jadwal/' . $jadwalDokter->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label text-secondary small fw-bold">Dokter Spesialis</label>
                    <select name="dokter_id" class="form-select rounded-3 p-2.5 fw-bold" required>
                        @foreach ($dokters as $dokter)
                            <option value="{{ $dokter->id }}" {{ $jadwalDokter->dokter_id == $dokter->id ? 'selected' : '' }}>
                                {{ $dokter->nama_dokter }} ({{ $dokter->spesialis }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-secondary small fw-bold">Unit Poliklinik</label>
                    <select name="poli_id" class="form-select rounded-3 p-2.5" required>
                        @foreach ($polis as $poli)
                            <option value="{{ $poli->id }}" {{ $jadwalDokter->poli_id == $poli->id ? 'selected' : '' }}>
                                {{ $poli->nama_poli }} - {{ $poli->lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-secondary small fw-bold">Hari Kerja</label>
                    <select name="hari" class="form-select rounded-3 p-2.5 fw-bold text-primary" required>
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                            <option value="{{ $hari }}" {{ $jadwalDokter->hari == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-secondary small fw-bold">Jam Mulai Praktik</label>
                    <input type="text" name="jam_mulai" class="form-control rounded-3 p-2.5 font-monospace" 
                           value="{{ \Carbon\Carbon::parse($jadwalDokter->jam_mulai)->format('H:i') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-secondary small fw-bold">Jam Selesai Praktik</label>
                    <input type="text" name="jam_selesai" class="form-control rounded-3 p-2.5 font-monospace" 
                           value="{{ \Carbon\Carbon::parse($jadwalDokter->jam_selesai)->format('H:i') }}" required>
                </div>

                <div class="col-12 border-top border-light pt-3 mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('jadwal.index') }}" class="btn btn-light rounded-3 px-4 py-2 fw-medium">Kembali</a>
                    <button type="submit" class="btn btn-warning rounded-3 text-white px-4 py-2">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .rounded-4 { border-radius: 1rem !important; }
    .p-2.5 { padding: 0.65rem 0.75rem !important; }
</style>
@endsection