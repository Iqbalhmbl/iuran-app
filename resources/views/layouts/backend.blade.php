<!doctype html>
<html lang="en" data-pc-preset="preset-1" data-pc-sidebar-caption="true" data-pc-direction="ltr" dir="ltr" data-pc-theme="light">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Datta Able dashboard" />
    <meta name="keywords" content="dashboard, admin" />
    <meta name="author" content="CodedThemes" />

    <title>@yield('title','Dashboard')</title>

    <link rel="icon" href="{{ asset('logo.png') }}" type="image/x-icon" />
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/fonts/phosphor/duotone/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link" />

    <style>
      .avatar {
        display: inline-block;
        width: 48px;
        height: 48px;
      }
      .avatar-lg {
        width: 56px;
        height: 56px;
      }
      .avatar-title {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        font-size: 1.25rem;
        font-weight: 600;
      }
      .profile-notification-scroll {
        max-height: calc(100vh - 225px);
        overflow-y: auto;
      }
      .dropdown-item {
        display: block;
        width: 100%;
        padding: 0.5rem 1rem;
        clear: both;
        font-weight: 400;
        text-align: inherit;
        text-decoration: none;
        white-space: nowrap;
        background-color: transparent;
        border: 0;
        transition: all 0.3s ease;
      }
      .dropdown-item:hover {
        background-color: rgba(0, 0, 0, 0.05);
      }
      .text-danger {
        color: #dc3545 !important;
      }
      .text-muted {
        color: #6c757d !important;
      }
      .bg-primary {
        background-color: #4680ff !important;
      }
      .badge {
        display: inline-block;
        padding: 0.25em 0.5em;
        font-size: 0.75em;
        font-weight: 600;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.25rem;
      }
      #logout-form button {
        cursor: pointer;
      }
    </style>

    @stack('styles')
  </head>
  <body>
    <div class="loader-bg fixed inset-0 bg-white dark:bg-themedark-cardbg z-[1034]">
      <div class="loader-track h-[5px] w-full inline-block absolute overflow-hidden top-0">
        <div class="loader-fill w-[300px] h-[5px] bg-primary-500 absolute top-0 left-0 animate-[hitZak_0.6s_ease-in-out_infinite_alternate]"></div>
      </div>
    </div>

    <!-- Sidebar (kept from template) -->
    <nav class="pc-sidebar">
      <div class="navbar-wrapper">
          <div class="m-header flex items-center py-4 px-6 h-header-height">
          <a href="#" class="b-brand flex items-center gap-3">
            <img src="{{ asset('logo.png') }}" class="img-fluid logo logo-lg" alt="logo" />
            <img src="{{ asset('logo.png') }} }}" class="img-fluid logo logo-sm" alt="logo" />
          </a>
        </div>
        <div class="navbar-content h-[calc(100vh_-_74px)] py-2.5">
          <ul class="pc-navbar">
            @auth
              @if(auth()->user()->role === 'admin')
                <!-- Admin Menu -->
                <li class="pc-item pc-caption"><label>Admin Panel</label></li>
                <li class="pc-item">
                  <a href="{{ route('admin.dashboard') }}" class="pc-link">
                    <span class="pc-micon"><i data-feather="home"></i></span>
                    <span class="pc-mtext">Dashboard</span>
                  </a>
                </li>
                <li class="pc-item">
                  <a href="{{ route('admin.umat.index') }}" class="pc-link">
                    <span class="pc-micon"><i data-feather="users"></i></span>
                    <span class="pc-mtext">Kelola Umat</span>
                  </a>
                </li>
                <li class="pc-item">
                  <a href="{{ route('admin.bendahara.index') }}" class="pc-link">
                    <span class="pc-micon"><i data-feather="user-check"></i></span>
                    <span class="pc-mtext">Kelola Bendahara</span>
                  </a>
                </li>
                <li class="pc-item">
                  <a href="{{ route('wilayah.index') }}" class="pc-link">
                    <span class="pc-micon"><i data-feather="map"></i></span>
                    <span class="pc-mtext">Wilayah</span>
                  </a>
                </li>
                <li class="pc-item">
                  <a href="{{ route('lingkungan.index') }}" class="pc-link">
                    <span class="pc-micon"><i data-feather="layers"></i></span>
                    <span class="pc-mtext">Lingkungan</span>
                  </a>
                </li>
                <li class="pc-item">
                  <a href="{{ route('riwayat-pembayaran.index') }}" class="pc-link">
                    <span class="pc-micon"><i data-feather="clock"></i></span>
                    <span class="pc-mtext">Riwayat Pembayaran</span>
                  </a>
                </li>
                <li class="pc-item">
                  <a href="{{ route('iuran.index') }}" class="pc-link">
                    <span class="pc-micon"><i data-feather="file-text"></i></span>
                    <span class="pc-mtext">Rekap</span>
                  </a>
                </li>
              @elseif(auth()->user()->role === 'bendahara')
                <!-- Bendahara Menu -->
                <li class="pc-item pc-caption"><label>Bendahara Panel</label></li>
                <li class="pc-item">
                  <a href="{{ route('bendahara.dashboard') }}" class="pc-link">
                    <span class="pc-micon"><i data-feather="home"></i></span>
                    <span class="pc-mtext">Dashboard</span>
                  </a>
                </li>
                <li class="pc-item">
                  <a href="{{ route('bendahara.verification.list') }}" class="pc-link">
                    <span class="pc-micon"><i data-feather="check-square"></i></span>
                    <span class="pc-mtext">Verifikasi Pembayaran</span>
                  </a>
                </li>
                <li class="pc-item">
                  <a href="{{ route('bendahara.export.excel', ['month' => date('m'), 'year' => date('Y')]) }}" class="pc-link">
                    <span class="pc-micon"><i data-feather="download"></i></span>
                    <span class="pc-mtext">Export Excel</span>
                  </a>
                </li>
              @else
                <!-- Fallback Menu -->
                <li class="pc-item pc-caption"><label>Menu</label></li>
                <li class="pc-item">
                  <a href="{{ route('home') }}" class="pc-link">
                    <span class="pc-micon"><i data-feather="home"></i></span>
                    <span class="pc-mtext">Dashboard</span>
                  </a>
                </li>
              @endif
            @endauth
          </ul>
        </div>
      </div>
    </nav>

    <!-- Header -->
    <header class="pc-header">
      <div class="header-wrapper flex max-sm:px-[15px] px-[25px] grow">
        <div class="me-auto pc-mob-drp">
          <ul class="inline-flex *:min-h-header-height *:inline-flex *:items-center">
            <li class="pc-h-item pc-sidebar-collapse max-lg:hidden lg:inline-flex">
              <a href="#" class="pc-head-link" id="sidebar-hide"><i data-feather="menu"></i></a>
            </li>
            <li class="dropdown pc-h-item">
              <a class="pc-head-link dropdown-toggle me-0" data-pc-toggle="dropdown" href="#" role="button"><i data-feather="search"></i></a>
              <div class="dropdown-menu pc-h-dropdown drp-search"><form class="px-2 py-1"><input type="search" class="form-control !border-0 !shadow-none" placeholder="Search here..."/></form></div>
            </li>
          </ul>
        </div>
        <div class="ms-auto">
          <ul class="inline-flex *:min-h-header-height *:inline-flex *:items-center">
            <li class="dropdown pc-h-item"><a class="pc-head-link" href="#"><i data-feather="sun"></i></a></li>
            <li class="dropdown pc-h-item header-user-profile">
              <a class="pc-head-link dropdown-toggle arrow-none me-0" data-pc-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                <i data-feather="user"></i>
              </a>
              <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
                <div class="dropdown-header d-flex align-items-center justify-content-between">
                  <h5 class="m-0">Profile</h5>
                </div>
                <div class="dropdown-body">
                  <div class="profile-notification-scroll position-relative" style="max-height: calc(100vh - 225px)">
                    <div class="d-flex mb-1">
                      <div class="flex-shrink-0">
                        <div class="avatar avatar-lg">
                          <span class="avatar-title rounded-circle bg-primary text-white">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</span>
                        </div>
                      </div>
                      <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">{{ auth()->user()->name ?? 'User' }}</h6>
                        <span class="text-muted small">{{ auth()->user()->email ?? '' }}</span>
                        <br>
                        <span class="badge bg-primary">{{ ucfirst(auth()->user()->role ?? 'user') }}</span>
                      </div>
                    </div>
                    <hr class="border-secondary border-opacity-50" />
                    <div class="card">
                      <div class="card-body py-3">
                        <div class="d-flex align-items-center justify-content-between">
                          <div>
                            <p class="mb-0 text-muted">Wilayah</p>
                            <h6 class="mb-0">{{ auth()->user()->wilayah->nama ?? '-' }}</h6>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <div class="card-body py-3">
                        <div class="d-flex align-items-center justify-content-between">
                          <div>
                            <p class="mb-0 text-muted">Lingkungan</p>
                            <h6 class="mb-0">{{ auth()->user()->lingkungan->nama ?? '-' }}</h6>
                          </div>
                        </div>
                      </div>
                    </div>
                    <hr class="border-secondary border-opacity-50" />
                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                      @csrf
                      <button type="submit" class="dropdown-item text-danger d-flex align-items-center">
                        <i data-feather="log-out" class="me-2" style="width: 18px; height: 18px;"></i>
                        <span>Logout</span>
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </header>

    <!-- Main container -->
    <div class="pc-container">
      <div class="pc-content">
        @yield('content')
      </div>
    </div>

    <!-- Footer -->
    <footer class="pc-footer">
      <div class="footer-wrapper container-fluid mx-10">
        <div class="grid grid-cols-12 gap-1.5">
          <div class="col-span-12 sm:col-span-6 my-1"><p class="m-0"><a href="https://codedthemes.com/" class="text-theme-bodycolor" target="_blank">CodedThemes</a>, Built with ♥.</p></div>
          <div class="col-span-12 sm:col-span-6 my-1 justify-self-end"><p class="inline-block">Distributed by <a href="https://themewagon.com" target="_blank">Themewagon</a></p></div>
        </div>
      </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/icon/custom-icon.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>
    <script src="{{ asset('assets/js/component.js') }}"></script>
    <script src="{{ asset('assets/js/theme.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>

    @stack('scripts')
  </body>
</html>
