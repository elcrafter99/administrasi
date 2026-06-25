<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Administrasi Rawat Jalan - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #1e2229;
            --sidebar-hover: rgba(255, 255, 255, 0.06);
            --sidebar-active-grad: linear-gradient(135deg, #0d6efd, #0a58ca);
            --body-bg: #f4f6f9;
        }

        body { 
            overflow-x: hidden; 
            background-color: var(--body-bg); 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Modern Sidebar Layout */
        .sidebar { 
            min-height: 100vh; 
            background-color: var(--sidebar-bg); 
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
            z-index: 100;
        }
        
        .sidebar-brand {
            font-size: 1.15rem;
            letter-spacing: 0.5px;
        }

        /* Nav Links styling */
        .sidebar .nav-link { 
            color: rgba(255, 255, 255, 0.65); 
            font-weight: 500;
            font-size: 0.92rem;
            padding: 0.75rem 1rem !important;
            transition: all 0.25s ease-in-out; 
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link i {
            width: 24px;
            font-size: 1.05rem;
            opacity: 0.8;
            transition: transform 0.25s ease;
        }

        /* Hover State */
        .sidebar .nav-link:hover { 
            color: #ffffff !important; 
            background-color: var(--sidebar-hover);
            padding-left: 1.25rem !important; /* Efek geser lembut */
        }
        
        .sidebar .nav-link:hover i {
            transform: scale(1.1);
        }

        /* Active State */
        .sidebar .nav-link.active { 
            color: #ffffff !important; 
            background: var(--sidebar-active-grad) !important;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25);
            padding-left: 1.25rem !important;
        }

        .sidebar .nav-link.active i {
            opacity: 1;
        }

        /* User Profile Section di Sidebar */
        .sidebar-user {
            background-color: rgba(0, 0, 0, 0.15);
        }

        /* Custom Scrollbar untuk Sidebar jika menu sangat banyak */
        .position-sticky {
            height: calc(100vh - 40px);
            overflow-y: auto;
            display: flex;
            flex-column;
            justify-content: space-between;
        }
        .position-sticky::-webkit-scrollbar {
            width: 4px;
        }
        .position-sticky::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.1);
            border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3 d-flex flex-column justify-content-between">
            <div class="position-sticky d-flex flex-column h-100 justify-content-between">
                
                <div>
                    <div class="sidebar-brand text-white fw-bold py-3 mb-3 text-center border-bottom border-secondary border-opacity-25 d-flex align-items-center justify-content-center gap-2">
                        <div class="bg-primary p-2 rounded-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 35px; height: 35px;">
                            <i class="fa-solid fa-hospital-user text-white fs-5"></i>
                        </div>
                        <span class="text-white">SIM<span class="text-primary">-</span>RJ</span>
                    </div>

                    <ul class="nav flex-column gap-1 mt-2">
                        <li class="nav-item">
                            <a class="nav-link rounded-3 {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fa-solid fa-chart-pie me-2"></i>Dashboard
                            </a>
                        </li>

                        <li class="nav-item mt-3 px-3 text-uppercase text-muted fw-bold small" style="font-size: 0.7rem; letter-spacing: 1px;">Data Utama</li>
                        <li class="nav-item">
                            <a class="nav-link rounded-3 {{ Request::is('admin/pasien*') ? 'active' : '' }}" href="{{ route('pasien.index') }}">
                                <i class="fa-solid fa-users me-2"></i>Data Pasien
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-3 {{ Request::is('admin/dokter*') ? 'active' : '' }}" href="{{ route('dokter.index') }}">
                                <i class="fa-solid fa-user-doctor me-2"></i>Data Dokter
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-3 {{ Request::is('admin/poli*') ? 'active' : '' }}" href="{{ route('poli.index') }}">
                                <i class="fa-solid fa-layer-group me-2"></i>Data Poli
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-3 {{ Request::is('admin/jadwal*') ? 'active' : '' }}" href="{{ route('jadwal.index') }}">
                                <i class="fa-solid fa-calendar-days me-2"></i>Jadwal Dokter
                            </a>
                        </li>

                        @role('Super Admin|Petugas Pendaftaran|Dokter')
                        <li class="nav-item mt-3 px-3 text-uppercase text-muted fw-bold small" style="font-size: 0.7rem; letter-spacing: 1px;">Transaksi</li>
                        <li class="nav-item">
                            <a class="nav-link rounded-3 {{ Request::is('admin/pendaftaran*') ? 'active' : '' }}" href="{{ route('pendaftaran.index') }}">
                                <i class="fa-solid fa-receipt me-2"></i>Pendaftaran
                            </a>
                        </li>
                        @endrole

                        @role('Super Admin|Direktur')
                        <li class="nav-item">
                            <a class="nav-link rounded-3 {{ Request::is('admin/laporan*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                                <i class="fa-solid fa-file-invoice me-2"></i>Laporan
                            </a>
                        </li>
                        @endrole

                        @role('Super Admin')
                        <li class="nav-item mt-3 px-3 text-uppercase text-muted fw-bold small" style="font-size: 0.7rem; letter-spacing: 1px;">Sistem</li>
                        <li class="nav-item">
                            <a class="nav-link rounded-3 {{ Request::is('admin/user*') ? 'active' : '' }}" href="{{ route('user.index') }}">
                                <i class="fa-solid fa-sliders me-2"></i>Manajemen User
                            </a>
                        </li>
                        @endrole
                    </ul>
                </div>

                <div class="mt-auto">
                    <div class="sidebar-user p-3 rounded-3 d-flex align-items-center gap-3 mb-3 border border-secondary border-opacity-10">
                        <div class="bg-secondary bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center text-white font-semibold" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-user-gear text-light"></i>
                        </div>
                        <div class="overflow-hidden">
                            <h6 class="text-white mb-0 small fw-bold text-truncate">{{ Auth::user()->name ?? 'Administrator' }}</h6>
                            <small class="text-white text-uppercase" style="font-size: 0.72rem;">{{ Auth::user()->roles->first()->name ?? 'Staff Admin' }}</small>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="d-grid">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm border-0 py-2 rounded-3 text-start d-flex align-items-center gap-2">
                            <i class="fa-solid fa-right-from-bracket"></i> Keluar Aplikasi
                        </button>
                    </form>
                </div>

            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                    <i class="fa-solid fa-circle-check text-success me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                    <i class="fa-solid fa-circle-exclamation text-danger me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>