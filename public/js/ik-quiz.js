/* ==========================================================================
   IsyaratKita - ik-quiz.js (hanya dimuat di halaman quiz)
   - Satu pertanyaan per layar, tombol Lanjut aktif setelah soal dijawab
   - Skor langsung (tampilan saja; penilaian resmi tetap di server)
   - Timer bila ada data-batas-detik: saat habis, form dikirim dengan waktu_habis=1
   ========================================================================== */
(function () {
    'use strict';

    var form = document.querySelector('[data-quiz]');
    if (!form) { return; }

    var soal = Array.prototype.slice.call(form.querySelectorAll('[data-soal]'));
    if (!soal.length) { return; }

    var total = soal.length;
    var totalPoin = parseFloat(form.getAttribute('data-total-poin')) || 0;
    var batasDetik = parseInt(form.getAttribute('data-batas-detik'), 10) || 0;

    var elNomor = form.querySelector('[data-quiz-nomor]');
    var elSkor = form.querySelector('[data-quiz-skor]');
    var elBar = form.querySelector('[data-quiz-bar]');
    var elLintasan = form.querySelector('[data-quiz-lintasan]');
    var elWaktu = form.querySelector('[data-quiz-waktu]');
    var elGalat = form.querySelector('[data-quiz-galat]');
    var inputHabis = form.querySelector('[data-quiz-waktu-habis]');
    var tombolLanjut = form.querySelector('[data-quiz-lanjut]');
    var tombolKirim = form.querySelector('[data-quiz-kirim]');
    var tombolKembali = form.querySelector('[data-quiz-kembali]');

    var posisi = 0;
    var sudahKirim = false;

    function terpilih(butir) {
        return butir.querySelector('input[type="radio"]:checked');
    }

    function tampilkanGalat(teks) {
        if (!elGalat) { return; }
        elGalat.textContent = teks;
        elGalat.hidden = !teks;
    }

    function hitungSkor() {
        if (!elSkor) { return; }
        var skor = 0;
        soal.forEach(function (butir) {
            var pilihan = terpilih(butir);
            if (pilihan && pilihan.value === butir.getAttribute('data-benar')) {
                skor += parseFloat(butir.getAttribute('data-poin')) || 0;
            }
        });
        elSkor.textContent = totalPoin > 0 ? Math.round((skor / totalPoin) * 100) : 0;
    }

    function sinkronTombol() {
        var dijawab = !!terpilih(soal[posisi]);
        if (tombolLanjut) { tombolLanjut.disabled = !dijawab; }
        if (tombolKirim) { tombolKirim.disabled = !dijawab; }
    }

    function tampilkan() {
        var terakhir = posisi === total - 1;
        soal.forEach(function (butir, i) { butir.hidden = i !== posisi; });
        if (elNomor) { elNomor.textContent = posisi + 1; }
        if (elBar) { elBar.style.width = ((posisi + 1) / total * 100) + '%'; }
        if (elLintasan) { elLintasan.setAttribute('aria-valuenow', posisi + 1); }
        if (tombolLanjut) { tombolLanjut.hidden = terakhir; }
        if (tombolKirim) { tombolKirim.hidden = !terakhir; }
        if (tombolKembali) {
            tombolKembali.textContent = posisi === 0 ? 'Kembali ke Modul' : 'Kembali';
        }
        tampilkanGalat('');
        sinkronTombol();
    }

    form.addEventListener('change', function (e) {
        if (e.target && e.target.type === 'radio') {
            tampilkanGalat('');
            hitungSkor();
            sinkronTombol();
        }
    });

    if (tombolLanjut) {
        tombolLanjut.addEventListener('click', function () {
            if (!terpilih(soal[posisi])) {
                tampilkanGalat('Pilih salah satu jawaban dulu.');
                return;
            }
            if (posisi < total - 1) {
                posisi++;
                tampilkan();
                window.scrollTo({ top: Math.max(0, form.getBoundingClientRect().top + window.scrollY - 120) });
            }
        });
    }

    if (tombolKembali) {
        tombolKembali.addEventListener('click', function (e) {
            if (posisi > 0) {
                e.preventDefault();
                posisi--;
                tampilkan();
                window.scrollTo({ top: Math.max(0, form.getBoundingClientRect().top + window.scrollY - 120) });
            } else {
                var adaJawaban = form.querySelector('input[type="radio"]:checked');
                var popupKeluar = document.getElementById('modal-keluar-quiz');
                if (adaJawaban && popupKeluar) {
                    e.preventDefault();
                    popupKeluar.classList.add('terbuka');
                    popupKeluar.setAttribute('aria-hidden', 'false');
                    document.body.classList.add('modal-terbuka');
                    var fokusAwal = popupKeluar.querySelector('[data-fokus-awal]');
                    if (fokusAwal) { fokusAwal.focus(); }
                }
            }
        });
    }

    form.addEventListener('submit', function (e) {
        if (sudahKirim) { return; }
        if (!terpilih(soal[posisi])) {
            e.preventDefault();
            tampilkanGalat('Pilih salah satu jawaban dulu.');
            return;
        }
        sudahKirim = true;
        if (tombolKirim) { tombolKirim.setAttribute('aria-busy', 'true'); }
    });

    /* ---------- Timer ---------- */
    if (batasDetik > 0 && elWaktu) {
        var selesaiPada = Date.now() + batasDetik * 1000;

        var perbaruiWaktu = function () {
            var sisa = Math.max(0, Math.ceil((selesaiPada - Date.now()) / 1000));
            var menit = Math.floor(sisa / 60);
            var detik = sisa % 60;
            elWaktu.textContent = (menit < 10 ? '0' : '') + menit + ':' + (detik < 10 ? '0' : '') + detik;
            elWaktu.classList.toggle('quiz__waktu--habis', sisa <= 60);

            if (sisa <= 0) {
                window.clearInterval(pewaktu);
                if (!sudahKirim) {
                    sudahKirim = true;
                    if (inputHabis) { inputHabis.value = '1'; }
                    form.submit();
                }
            }
        };

        var pewaktu = window.setInterval(perbaruiWaktu, 250);
        perbaruiWaktu();
    }

    hitungSkor();
    tampilkan();
})();