<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
</head>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <!-- Sidebar Start -->
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between mt-3">

                    <a href="#" class="text-nowrap logo-img">
                        <img src="{{ asset('assets/images/logos/UNR.png') }}" width="180" alt="" />
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <i class="ti ti-x fs-8"></i>
                    </div>
                </div>
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Menu Pengumuman</span>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="{{ route('pengumuman.index') }}" aria-expanded="false">
                                <span>
                                    <i class="ti ti-bell"></i>
                                </span>
                                <span class="hide-menu">Informasi PMB</span>
                            </a>
                        </li>

                        @can('viewTerdaftar', App\Models\Mahasiswa::class)
                            <li class="sidebar-item">
                                <a class="sidebar-link" href="{{ route('admin.mahasiswa-terdaftar.index') }}">
                                    <i class="ti ti-friends"></i> <span class="hide-menu">Mahasiswa Terdaftar</span>
                                </a>
                            </li>
                        @endcan

                        @can('viewAny', App\Models\User::class)
                            <li class="nav-small-cap">
                                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                                <span class="hide-menu">Menu Verifikasi</span>
                            </li>
                        @endcan
                        {{-- Verifikasi Akun --}}
                        @can('viewAny', App\Models\User::class)
                            <li class="sidebar-item">
                                <a class="sidebar-link" href="{{ route('admin.verifikasi.index') }}" aria-expanded="false">
                                    <span>
                                        <i class="ti ti-user-check"></i>
                                    </span>
                                    <span class="hide-menu">Verifikasi Akun</span>
                                </a>
                            </li>
                        @endcan

                        {{-- Verifikasi PMB --}}
                        @can('viewAny', App\Models\User::class)
                            <li class="sidebar-item">
                                <a class="sidebar-link" href="{{ route('admin.verifikasipmb.index') }}"
                                    aria-expanded="false">
                                    <span>
                                        <i class="ti ti-school"></i>
                                    </span>
                                    <span class="hide-menu">Verifikasi PMB</span>
                                </a>
                            </li>
                        @endcan

                        @can('viewAny', App\Models\Mahasiswa::class)
                            <li class="nav-small-cap">
                                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                                <span class="hide-menu">Menu Pendaftaran</span>
                            </li>
                        @endcan

                        {{-- Form Pendaftaran PMB --}}
                        @can('create', App\Models\Mahasiswa::class)
                            <li class="sidebar-item">
                                <a class="sidebar-link" href="{{ route('pmb.form') }}" aria-expanded="false">
                                    <span>
                                        <i class="ti ti-forms"></i>
                                    </span>
                                    <span class="hide-menu">Form Pendaftaran PMB</span>
                                </a>
                            </li>
                        @endcan

                        {{-- Status Saya --}}
                        @can('viewAny', App\Models\Mahasiswa::class)
                            <li class="sidebar-item">
                                <a class="sidebar-link" href="{{ route('user.status') }}" aria-expanded="false">
                                    <span>
                                        <i class="ti ti-report"></i>
                                    </span>
                                    <span class="hide-menu">Status Pendaftaran</span>
                                </a>
                            </li>
                        @endcan

                    </ul>

                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!--  Sidebar End -->
        <!--  Main wrapper -->
        <div class="body-wrapper">
            <!--  Header Start -->
            <header class="app-header">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <ul class="navbar-nav">
                        <li class="nav-item d-block d-xl-none">
                            <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse"
                                href="javascript:void(0)">
                                <i class="ti ti-menu-2"></i>
                            </a>
                        </li>

                    </ul>
                    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                            <li class="nav-item dropdown d-flex align-items-center gap-2">
                                <!-- Tampilkan Nama User -->
                                <span class="fw-semibold d-none d-md-inline">Hi,{{ Auth::user()->name }}!</span>

                                <!-- Foto Profil -->
                                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{ asset('assets/images/profile/user-1.jpg') }}" alt=""
                                        width="35" height="35" class="rounded-circle">
                                </a>

                                <!-- Dropdown Menu -->
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                                    aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="{{ route('profile.edit') }}"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-user fs-6"></i>
                                            <p class="mb-0 fs-3">My Profile</p>
                                        </a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <a href="{{ route('logout') }}"
                                                class="btn btn-outline-primary mx-3 mt-2 d-block"
                                                onclick="event.preventDefault(); this.closest('form').submit();">
                                                Logout
                                            </a>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>

                </nav>
            </header>
            <!--  Header End -->
            <div class="d-flex flex-column min-vh-100">
                @yield('content')
            </div>
            <div class="py-6 px-6 text-center">
                <p class="mb-0 fs-4">Developed by <a href="#" target="_blank"
                        class="pe-1 text-primary text-decoration-underline">Adrian Suparto</a>
            </div>
        </div>

    </div>
    <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
    <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/dist/simplebar.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.show_confirm');
            deleteButtons.forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = this.closest('form');
                    const nama = this.getAttribute('data-nama');

                    Swal.fire({
                        title: `Hapus Data ${nama}?`,
                        text: "Tindakan ini tidak dapat dibatalkan!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#e74c3c",
                        cancelButtonColor: "#f39c12",
                        confirmButtonText: "🔥 YA, HAPUS!",
                        cancelButtonText: "⛔ BATALKAN",
                        reverseButtons: true,
                        buttonsStyling: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

    <script type="text/javascript">
        @if (session('success'))
            Swal.fire({
                title: 'BERHASIL!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: '👍 OKE',
                confirmButtonColor: '#28a745',
            });
        @endif

        @if (session('error'))
            Swal.fire({
                title: '❌ GAGAL!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonText: '⚠️ MENGERTI',
                confirmButtonColor: '#dc3545',
            });
        @endif
    </script>

</body>

</html>
