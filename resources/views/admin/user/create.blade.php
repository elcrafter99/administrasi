@extends('layout.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-extrabold text-dark mb-1">Tambah Pengguna</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ route('user.index') }}" class="text-decoration-none text-primary">Manajemen User</a></li>
                    <li class="breadcrumb-item active text-dark" aria-current="page">Buat Akun Baru</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="card-body">
                    <form action="{{ route('user.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control form-control-lg bg-light border-0 rounded-3 shadow-none @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Email Resmi</label>
                            <input type="email" name="email" class="form-control form-control-lg bg-light border-0 rounded-3 shadow-none @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="contoh@gmail.com" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg bg-light border-0 rounded-3 shadow-none @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Hak Akses (Role)</label>
                            <select name="role" class="form-select form-select-lg bg-light border-0 rounded-3 shadow-none @error('role') is-invalid @enderror" required>
                                <option value="" selected disabled>Pilih Role Pengguna</option>
                                @foreach($roles as $role)
                                    {{-- Tambahkan kondisi ini untuk menyembunyikan role Dokter --}}
                                    @if($role->name !== 'Dokter')
                                        <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                                    @endif
                                @endforeach
                            </select>
                            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2 pt-2">
                            <button type="submit" class="btn btn-primary btn-lg px-4 rounded-3 fw-bold">
                                <i class="fa-solid fa-user-plus me-2"></i> Simpan Akun
                            </button>
                            <a href="{{ route('user.index') }}" class="btn btn-light btn-lg px-4 rounded-3 fw-bold text-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6 d-none d-lg-block">
            <div class="h-100 d-flex align-items-center justify-content-center p-5 bg-light rounded-4">
                <div class="text-center">
                    <i class="fa-solid fa-user-plus fa-5x text-primary mb-4 opacity-50"></i>
                    <h5 class="fw-bold">Pendaftaran Akun Baru</h5>
                    <p class="text-muted small w-75 mx-auto">Inputkan data personel dengan benar. Akun yang telah dibuat akan segera aktif dan dapat digunakan untuk masuk ke sistem.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-extrabold { font-weight: 900; }
    .form-control:focus, .form-select:focus { background-color: #f8f9fa !important; border: 1px solid var(--bs-primary) !important; }
</style>
@endsection