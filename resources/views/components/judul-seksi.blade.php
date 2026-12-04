{{-- Judul seksi: label kecil + judul serif + deskripsi. --}}
@props(['label' => null, 'judul', 'deskripsi' => null])

<div {{ $attributes->class('ik-judul-seksi') }}>
    @if ($label)<span class="label-kecil">{{ $label }}</span>@endif
    <h2 class="judul-seksi">{{ $judul }}</h2>
    @if ($deskripsi)<p class="ik-lead">{{ $deskripsi }}</p>@endif
</div>