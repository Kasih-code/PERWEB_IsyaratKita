@extends('layouts.app')

@section('judul', 'Beranda')
@section('kelas-body', 'situs--hero')

@push('css')
    @foreach (['ik-bagian', 'ik-beranda'] as $css)
        <link rel="stylesheet" href="{{ asset("css/{$css}.css") }}?v={{ filemtime(public_path("css/{$css}.css")) }}">
    @endforeach
@endpush

@section('isi')
    {{-- ===== Hero (foto: public/images/umum/hero-beranda.jpg) ===== --}}
    <x-hero ukuran="besar" foto="hero-beranda.jpg">
        <x-slot:judul>Hubungkan Jarak, Suarakan Hati Lewat Bahasa Isyarat</x-slot:judul>

        IsyaratKita adalah platform belajar BISINDO interaktif yang dirancang khusus untuk mempermudah siapa saja berkomunikasi secara inklusif dan setara dengan Teman Tuli.

        <x-slot:aksi>
            <x-tombol variasi="tautan-terang" :href="route('modul.index')">Mulai Belajar Sekarang</x-tombol>
            <x-tombol variasi="tautan-terang" :href="route('kamus.index')">Buka Kamus</x-tombol>
        </x-slot:aksi>
    </x-hero>

    {{-- ===== Pernyataan ===== --}}
    <section class="seksi ik-pernyataan">
        <div class="wadah">
            <span class="label-kecil">Tentang Kami</span>
            <p class="ik-pernyataan__teks" data-ik-muncul>
                Kami percaya inklusivitas sejati dimulai dari <em>langkah kecil</em> untuk saling mengerti.
            </p>
        </div>
    </section>

    {{-- ===== Mengapa IsyaratKita ===== --}}
    <section class="seksi seksi--alt" id="tentang">
        <div class="wadah ik-cerita">
            <div class="ik-cerita__foto" data-ik-muncul>
                <x-foto berkas="beranda-cerita-01.jpg" class="ik-cerita__foto-utama" rasio="4 / 5" alt="Dua orang berkomunikasi dengan bahasa isyarat" />
                <x-foto berkas="beranda-cerita-02.jpg" class="ik-cerita__foto-kedua" rasio="3 / 2" alt="Tangan sedang berisyarat" />
            </div>

            <div data-ik-muncul>
                <span class="label-kecil">Mengapa IsyaratKita</span>
                <h2 class="ik-cerita__judul">Mengapa IsyaratKita Hadir?</h2>
                <p class="ik-cerita__teks">
                    Kami hadir sebagai jawaban atas tantangan komunikasi sehari-hari antara Teman Dengar dan Teman Tuli. Dengan kurikulum terstruktur dan menyenangkan, kami percaya inklusivitas sejati dimulai dari langkah kecil untuk saling mengerti.
                </p>

                <div class="ik-cerita__fitur">
                    <div>
                        <h3>Belajar Interaktif</h3>
                        <p>Materi dikemas dengan visualisasi video, gambar real-time, dan latihan quiz seru.</p>
                    </div>
                    <div>
                        <h3>Dukungan Komunitas</h3>
                        <p>100% donasi dan materi dikurasi bersama pakar Tuli dan organisasi inklusi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Mulai dari mana (tab) ===== --}}
    <section class="seksi seksi--alt" id="bisindo">
        <div class="wadah">
            <x-judul-seksi label="Mengenal Isyarat" judul="Mulai dari mana saja." />

            <div data-ik-tabs>
                <div class="ik-tab__daftar" role="tablist" aria-label="Mulai dari mana">
                    <button type="button" role="tab" id="tab-bisindo" aria-controls="panel-bisindo" aria-selected="true">Mengenal BISINDO</button>
                    <button type="button" role="tab" id="tab-modul" aria-controls="panel-modul" aria-selected="false" tabindex="-1">Belajar lewat Modul</button>
                    <button type="button" role="tab" id="tab-kamus" aria-controls="panel-kamus" aria-selected="false" tabindex="-1">Buka Kamus</button>
                </div>

                <div class="ik-tab__panel" role="tabpanel" id="panel-bisindo" aria-labelledby="tab-bisindo">
                    <x-foto berkas="beranda-bisindo.jpg" rasio="4 / 3" alt="Suasana belajar BISINDO bersama" />
                    <div>
                        <h3>Apa Itu BISINDO?</h3>
                        <p>BISINDO (Bahasa Isyarat Indonesia) adalah bahasa isyarat alami yang tumbuh dari budaya Teman Tuli Indonesia. Berbeda dengan SIBI yang berpola tata bahasa formal, BISINDO lebih komunikatif, ekspresif, dan menggunakan dua tangan secara aktif serta ekspresi wajah yang natural.</p>
                        {{-- Mengarah ke materi pengantar BISINDO (Modul 1). Guest akan diminta login. --}}
                        <x-tombol variasi="garis" :href="route('modul.detail', 1)">Pelajari Lebih Lanjut</x-tombol>
                    </div>
                </div>

                <div class="ik-tab__panel" role="tabpanel" id="panel-modul" aria-labelledby="tab-modul" hidden>
                    <x-foto berkas="cover-modul-default.jpg" rasio="4 / 3" alt="Belajar lewat modul" />
                    <div>
                        <h3>Mulai Belajar Bersama IsyaratKita</h3>
                        <p>Alur belajar terstruktur dari dasar hingga mahir yang mudah diikuti, dilengkapi quiz untuk menguji pemahamanmu.</p>
                        <x-tombol variasi="garis" :href="route('modul.index')">Lihat Semua Modul</x-tombol>
                    </div>
                </div>

                <div class="ik-tab__panel" role="tabpanel" id="panel-kamus" aria-labelledby="tab-kamus" hidden>
                    <x-foto berkas="beranda-kamus.jpg" rasio="4 / 3" alt="Tangan mengeja huruf dengan isyarat" />
                    <div>
                        <h3>Kamus Visual</h3>
                        <p>Cari tahu arti gerakan isyarat kata-kata harian, lengkap dengan ejaan isyarat per huruf.</p>
                        <x-tombol variasi="garis" :href="route('kamus.index')">Buka Kamus</x-tombol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Kurikulum (3 modul pertama) ===== --}}
    <section class="seksi seksi--alt" id="kurikulum">
        <div class="wadah">
            <x-judul-seksi label="Kurikulum Kami"
                           judul="Mulai Belajar Bersama IsyaratKita"
                           deskripsi="Alur belajar terstruktur dari dasar hingga mahir yang mudah diikuti." />

            <div class="ik-kurikulum__daftar">
                @foreach ($daftarModulPratinjau as $modul)
                    <x-kartu-modul-pratinjau :modul="$modul" />
                @endforeach
            </div>

            <div class="ik-kurikulum__aksi">
                <x-tombol :href="route('modul.index')">Lihat Selengkapnya</x-tombol>
            </div>
        </div>
    </section>

    {{-- ===== Ajakan (foto: beranda-ajakan.jpg) ===== --}}
    <section class="ik-ajakan">
        <x-foto berkas="beranda-ajakan.jpg" class="ik-ajakan__foto" />
        <div class="ik-ajakan__tirai" aria-hidden="true"></div>
        <div class="wadah ik-ajakan__isi">
            <h2 class="ik-ajakan__judul">Siap Belajar BISINDO Bersama IsyaratKita?</h2>
            <p class="ik-ajakan__teks">Mulai langkah pertamamu menuju komunikasi yang lebih setara.</p>
            <x-tombol variasi="terang" :href="route('modul.index')">Mulai Belajar Sekarang</x-tombol>
        </div>
    </section>
@endsection