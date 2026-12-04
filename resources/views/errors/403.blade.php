@extends('layouts.app')

@section('judul', 'Akses Ditolak')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/ik-error.css') }}?v={{ filemtime(public_path('css/ik-error.css')) }}">
@endpush

@section('isi')
    <section class="seksi--alt">
        <div class="wadah ik-galat">
            <div>
                <span class="label-kecil">Kesalahan 403</span>
                <h1>Akses Ditolak</h1>
                <p>{{ $exception->getMessage() ?: 'Kamu tidak memiliki izin untuk membuka halaman ini.' }}</p>
                <x-tombol :href="route('beranda')">Kembali ke Beranda</x-tombol>
            </div>
            <img src="{{ asset('images/umum/hero1.png') }}" alt="" width="420" height="525">
        </div>
    </section>
@endsection