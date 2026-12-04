{{--
    Hero berfoto (Beranda, Modul, Kamus, Donasi).
    ukuran : besar (layar penuh, dipakai Beranda: baris judul | teks | tautan)
             sedang (banner)
    foto   : nama file di public/images/umum (lihat x-foto)
    Slot   : judul (wajib), slot utama = paragraf, aksi (opsional: tautan / form)
--}}
@props(['ukuran' => 'besar', 'label' => null, 'foto' => null, 'judul', 'aksi' => null])

<section {{ $attributes->class(['ik-hero', "ik-hero--{$ukuran}"]) }}>
    <x-foto :berkas="$foto" class="ik-hero__foto" segera />
    <div class="ik-hero__tirai" aria-hidden="true"></div>

    <div class="wadah ik-hero__isi">
        @if ($label)
            <span class="label-kecil ik-hero__label">{{ $label }}</span>
        @endif

        <div class="ik-hero__baris">
            <h1 class="ik-hero__judul">{{ $judul }}</h1>
            <p class="ik-hero__teks">{{ $slot }}</p>
            @if ($aksi && ! $aksi->isEmpty())
                <div class="ik-hero__aksi">{{ $aksi }}</div>
            @endif
        </div>
    </div>
</section>