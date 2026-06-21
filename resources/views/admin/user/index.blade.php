@extends('layout.app')

@section('title', 'Manajemen User')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Manajemen Pengguna</h1>
        <p class="text-muted small mb-0">Kelola akun akses sistem, hak akses (roles), dan autentikasi personel operasional.</p>
    </div>
    @role('Super Admin')
        <a href="{{ route('user.create') }}" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm d-flex align-items-center gap-2">
            <i class="fa-solid fa-user-plus"></i> Tambah Akun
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
                        <th class="ps-4 py-3 text-uppercase fw-bold">User / Staff</th>
                        <th class="py-3 text-uppercase fw-bold">Email</th>
                        <th class="py-3 text-uppercase fw-bold">Role</th>
                        <th class="py-3 text-uppercase fw-bold">Dibuat</th>
                        <th class="py-3 text-uppercase fw-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @forelse ($users as $user)
                        <tr class="border-bottom border-light">
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                            </td>
                            <td><span class="text-muted font-monospace small">{{ $user->email }}</span></td>
                            <td>
                                @foreach($user->getRoleNames() as $role)
                                    <span class="badge bg-dark bg-opacity-75 px-2 py-1 rounded-2 fw-medium" style="font-size: 0.75rem;">{{ $role }}</span>
                                @endforeach
                            </td>
                            <td><span class="text-secondary small">{{ $user->created_at->format('d M Y') }}</span></td>
                            <td class="text-center pe-4">
                                @role('Super Admin')
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-light btn-sm border text-warning shadow-sm-hover">
                                            <i class="fa-solid fa-user-pen"></i>
                                        </a>
                                        <button class="btn btn-light btn-sm border text-danger shadow-sm-hover" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalHapusUser" 
                                                data-id="{{ $user->id }}" 
                                                data-name="{{ $user->name }}">
                                            <i class="fa-solid fa-user-slash"></i>
                                        </button>
                                    </div>
                                @else
                                    <span class="text-muted small"><i class="fa-solid fa-lock me-1"></i></span>
                                @endrole
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada akun terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapusUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formHapusUser" method="POST">
                @csrf @method('DELETE')
                <div class="modal-body text-center p-5">
                    <i class="fa-solid fa-triangle-exclamation text-danger fa-3x mb-3"></i>
                    <h5 class="fw-bold">Cabut Akses Pengguna?</h5>
                    <p class="text-muted small">Anda akan menghapus akses untuk: <strong id="userName"></strong></p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light px-4 rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger px-4 rounded-3">Ya, Cabut</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('modalHapusUser').addEventListener('show.bs.modal', function (e) {
        let btn = e.relatedTarget;
        document.getElementById('userName').textContent = btn.getAttribute('data-name');
        document.getElementById('formHapusUser').action = `/admin/user/${btn.getAttribute('data-id')}`;
    });
</script>
@endsection