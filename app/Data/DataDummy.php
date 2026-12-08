<?php

namespace App\Data;

use Illuminate\Support\Str;

/**
 * Pusat data dummy IsyaratKita (Fase 1 - Guest).
 *
 * Data tetap (menu, footer, nominal donasi, kata bawaan kamus).
 * Sejak Fase 3, modul, materi, quiz, dan donasi berasal dari database
 * dan dikelola lewat CMS Admin; kata kamus tambahan berasal dari Kelola Asset.
 */
class DataDummy
{
    /**
     * Menu utama pada navbar.
     * 'pola' dipakai untuk menandai menu aktif (request()->routeIs()).
     */
    public static function menuNavbar(): array
    {
        return [
            ['nama' => 'Beranda',            'rute' => 'beranda',      'pola' => 'beranda'],
            ['nama' => 'Modul Pembelajaran', 'rute' => 'modul.index',  'pola' => 'modul.*'],
            ['nama' => 'Kamus',              'rute' => 'kamus.index',  'pola' => 'kamus.*'],
            ['nama' => 'Donasi',             'rute' => 'donasi.index', 'pola' => 'donasi.*'],
        ];
    }

    /**
     * Kolom tautan pada footer.
     */
    public static function kolomFooter(): array
    {
        return [
            'Belajar' => [
                ['nama' => 'Modul Dasar',     'rute' => 'modul.index'],
                ['nama' => 'Alfabet BISINDO', 'rute' => 'kamus.index'],
                ['nama' => 'Kosa Kata',       'rute' => 'kamus.index'],
                ['nama' => 'Kamus Visual',    'rute' => 'kamus.index'],
                ['nama' => 'Latihan Quiz',    'rute' => 'modul.index'],
            ],
            'Komunitas' => [
                ['nama' => 'Program Donasi',   'rute' => 'donasi.index'],
                ['nama' => 'Relawan Pengajar', 'rute' => null],
                ['nama' => 'Kisah Setara',     'rute' => null],
                ['nama' => 'Partner Sekolah',  'rute' => null],
            ],
            'Tentang' => [
                ['nama' => 'Visi & Misi',   'rute' => null],
                ['nama' => 'Tim Kami',      'rute' => null],
                ['nama' => 'Hubungi Kami',  'rute' => null],
                ['nama' => 'F.A.Q',         'rute' => null],
            ],
        ];
    }

    /**
     * Nominal cepat pada formulir donasi (dalam rupiah).
     */
    public static function pilihanNominalDonasi(): array
    {
        return [50000, 100000, 250000, 500000];
    }

    /**
     * Daftar kata kamus, dikelompokkan per huruf awal.
     * Setiap huruf A-Z dijamin ada (boleh kosong) agar tombol abjad tidak error.
     */
    public static function daftarKata(): array
    {
        $kataPerHuruf = [
            'A' => ['Aku', 'Apa', 'Atas'],
            'B' => ['Baca', 'Baik', 'Belajar'],
            'C' => ['Cari', 'Cantik', 'Cuaca'],
            'D' => ['Dengar', 'Dingin', 'Di mana'],
            'E' => ['Enak', 'Emas', 'Ekor'],
            'F' => ['Foto', 'Fokus', 'Fakta'],
            'G' => ['Gembira', 'Gelap', 'Gerak'],
            'H' => ['Halo', 'Hati', 'Hujan'],
            'I' => ['Ibu', 'Ikan', 'Isyarat'],
            'J' => ['Jalan', 'Jam', 'Jangan'],
            'K' => ['Kakak', 'Kamu', 'Kabar'],
            'L' => ['Lihat', 'Lapar', 'Lupa'],
            'M' => ['Makan', 'Minum', 'Maaf'],
            'N' => ['Nama', 'Nanti', 'Nasi'],
            'O' => ['Orang', 'Obat', 'Olahraga'],
            'P' => ['Pagi', 'Pergi', 'Panas'],
            'Q' => ['Quran', 'Quiz'],
            'R' => ['Rumah', 'Rajin', 'Roti'],
            'S' => ['Saya', 'Sama-sama', 'Sakit'],
            'T' => ['Terima Kasih', 'Teman', 'Tolong'],
            'U' => ['Ubah', 'Umur', 'Udara'],
            'V' => ['Video', 'Vokal', 'Variasi'],
            'W' => ['Waktu', 'Warna', 'Wajah'],
            'X' => ['Xilofon'],
            'Y' => ['Yakin', 'Yoga'],
            'Z' => ['Zebra', 'Zaman'],
        ];

        $hasil = [];
        foreach ($kataPerHuruf as $huruf => $kumpulanKata) {
            $hasil[$huruf] = array_map(fn ($kata) => [
                'kata'  => $kata,
                'slug'  => Str::slug($kata),
                'huruf' => $huruf,
            ], $kumpulanKata);
        }

        return $hasil;
    }

    /**
     * Daftar semua huruf A-Z.
     */
    public static function daftarHuruf(): array
    {
        return range('A', 'Z');
    }
}
