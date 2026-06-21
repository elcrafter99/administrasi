@extends('layout.app')

@section('title', 'Tambah Pendaftaran Baru')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('pendaftaran.index') }}" class="btn btn-outline-secondary me-3"><i class="fa-solid fa-arrow-left"></i></a>
        <div>
            <h1 class="h3 fw-bold text-dark mb-0">Tambah Pendaftaran</h1>
            <p class="text-muted small">Masukkan data pasien untuk pendaftaran rawat jalan.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <form action="{{ route('pendaftaran.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Pilih Pasien</label>
                            <select name="pasien_id" class="form-select rounded-3" required>
                                <option value="">-- Pilih Pasien --</option>
                                @foreach($pasiens as $pasien)
                                    <option value="{{ $pasien->id }}">{{ $pasien->nama_pasien }} ({{ $pasien->no_rm }})</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Daftar</label>
                            <input type="date" name="tanggal_daftar" class="form-control rounded-3" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Poliklinik</label>
                            <select name="poli_id" class="form-select rounded-3" required>
                                <option value="">-- Pilih Poli --</option>
                                @foreach($polis as $poli)
                                    <option value="{{ $poli->id }}">{{ $poli->nama_poli }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Dokter</label>
                            <select name="dokter_id" class="form-select rounded-3" required>
                                <option value="">-- Pilih Dokter --</option>
                                @foreach($dokters as $dokter)
                                    <option value="{{ $dokter->id }}">{{ $dokter->nama_dokter }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold d-block mb-2">Jenis Pembayaran</label>
                            
                            <div class="d-flex gap-4 align-items-center mb-1">
                                <div class="form-check">
                                    <input class="form-check-input border-secondary" type="radio" name="jenis_pembayaran" id="pembayaran_bpjs" value="BPJS" required>
                                    <label class="form-check-label fw-semibold text-dark" for="pembayaran_bpjs" style="cursor: pointer;">
                                        BPJS Kesehatan
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input border-secondary" type="radio" name="jenis_pembayaran" id="pembayaran_tunai" value="Tunai" checked required>
                                    <label class="form-check-label fw-semibold text-dark" for="pembayaran_tunai" style="cursor: pointer;">
                                        Tunai (Non-BPJS)
                                    </label>
                                </div>
                            </div>
                            
                            <div class="form-text text-muted fst-italic" style="font-size: 0.85rem;">
                                *Pilih Tunai untuk pasien umum/non-BPJS.
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Keluhan</label>
                        <textarea name="keluhan" class="form-control rounded-3" rows="3" placeholder="Masukkan keluhan pasien..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('pendaftaran.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-success px-4 fw-bold">
                            <i class="fa-solid fa-save me-2"></i> Simpan Pendaftaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection