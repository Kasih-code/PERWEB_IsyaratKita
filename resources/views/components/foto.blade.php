{{--
    Foto dengan placeholder otomatis.
      <x-foto berkas="hero-beranda.jpg" alt="..." rasio="16 / 9" />
          -> mencari public/images/umum/hero-beranda.(jpg|jpeg|webp|png)
      <x-foto :src="$url" cadangan="cover-modul-default.jpg" rasio="3 / 2" />
          -> memakai URL dari database; jika kosong, memakai file cadangan
    Jika file belum ada, tampil kotak bertuliskan NAMA FILE yang harus disediakan.
    Beri ukuran lewat prop rasio (aspect-ratio) atau class CSS pada komponen ini.
--}}
@props(['berkas' => null, 'src' => null, 'cadangan' => null, 'alt' => '', 'rasio' => null, 'segera' => false])

@php
    $nama = $berkas ?: $cadangan;
    $url = $src;

    if (! $url && $nama) {
        $batang = pathinfo($nama, PATHINFO_FILENAME);
        foreach (['jpg', 'jpeg', 'webp', 'png'] as $ekstensi) {
            if (file_exists(public_path("images/umum/{$batang}.{$ekstensi}"))) {
                $url = asset("images/umum/{$batang}.{$ekstensi}");
                break;
            }
        }
    }
@endphp

<figure {{ $attributes->class('ik-foto') }} @if ($rasio) style="aspect-ratio: {{ $rasio }}" @endif>
    @if ($url)
        <img src="{{ $url }}" alt="{{ $alt }}" loading="{{ $segera ? 'eager' : 'lazy' }}" decoding="async">
    @else
        <div class="ik-foto__kosong" @if ($alt === '') aria-hidden="true" @else role="img" aria-label="{{ $alt }}" @endif>
            <span>{{ $nama ?: 'gambar-belum-diatur.jpg' }}</span>
        </div>
    @endif
</figure>