@extends('layout.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-extrabold text-dark mb-1">Edit Pengguna</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ route('user.index') }}" class="text-decoration-none text-primary">Manajemen User</a></li>
                    <li class="breadcrumb-item active text-dark" aria-current="page">Update Data</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="card-body">
                    <form action="{{ route('user.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control form-control-lg bg-light border-0 rounded-3 shadow-none @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Email Resmi</label>
                            <input type="email" name="email" class="form-control form-control-lg bg-light border-0 rounded-3 shadow-none @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- --- TAMBAHKAN BLOK INPUT PASSWORD BARU DI SINI --- --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Password Baru (Opsional)</label>
                            <input type="password" name="password" class="form-control form-control-lg bg-light border-0 rounded-3 shadow-none @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak ingin mengubah password">
                            <small class="text-muted mt-1 d-block" style="font-size: 0.78rem;">
                                <i class="fa-solid fa-circle-info"></i> Minimal 8 karakter. Isi hanya jika ingin mereset password pengguna ini.
                            </small>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Hak Akses (Role)</label>

                            {{-- Skenario 1: Jika user yang diedit ADALAH DOKTER, kunci select option agar tidak bisa diubah --}}
                            @if($user->hasRole('Dokter'))
                                <select name="role" class="form-select form-select-lg bg-light border-0 rounded-3 shadow-none text-muted" border-0 style="pointer-events: none;" readonly required>
                                    <option value="Dokter" selected>Dokter (Kelola via Manajemen Dokter)</option>
                                </select>
                                <small class="text-warning mt-1 d-block">
                                    <i class="fa-solid fa-circle-info"></i> Hak akses Dokter hanya dapat dikelola melalui halaman Master Data Dokter.
                                </small>

                            {{-- Skenario 2: Jika user yang diedit BUKAN DOKTER, tampilkan role lain (kecuali Dokter) --}}
                            @else
                                <select name="role" class="form-select form-select-lg bg-light border-0 rounded-3 shadow-none @error('role') is-invalid @enderror" required>
                                    @foreach($roles as $role)
                                        {{-- Saring agar role 'Dokter' tidak masuk ke dalam daftar pilihan --}}
                                        @if($role->name !== 'Dokter')
                                            <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                {{ ucfirst($role->name) }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            @endif
                            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2 pt-2">
                            <button type="submit" class="btn btn-dark btn-lg px-4 rounded-3 fw-bold">
                                <i class="fa-solid fa-check me-2"></i> Update Perubahan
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
                    <i class="fa-solid fa-user-shield fa-5x text-primary mb-4 opacity-50"></i>
                    <h5 class="fw-bold">Keamanan Akun</h5>
                    <p class="text-muted small w-75 mx-auto">Pastikan data yang dimasukkan akurat karena akses sistem ini sensitif dan mempengaruhi alur operasional.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-extrabold { font-weight: 900; }
    .form-control:focus, .form-select:focus { background-color: #f8f9fa !important; border: 1px solid var(--bs-primary) !important; }
    .card { transition: transform 0.2s; }
</style>
@endsection