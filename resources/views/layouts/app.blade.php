@php
    $deskripsiDefault = 'IsyaratKita - website pembelajaran BISINDO (Bahasa Isyarat Indonesia) dengan modul, quiz, dan kamus interaktif.';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('deskripsi', $deskripsiDefault)">
    <meta name="theme-color" content="#fbf8f2">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="IsyaratKita">
    <meta property="og:title" content="@yield('judul', 'IsyaratKita') | IsyaratKita">
    <meta property="og:description" content="@yield('deskripsi', $deskripsiDefault)">
    @if (file_exists(public_path('images/umum/og-image.jpg')))
        <meta property="og:image" content="{{ asset('images/umum/og-image.jpg') }}">
    @endif
    <title>@yield('judul', 'IsyaratKita') | IsyaratKita</title>

    {{-- dasar.css dipakai bersama Admin dan TIDAK diubah. ik-*.css hanya dimuat di layout User. --}}
    @foreach (['dasar', 'ik-dasar', 'ik-komponen'] as $berkasCss)
        <link rel="stylesheet" href="{{ asset("css/{$berkasCss}.css") }}?v={{ filemtime(public_path("css/{$berkasCss}.css")) }}">
    @endforeach

    {{-- CSS khusus halaman (di-push oleh masing-masing view). --}}
    @stack('css')
</head>
<body class="situs @yield('kelas-body')">
    <a class="ik-lompat" href="#isi">Lewati ke konten</a>

    @unless ($pratinjau ?? false)
        <x-navbar />
    @endunless

    <x-notifikasi />

    <main id="isi">
        @yield('isi')
    </main>

    @unless ($pratinjau ?? false)
        <x-footer />
    @endunless

    {{-- Guest: modal login (dibuka otomatis pada halaman yang membutuhkan login). --}}
    {{-- User : popup edit profil (dibuka dari menu profil pada navbar). --}}
    @if ($statusLogin)
        <x-modal-profil />
    @else
        <x-modal-login :buka-otomatis="$tampilkanModalLogin ?? false" />
    @endif

    @stack('scripts')

    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
    <script src="{{ asset('js/user.js') }}?v={{ filemtime(public_path('js/user.js')) }}" defer></script>
    <script src="{{ asset('js/ik-ui.js') }}?v={{ filemtime(public_path('js/ik-ui.js')) }}" defer></script>
</body>
</html>