{{--
    Footer. Tautan "#" dan ikon sosial tanpa alamat TIDAK ditampilkan.
    Untuk mengaktifkan: isi 'url' pada $mediaSosial / $tautanHukum di bawah ini.
--}}
@php
    $menuFooter = \App\Data\DataDummy::menuNavbar();

    $mediaSosial = [
        ['nama' => 'Facebook',  'ikon' => 'facebook',  'url' => null],
        ['nama' => 'Instagram', 'ikon' => 'instagram', 'url' => null],
        ['nama' => 'Twitter',   'ikon' => 'twitter',   'url' => null],
        ['nama' => 'YouTube',   'ikon' => 'youtube',   'url' => null],
    ];
    $mediaSosial = array_filter($mediaSosial, fn ($s) => ! empty($s['url']));

    $tautanHukum = [
        ['nama' => 'Kebijakan Privasi',   'url' => null],
        ['nama' => 'Syarat & Ketentuan', 'url' => null],
    ];
    $tautanHukum = array_filter($tautanHukum, fn ($t) => ! empty($t['url']));
@endphp

<footer class="ik-footer">
    <div class="wadah">
        <div class="ik-footer__ajakan">
            <h2 class="ik-footer__judul">Mulai belajar <em>BISINDO</em> hari ini.</h2>
            <x-tombol variasi="terang" :href="route('modul.index')">Lihat Modul Belajar</x-tombol>
        </div>

        <div class="ik-footer__badan">
            <div class="ik-footer__merek">
                <x-logo terang />
                <p class="ik-footer__deskripsi">
                    Platform e-learning interaktif Bahasa Isyarat Indonesia (BISINDO) yang didesain hangat, ramah, dan inklusif untuk masa depan Indonesia yang setara.
                </p>
                @if (count($mediaSosial) > 0)
                    <div class="ik-footer__sosial">
                        @foreach ($mediaSosial as $sosial)
                            <a href="{{ $sosial['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $sosial['nama'] }}">
                                <x-ikon :nama="$sosial['ikon']" :ukuran="18" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <nav class="ik-footer__kolom" aria-label="Jelajahi">
                <h2 class="ik-footer__kolom-judul">Jelajahi</h2>
                <ul>
                    @foreach ($menuFooter as $menu)
                        <li><a href="{{ route($menu['rute']) }}">{{ $menu['nama'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </div>

        <div class="ik-footer__bawah">
            <span>&copy; {{ date('Y') }} IsyaratKita. Hak Cipta Dilindungi Undang-Undang.</span>
            @if (count($tautanHukum) > 0)
                <div class="ik-footer__hukum">
                    @foreach ($tautanHukum as $tautan)
                        <a href="{{ $tautan['url'] }}">{{ $tautan['nama'] }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</footer>