<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Sistem KRS</title>
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

    {{-- Sidebar --}}
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
            <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-graduation-cap"></i></div>
            <div class="sidebar-brand-text mx-3">Sistem KRS</div>
        </a>
        <hr class="sidebar-divider my-0">

        <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Data Master</div>

        <li class="nav-item {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('mahasiswa.index') }}">
                <i class="fas fa-fw fa-user-graduate"></i><span>Data Mahasiswa</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dosen.index') }}">
                <i class="fas fa-fw fa-chalkboard-teacher"></i><span>Data Dosen</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('mata-kuliah.index') }}">
                <i class="fas fa-fw fa-book"></i><span>Data Mata Kuliah</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('tahun-akademik.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('tahun-akademik.index') }}">
                <i class="fas fa-fw fa-calendar-alt"></i><span>Tahun Akademik</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Akademik</div>

        <li class="nav-item {{ request()->routeIs('krs.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('krs.index') }}">
                <i class="fas fa-fw fa-file-alt"></i><span>KRS Mahasiswa</span>
            </a>
        </li>

        @if(Auth::user()->isAdmin())
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Pengaturan</div>

        <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('users.index') }}">
                <i class="fas fa-fw fa-users-cog"></i><span>Manajemen User</span>
            </a>
        </li>
        @endif

        <hr class="sidebar-divider d-none d-md-block">
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>

    </ul>
    {{-- End Sidebar --}}

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            {{-- Topbar --}}
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                {{-- Topbar Search --}}
                <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                               aria-label="Search" aria-describedby="basic-addon2">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <ul class="navbar-nav ml-auto">

                    {{-- Search mobile --}}
                    <li class="nav-item dropdown no-arrow d-sm-none">
                        <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-search fa-fw"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                             aria-labelledby="searchDropdown">
                            <form class="form-inline mr-auto w-100 navbar-search">
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light border-0 small"
                                           placeholder="Search for...">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button">
                                            <i class="fas fa-search fa-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </li>

                    {{-- Alerts --}}
                    <li class="nav-item dropdown no-arrow mx-1">
                        <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-bell fa-fw"></i>
                            @php $krsMenunggu = \App\Models\Krs::where('status','Diajukan')->count(); @endphp
                            @if($krsMenunggu > 0)
                                <span class="badge badge-danger badge-counter">{{ $krsMenunggu }}</span>
                            @endif
                        </a>
                        <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                             aria-labelledby="alertsDropdown">
                            <h6 class="dropdown-header">Notifikasi</h6>
                            @if($krsMenunggu > 0)
                                <a class="dropdown-item d-flex align-items-center" href="{{ route('krs.index', ['status' => 'Diajukan']) }}">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">KRS Menunggu Persetujuan</div>
                                        <span class="font-weight-bold">{{ $krsMenunggu }} KRS berstatus "Diajukan"</span>
                                    </div>
                                </a>
                            @else
                                <div class="dropdown-item text-center text-muted small py-3">Tidak ada notifikasi</div>
                            @endif
                            <a class="dropdown-item text-center small text-gray-500" href="{{ route('krs.index') }}">
                                Lihat Semua KRS
                            </a>
                        </div>
                    </li>

                    <div class="topbar-divider d-none d-sm-block"></div>

                    {{-- User Info --}}
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                {{ Auth::user()->name }}
                            </span>
                            <img class="img-profile rounded-circle" src="{{ asset('assets/img/undraw_profile.svg') }}" width="32">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profil
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                            </a>
                        </div>
                    </li>

                </ul>
            </nav>
            {{-- End Topbar --}}

            <div class="container-fluid">
                <div id="globalFlash"></div>
                @yield('content')
            </div>
        </div>

        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Sistem KRS &copy; {{ date('Y') }}</span>
                </div>
            </div>
        </footer>
    </div>
</div>

<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

{{-- Logout Modal --}}
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Konfirmasi Logout</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Apakah Anda yakin ingin keluar dari sistem?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('assets/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>
<script>
// Global API helpers
const API = '/api/v1';
$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'), 'Accept': 'application/json' } });

function apiFlash(type, msg) {
    const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
    $('#globalFlash').html(`
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            <i class="fas fa-${icon} mr-1"></i> ${msg}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>`);
    $('html,body').animate({ scrollTop: 0 }, 200);
}

function apiShowErrors(formSel, xhr) {
    $(formSel + ' .is-invalid').removeClass('is-invalid');
    $(formSel + ' .api-error').text('');
    if (xhr.status === 422 && xhr.responseJSON?.errors) {
        $.each(xhr.responseJSON.errors, function(field, msgs) {
            const el = $(formSel + ' [name="' + field + '"]');
            el.addClass('is-invalid');
            el.closest('.form-group').find('.api-error').text(msgs[0]);
        });
    }
    apiFlash('danger', xhr.responseJSON?.message || 'Terjadi kesalahan, coba lagi.');
}

function apiPagination(res, cb) {
    if (res.last_page <= 1) return '';
    let html = '<nav class="d-flex align-items-center justify-content-between">';
    html += `<small class="text-muted">Menampilkan ${res.from}–${res.to} dari ${res.total}</small>`;
    html += '<ul class="pagination pagination-sm mb-0">';
    html += `<li class="page-item ${res.current_page==1?'disabled':''}"><a class="page-link" href="#" data-page="${res.current_page-1}">«</a></li>`;
    for (let p = 1; p <= res.last_page; p++) {
        if (p==1||p==res.last_page||Math.abs(p-res.current_page)<=1) {
            html += `<li class="page-item ${p==res.current_page?'active':''}"><a class="page-link" href="#" data-page="${p}">${p}</a></li>`;
        } else if (Math.abs(p-res.current_page)==2) {
            html += '<li class="page-item disabled"><a class="page-link">…</a></li>';
        }
    }
    html += `<li class="page-item ${res.current_page==res.last_page?'disabled':''}"><a class="page-link" href="#" data-page="${res.current_page+1}">»</a></li>`;
    html += '</ul></nav>';
    return html;
}
</script>
@stack('scripts')
</body>
</html>
