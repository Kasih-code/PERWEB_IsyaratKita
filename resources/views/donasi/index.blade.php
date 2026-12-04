@extends('layouts.app')

@section('judul', 'Donasi')

@push('css')
    @foreach (['ik-bagian', 'ik-donasi'] as $css)
        <link rel="stylesheet" href="{{ asset("css/{$css}.css") }}?v={{ filemtime(public_path("css/{$css}.css")) }}">
    @endforeach
@endpush

@push('scripts')
    {{-- Pilihan nominal "Lainnya" (kolom nominal bebas). --}}
    <script src="{{ asset('js/ik-donasi.js') }}?v={{ filemtime(public_path('js/ik-donasi.js')) }}" defer></script>
@endpush

@php
    // Batas nominal bebas dikirim dari DonasiController (nilai cadangan bila belum ada).
    $nominalMin = $nominalMin ?? 10000;
    $nominalMax = $nominalMax ?? 10000000;
@endphp

@section('isi')
    {{-- ===== Hero (foto: public/images/umum/hero-donasi.jpg) ===== --}}
    <x-hero ukuran="sedang" foto="hero-donasi.jpg" label="Program Inklusi">
        <x-slot:judul>Berbagi Kebaikan Bersama IsyaratKita</x-slot:judul>
        Setiap donasi yang Anda berikan dialokasikan penuh untuk membiayai pengadaan modul pembelajaran gratis bagi sekolah-sekolah luar biasa, pelatihan interpreter BISINDO, dan kampanye kepedulian inklusi sosial.
    </x-hero>

    <section class="seksi">
        <div class="wadah ik-donasi">
            {{-- ===== Cerita ===== --}}
            <div class="ik-donasi__cerita">
                <x-foto berkas="donasi-dampak.jpg" class="ik-donasi__foto" rasio="4 / 5" alt="Pengajar bahasa isyarat bersama murid" />
                <h2 class="judul-seksi">Ke mana donasimu pergi</h2>
                <ol class="ik-donasi__daftar">
                    <li>Pengadaan modul pembelajaran gratis bagi sekolah-sekolah luar biasa.</li>
                    <li>Pelatihan interpreter BISINDO.</li>
                    <li>Kampanye kepedulian inklusi sosial.</li>
                </ol>
            </div>

            {{-- ===== Formulir donasi (User aktif, Guest diminta login) ===== --}}
            <div class="ik-donasi__form">
                <div class="ik-donasi__kepala">
                    <h2>Formulir Donasi Setara</h2>
                    <p>Silakan isi detail dukungan sukarela Anda di bawah ini.</p>
                </div>

                <form class="ik-donasi__kartu" novalidate
                      @if ($statusLogin)
                          data-form-donasi
                          data-aksi-simpan="{{ route('donasi.simpan') }}"
                          data-aksi-status="{{ url('/donasi/__KODE__/status') }}"
                      @endif>
                    <div class="bidang">
                        <label class="bidang__label" for="donasi-nama">Nama Lengkap</label>
                        <input class="input" type="text" id="donasi-nama" placeholder="Andi Wijaya" autocomplete="name"
                               @if ($statusLogin) name="nama" value="{{ $penggunaLogin->name }}" maxlength="100" @endif>
                    </div>

                    <div class="bidang">
                        <label class="bidang__label" for="donasi-email">Email Aktif</label>
                        <input class="input" type="email" id="donasi-email" placeholder="andi@gmail.com" autocomplete="email"
                               @if ($statusLogin) name="email" value="{{ $penggunaLogin->email }}" maxlength="255" @endif>
                    </div>

                    <div class="bidang">
                        <label class="bidang__label" for="donasi-wa">Nomor WhatsApp</label>
                        <input class="input" type="tel" id="donasi-wa" placeholder="08123456789" autocomplete="tel"
                               @if ($statusLogin) name="whatsapp" inputmode="tel" maxlength="20" @endif>
                    </div>

                    <div class="bidang">
                        <span class="bidang__label" id="label-nominal">Pilih Nominal Donasi (Rp)</span>

                        <div class="nominal" role="group" aria-labelledby="label-nominal">
                            @foreach ($pilihanNominal as $nominal)
                                <button type="button" data-nominal data-nilai="{{ $nominal }}"
                                        aria-pressed="{{ $nominal === $nominalTerpilih ? 'true' : 'false' }}"
                                        @class(['aktif' => $nominal === $nominalTerpilih])>
                                    {{ number_format($nominal, 0, ',', '.') }}
                                </button>
                            @endforeach

                            {{-- Nominal bebas. Sengaja BUKAN data-nominal agar tidak bentrok dengan app.js dan user.js. --}}
                            <button type="button" data-nominal-lainnya aria-pressed="false" aria-controls="nominal-lainnya-isi">
                                Lainnya
                            </button>
                        </div>

                        <div class="nominal-lainnya" id="nominal-lainnya-isi" data-nominal-lainnya-isi hidden>
                            <label class="bidang__label" for="donasi-nominal-lainnya">Masukkan nominal donasi</label>
                            <div class="nominal-lainnya__input">
                                <span aria-hidden="true">Rp</span>
                                <input class="input" type="text" inputmode="numeric" id="donasi-nominal-lainnya"
                                       autocomplete="off" placeholder="Contoh: 75.000"
                                       data-nominal-lainnya-input
                                       data-min="{{ $nominalMin }}" data-max="{{ $nominalMax }}">
                            </div>
                            <p class="nominal-lainnya__info" data-nominal-lainnya-pesan aria-live="polite">Minimal Rp {{ number_format($nominalMin, 0, ',', '.') }}, maksimal Rp {{ number_format($nominalMax, 0, ',', '.') }}.</p>
                        </div>

                        @if ($statusLogin)
                            <input type="hidden" name="nominal" value="{{ $nominalTerpilih }}" data-nominal-terpilih>
                        @endif
                    </div>

                    @if ($statusLogin)
                        <x-tombol type="submit" penuh>Lanjutkan Pembayaran Donasi</x-tombol>
                        <p class="donasi-catatan" data-status-donasi aria-live="polite"></p>
                    @else
                        {{-- Guest: donasi membutuhkan login --}}
                        <x-tombol penuh data-buka-modal-login data-tujuan-login="{{ route('donasi.index', [], false) }}">
                            Lanjutkan Pembayaran Donasi
                        </x-tombol>
                    @endif

                    <p class="donasi-catatan">Terima Kasih! God Bless You Always, Kak.</p>

                    @if ($statusLogin)
                        <p class="bidang__galat" data-galat-donasi role="alert" style="display: none;"></p>
                    @endif
                </form>
            </div>
        </div>
    </section>
@endsection

@if ($statusLogin)
    @push('scripts')
        @if (config('services.midtrans.is_production'))
            <script
                src="https://app.midtrans.com/snap/snap.js"
                data-client-key="{{ config('services.midtrans.client_key') }}"
            ></script>
        @else
            <script
                src="https://app.sandbox.midtrans.com/snap/snap.js"
                data-client-key="{{ config('services.midtrans.client_key') }}"
            ></script>
        @endif
    @endpush
@endif