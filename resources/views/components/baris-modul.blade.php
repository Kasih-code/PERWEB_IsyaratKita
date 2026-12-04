{{--
    Satu baris modul pada halaman Modul Pembelajaran.
    $modul = ['id','judul','deskripsi','status', 'tombol'?] ; status: terkunci | berjalan | selesai
    - Guest : semua modul terkunci, tombol membuka modal login.
    - User  : tombol mengarah ke detail modul.
--}}
@props(['modul'])

@php
    $status = $modul['status'] ?? 'terkunci';
    $teksStatus = ['terkunci' => 'Terkunci', 'berjalan' => 'Sedang Dipelajari', 'selesai' => 'Selesai'][$status] ?? 'Terkunci';
    $variasiTombol = $status === 'berjalan' ? 'primer' : 'garis';
@endphp

<article @class(['ik-baris', "ik-baris--{$status}"]) @if ($status === 'berjalan') aria-current="step" @endif>
    <div class="ik-baris__nomor">
        @if ($status === 'terkunci')
            <x-ikon nama="kunci" :ukuran="34" :tebal="1.6" />
        @elseif ($status === 'selesai')
            <x-ikon nama="centang" :ukuran="40" :tebal="2" />
        @else
            {{ str_pad((string) $modul['id'], 2, '0', STR_PAD_LEFT) }}
        @endif
    </div>

    <div class="ik-baris__isi">
        <span class="ik-baris__status">{{ $teksStatus }}</span>
        <h3 class="ik-baris__judul">{{ $modul['judul'] }}</h3>
        <p class="ik-baris__teks">{{ $modul['deskripsi'] }}</p>
    </div>

    <div class="ik-baris__aksi">
        @if ($statusLogin)
            <x-tombol :variasi="$variasiTombol" ukuran="kecil"
                      :href="route('modul.detail', $modul['id'])"
                      :class="$status === 'terkunci' ? 'tombol--terkunci' : ''">
                {{ $modul['tombol'] ?? 'Buka Modul' }}
            </x-tombol>
        @else
            <x-tombol variasi="garis" ukuran="kecil" :class="$status === 'terkunci' ? 'tombol--terkunci' : ''" data-buka-modal-login>
                Buka Modul
            </x-tombol>
        @endif
    </div>
</article>