<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 "
    id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="align-items-center d-flex m-0 navbar-brand text-wrap" href="{{ route('dashboard') }}">
            <img src="../assets/img/curved-images/logo.jpg" class="navbar-brand-img h-100" alt="...">
            <span class="ms-3 font-weight-bold">Surat Tugas</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ url('dashboard') }}">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <span class="fa fa-home{{ Request::is('dashboard') ? ' text-white' : '' }}"></span>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">SURAT TUGAS</h6>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('monitoring-st-operators') ? 'active' : '' }}"
                    href="{{ url('monitoring-st-operators') }}">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <span
                            class="fa fa-laptop{{ Request::is('monitoring-st-operators') ? ' text-white' : '' }}"></span>
                    </div>
                    <span class="nav-link-text ms-1">Monitoring Operator</span>
                </a>
            </li>
            @can('monitoring-anggaran')
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('monitoring-anggarans') ? 'active' : '' }}"
                        href="{{ url('monitoring-anggarans') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-laptop{{ Request::is('monitoring-anggarans') ? ' text-white' : '' }}"></span>
                        </div>
                        <span class="nav-link-text ms-1">Monitoring Anggaran</span>
                    </a>
                </li>
            @endcan
            @cannot('monitoring-anggaran')
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('monitoring-anggaran-users') ? 'active' : '' }}"
                        href="{{ url('monitoring-anggaran-users') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span
                                class="fa fa-laptop{{ Request::is('monitoring-anggaran-users') ? ' text-white' : '' }}"></span>
                        </div>
                        <span class="nav-link-text ms-1">Monitoring Anggaran</span>
                    </a>
                </li>
            @endcannot
            @can('monitoring-kegiatan')
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('monitoring-kegiatans') ? 'active' : '' }}"
                        href="{{ url('monitoring-kegiatans') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span
                                class="fa fa-laptop{{ Request::is('monitoring-kegiatans') ? ' text-white' : '' }}"></span>
                        </div>
                        <span class="nav-link-text ms-1">Monitoring Kegiatan</span>
                    </a>
                </li>
            @endcan
            @can('monitoring-tindak-lanjut')
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('monitoring-tindak-lanjuts') ? 'active' : '' }}"
                        href="{{ url('monitoring-tindak-lanjuts') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span
                                class="fa fa-laptop{{ Request::is('monitoring-tindak-lanjuts') ? ' text-white' : '' }}"></span>
                        </div>
                        <span class="nav-link-text ms-1">Monitoring TL</span>
                    </a>
                </li>
            @endcan
            @can('master-data')
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Master Data</h6>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('induk-unit-kerja') ? 'active' : '' }}"
                        href="{{ route('induk-unit-kerja.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-users"></span>
                        </div>
                        <span class="nav-link-text ms-1">Induk Unit Kerja</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('unit-kerja') ? 'active' : '' }}"
                        href="{{ route('unit-kerja.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-users"></span>
                        </div>
                        <span class="nav-link-text ms-1">Unit Kerja</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('unit-province') ? 'active' : '' }}"
                        href="{{ route('unit-province.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-users"></span>
                        </div>
                        <span class="nav-link-text ms-1">Province</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('jabatan') ? 'active' : '' }}" href="{{ route('jabatan.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-chair"></span>
                        </div>
                        <span class="nav-link-text ms-1">Jabatan</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('berkas') ? 'active' : '' }}" href="{{ route('berkas.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-folder"></span>
                        </div>
                        <span class="nav-link-text ms-1">Berkas</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('hari-libur') ? 'active' : '' }}"
                        href="{{ route('hari-libur.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-calendar-day"></span>
                        </div>
                        <span class="nav-link-text ms-1">Hari Libur</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('tim-anggaran') ? 'active' : '' }}"
                        href="{{ route('tim-anggaran.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-money-bill"></span>
                        </div>
                        <span class="nav-link-text ms-1">Tim Anggaran</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('tim-anggaran-bulans') ? 'active' : '' }}"
                        href="{{ route('tim-anggaran-bulans.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-money-bill"></span>
                        </div>
                        <span class="nav-link-text ms-1">Anggaran Tahun</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('kategori-pengawasan') ? 'active' : '' }}"
                        href="{{ route('kategori-pengawasan.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-search-location"></span>
                        </div>
                        <span class="nav-link-text ms-1">Kategori Pengawasan</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('sub-kategori-pengawasan') ? 'active' : '' }}"
                        href="{{ route('sub-kategori-pengawasan.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-search-location"></span>
                        </div>
                        <span class="nav-link-text ms-1">Sub Kategori Pengawasan</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('nomor-akun') ? 'active' : '' }}"
                        href="{{ route('nomor-akun.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-tags"></span>
                        </div>
                        <span class="nav-link-text ms-1">Nomor Akun</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('asal-surat') ? 'active' : '' }}"
                        href="{{ route('asal-surat.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-file-upload"></span>
                        </div>
                        <span class="nav-link-text ms-1">Asal Surat</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('anggaran-keseluruhan') ? 'active' : '' }}"
                        href="{{ route('anggaran-keseluruhan.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-money-bill-wave"></span>
                        </div>
                        <span class="nav-link-text ms-1">Anggaran Keseluruhan</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('cara-bayar') ? 'active' : '' }}"
                        href="{{ route('cara-bayar.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-handshake"></span>
                        </div>
                        <span class="nav-link-text ms-1">Cara Bayar</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link {{ Request::is('users') ? 'active' : '' }}" href="{{ route('users.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="fa fa-users"></span>
                        </div>
                        <span class="nav-link-text ms-1">Pengguna</span>
                    </a>
                </li>
            @endcan
        </ul>
    </div>
</aside>
