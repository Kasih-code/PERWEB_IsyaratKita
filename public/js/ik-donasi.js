/* ==========================================================================
   IsyaratKita - ik-donasi.js (hanya dimuat di halaman Donasi)
   Pilihan nominal "Lainnya": menampilkan kolom input nominal bebas.
   - Nilai yang valid ditulis ke input tersembunyi [data-nominal-terpilih],
     sehingga alur kirim dan Midtrans di user.js tidak berubah.
   - Pilihan nominal bawaan ([data-nominal]) tetap ditangani app.js dan user.js.
   ========================================================================== */
(function () {
    'use strict';

    var tombolLain = document.querySelector('[data-nominal-lainnya]');
    if (!tombolLain) { return; }

    var wadah = tombolLain.closest('.bidang');
    var blok = wadah.querySelector('[data-nominal-lainnya-isi]');
    var input = wadah.querySelector('[data-nominal-lainnya-input]');
    var pesan = wadah.querySelector('[data-nominal-lainnya-pesan]');
    var terpilih = wadah.querySelector('[data-nominal-terpilih]'); // tidak ada untuk Guest
    var bawaan = wadah.querySelectorAll('[data-nominal]');

    if (!blok || !input) { return; }

    var min = parseInt(input.getAttribute('data-min'), 10) || 10000;
    var maks = parseInt(input.getAttribute('data-max'), 10) || 10000000;
    var teksAwal = pesan ? pesan.textContent : '';

    function angka(teks) {
        return parseInt(String(teks).replace(/\D/g, ''), 10) || 0;
    }

    function rupiah(n) {
        return n ? n.toLocaleString('id-ID') : '';
    }

    function aktifkan(hidup) {
        tombolLain.classList.toggle('aktif', hidup);
        tombolLain.setAttribute('aria-pressed', hidup ? 'true' : 'false');
        blok.hidden = !hidup;
    }

    function sinkron() {
        var n = angka(input.value);
        var valid = n >= min && n <= maks;
        var salah = n > 0 && !valid;

        input.value = rupiah(n);
        input.classList.toggle('input--galat', salah);

        if (terpilih) { terpilih.value = valid ? String(n) : ''; }

        if (pesan) {
            pesan.classList.toggle('nominal-lainnya__info--galat', salah);
            pesan.textContent = salah
                ? (n < min ? 'Nominal terlalu kecil. Minimal Rp ' + rupiah(min) + '.'
                           : 'Nominal terlalu besar. Maksimal Rp ' + rupiah(maks) + '.')
                : teksAwal;
        }
    }

    tombolLain.addEventListener('click', function () {
        bawaan.forEach(function (t) {
            t.classList.remove('aktif');
            t.setAttribute('aria-pressed', 'false');
        });
        aktifkan(true);
        sinkron();
        input.focus();
    });

    // Memilih nominal bawaan menyembunyikan kolom "Lainnya".
    bawaan.forEach(function (t) {
        t.addEventListener('click', function () {
            aktifkan(false);
            input.classList.remove('input--galat');
        });
    });

    input.addEventListener('input', sinkron);
})();