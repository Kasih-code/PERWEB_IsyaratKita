{{--
    Satu huruf beserta gambar gestur BISINDO-nya (Kamus dan Detail Kata).
    Gambar dicari di public/images/gestur/{huruf}.* (lihat App\Support\AsetGestur).
--}}
@props(['huruf', 'urutan'])

<div class="kartu-huruf">
    <div class="kartu-huruf__atas">
        <span class="kartu-huruf__huruf">{{ $huruf }}</span>
        <span class="kartu-huruf__urutan">Huruf {{ $urutan }}</span>
    </div>
    <x-placeholder-gambar class="kartu-huruf__gambar" :src="\App\Support\AsetGestur::url($huruf)" :alt="'Gestur BISINDO huruf '.$huruf" />
</div>