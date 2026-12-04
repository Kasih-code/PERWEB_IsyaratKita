{{--
    Navbar utama.
    - Guest : tombol Masuk + Daftar Gratis (membuka modal login).
    - User  : menu profil (Edit Profil, Keluar; Admin CMS jika akun admin).
    Semua atribut data-* dan id dipertahankan karena dipakai app.js dan user.js.
--}}
@php
    $menuNavbar = \App\Data\DataDummy::menuNavbar();
    $inisial = $statusLogin ? mb_strtoupper(mb_substr($penggunaLogin->name, 0, 1)) : '';
@endphp

<header class="ik-nav">
    <div class="wadah">
        <div class="ik-nav__isi">
            <div class="ik-nav__logo"><x-logo /></div>

            <nav class="ik-nav__menu" aria-label="Menu utama">
                @foreach ($menuNavbar as $menu)
                    <a href="{{ route($menu['rute']) }}"
                       @class(['ik-nav__tautan', 'ik-nav__tautan--aktif' => request()->routeIs($menu['pola'])])
                       @if (request()->routeIs($menu['pola'])) aria-current="page" @endif>
                        {{ $menu['nama'] }}
                    </a>
                @endforeach
            </nav>

            @if ($statusLogin)
                <div class="ik-nav__aksi">
                    <div class="ik-profil" data-profil-menu>
                        <button type="button" class="ik-profil__tombol" data-profil-tombol
                                aria-expanded="false" aria-haspopup="true" aria-controls="profil-menu-isi">
                            <span class="ik-profil__avatar" aria-hidden="true">{{ $inisial }}</span>
                            <span class="ik-profil__nama">{{ $penggunaLogin->name }}</span>
                            <x-ikon nama="chevron-bawah" :ukuran="16" />
                        </button>

                        <div class="ik-profil__isi" id="profil-menu-isi" data-profil-isi hidden>
                            <div class="ik-profil__kepala">
                                <span class="ik-profil__avatar" aria-hidden="true">{{ $inisial }}</span>
                                <div class="ik-profil__identitas">
                                    <strong>{{ $penggunaLogin->name }}</strong>
                                    <span>{{ $penggunaLogin->email }}</span>
                                </div>
                            </div>
                            @if ($penggunaLogin->adalahAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="ik-profil__butir">
                                    <x-ikon nama="pengguna" :ukuran="16" /> Admin CMS
                                </a>
                            @endif
                            <button type="button" class="ik-profil__butir" data-buka-modal="modal-profil">
                                <x-ikon nama="pengguna" :ukuran="16" /> Edit Profil
                            </button>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="ik-profil__butir ik-profil__butir--keluar">
                                    <x-ikon nama="keluar" :ukuran="16" /> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="ik-nav__aksi">
                    <button type="button" class="ik-nav__masuk" data-buka-modal-login>Masuk</button>
                    <x-tombol ukuran="kecil" data-buka-modal-login data-mode-login="daftar">Daftar Gratis</x-tombol>
                </div>
            @endif

            <button type="button" class="ik-nav__toggle" data-tombol-menu
                    aria-expanded="false" aria-controls="panel-navbar" aria-label="Buka menu">
                <x-ikon nama="menu" :ukuran="22" class="ik-ikon-menu" />
                <x-ikon nama="tutup" :ukuran="22" class="ik-ikon-tutup" />
            </button>
        </div>
    </div>

    {{-- Panel menu untuk layar kecil --}}
    <div class="ik-nav__panel" id="panel-navbar">
        @foreach ($menuNavbar as $menu)
            <a href="{{ route($menu['rute']) }}"
               @class(['ik-nav__tautan-mobile', 'aktif' => request()->routeIs($menu['pola'])])>
                {{ $menu['nama'] }}
            </a>
        @endforeach

        @if ($statusLogin)
            <div class="ik-nav__panel-pengguna">
                <div class="ik-profil__kepala">
                    <span class="ik-profil__avatar" aria-hidden="true">{{ $inisial }}</span>
                    <div class="ik-profil__identitas">
                        <strong>{{ $penggunaLogin->name }}</strong>
                        <span>{{ $penggunaLogin->email }}</span>
                    </div>
                </div>
                <div class="ik-nav__panel-aksi">
                    @if ($penggunaLogin->adalahAdmin())
                        <x-tombol variasi="garis" :href="route('admin.dashboard')">Admin CMS</x-tombol>
                    @endif
                    <x-tombol variasi="garis" data-buka-modal="modal-profil">Edit Profil</x-tombol>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-tombol type="submit" variasi="garis" penuh class="tombol--bahaya">Keluar</x-tombol>
                    </form>
                </div>
            </div>
        @else
            <div class="ik-nav__panel-aksi">
                <x-tombol variasi="garis" data-buka-modal-login>Masuk</x-tombol>
                <x-tombol data-buka-modal-login data-mode-login="daftar">Daftar Gratis</x-tombol>
            </div>
        @endif
    </div>
</header>