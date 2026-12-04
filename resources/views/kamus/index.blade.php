@extends('layouts.app')

@section('judul', 'Kamus BISINDO')

@push('css')
    @foreach (['ik-bagian', 'ik-kamus'] as $css)
        <link rel="stylesheet" href="{{ asset("css/{$css}.css") }}?v={{ filemtime(public_path("css/{$css}.css")) }}">
    @endforeach
@endpush

@section('isi')
    {{-- ===== Hero + kolom pencarian (foto: public/images/umum/hero-kamus.jpg) ===== --}}
    <x-hero ukuran="sedang" foto="hero-kamus.jpg" label="Kamus Visual">
        <x-slot:judul>Kamus IsyaratKita</x-slot:judul>
        Cari tahu arti gerakan isyarat kata-kata harian.

        <x-slot:aksi>
            <form class="pencarian" method="GET" action="{{ route('kamus.index') }}" role="search">
                <span class="pencarian__ikon"><x-ikon nama="cari" :ukuran="18" /></span>
                <label for="kolom-cari" class="hanya-pembaca-layar">Cari kosakata</label>
                <input class="pencarian__input" type="search" id="kolom-cari" name="cari"
                       value="{{ $kataPencarian }}"
                       placeholder="Cari kosakata (contoh: 'Selamat Pagi', 'Aku', 'Sama-sama')...">
            </form>
        </x-slot:aksi>
    </x-hero>

    {{-- ===== Strip huruf A-Z ===== --}}
    <div class="ik-abjad">
        <div class="wadah ik-abjad__isi">
            <span class="ik-abjad__judul">Pilih huruf</span>
            <nav class="abjad" aria-label="Pilih huruf">
                @foreach ($daftarHuruf as $huruf)
                    <a href="{{ route('kamus.index', ['huruf' => $huruf]) }}"
                       @class(['aktif' => $huruf === $hurufAktif])
                       @if ($huruf === $hurufAktif) aria-current="true" @endif>{{ $huruf }}</a>
                @endforeach
            </nav>
        </div>
    </div>

    {{-- ===== Hasil ===== --}}
    <section class="ik-kamus-hasil">
        <div class="wadah">
            <h2 class="hasil__judul">{{ $judulHasil }}</h2>

            {{-- Pencarian: kata yang diketik langsung dieja per huruf --}}
            @if (count($hurufHasil) > 0)
                <article class="kata-kartu">
                    <h3 class="kata-kartu__judul">{{ strtoupper($kataPencarian) }}</h3>
                    <p class="kata-kartu__teks">Isyarat BISINDO untuk kosakata ini.</p>

                    <h3 class="kata-kartu__subjudul">Gerakan Per Kata</h3>
                    @if ($gambarKataCari)
                        <figure class="kata-kartu__gambar-kata">
                            <img src="{{ $gambarKataCari }}" alt="Isyarat BISINDO untuk kata {{ $kataPencarian }}" loading="lazy">
                        </figure>
                    @else
                        <p class="kata-kartu__kosong">Asset belum ditambahkan</p>
                    @endif

                    <h3 class="kata-kartu__subjudul">Ejaan Per Huruf</h3>
                    <div class="kata-kartu__huruf">
                        @foreach ($hurufHasil as $indeks => $huruf)
                            <x-kartu-huruf :huruf="$huruf" :urutan="$indeks + 1" />
                        @endforeach
                    </div>
                </article>
            @endif

            @if (count($daftarKata) > 0)
                @if (count($hurufHasil) > 0)
                    <h3 class="hasil__sub">Kosakata terkait di kamus</h3>
                @endif
                <div class="hasil__daftar">
                    @foreach ($daftarKata as $kata)
                        <x-kartu-kata :kata="$kata" />
                    @endforeach
                </div>
            @elseif (count($hurufHasil) === 0)
                <p class="hasil__kosong">Kosakata tidak ditemukan. Coba huruf atau kata lain.</p>
            @endif
        </div>
    </section>
@endsection