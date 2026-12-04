{{-- Baris modul untuk pratinjau di Beranda. $modul = ['id','nomor','judul','deskripsi','gambar']
    - User : mengarah ke detail modul.
    - Guest: membuka modal login; setelah login diarahkan ke detail modul tsb. --}}
@props(['modul'])

<a href="{{ route('modul.detail', $modul['id']) }}" class="ik-baris ik-baris--tautan"
    @unless ($statusLogin) data-buka-modal-login data-tujuan-login="{{ route('modul.detail', $modul['id'], false) }}" @endunless>
    <span class="ik-baris__nomor">{{ str_pad((string) $modul['nomor'], 2, '0', STR_PAD_LEFT) }}</span>
    <span class="ik-baris__isi">
        <span class="ik-baris__status">Modul {{ $modul['nomor'] }}</span>
        <strong class="ik-baris__judul">{{ $modul['judul'] }}</strong>
        <span class="ik-baris__teks">{{ $modul['deskripsi'] }}</span>
    </span>
    <x-foto class="ik-baris__foto" :src="$modul['gambar'] ?? null" cadangan="cover-modul-default.jpg" rasio="3 / 2" />
</a>