/* ==========================================================================
   IsyaratKita - ik-ui.js  (hanya dimuat layout User)
   1. Navbar menjadi solid saat di-scroll (halaman dengan hero foto)
   2. Navbar solid saat panel mobile terbuka
   3. Animasi muncul saat scroll  ([data-ik-muncul])
   4. Tab yang bisa diakses keyboard  ([data-ik-tabs])
   Logika modal, quiz, dan donasi tetap di app.js dan user.js.
   ========================================================================== */
(function () {
    'use strict';

    var nav = document.querySelector('.ik-nav');
    var panel = document.getElementById('panel-navbar');

    /* ---------- 1. Navbar solid saat scroll ---------- */
    if (nav && document.body.classList.contains('situs--hero')) {
        var menunggu = false;
        var perbarui = function () {
            nav.classList.toggle('ik-nav--solid', window.scrollY > 32);
            menunggu = false;
        };
        window.addEventListener('scroll', function () {
            if (!menunggu) {
                menunggu = true;
                window.requestAnimationFrame(perbarui);
            }
        }, { passive: true });
        perbarui();
    }

    /* ---------- 2. Panel mobile terbuka -> navbar solid ---------- */
    if (nav && panel && 'MutationObserver' in window) {
        new MutationObserver(function () {
            nav.classList.toggle('ik-nav--buka', panel.classList.contains('terbuka'));
        }).observe(panel, { attributes: true, attributeFilter: ['class'] });
    }

    /* ---------- 3. Animasi muncul saat scroll ---------- */
    var kurangiGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var target = document.querySelectorAll('[data-ik-muncul]');

    if (!kurangiGerak && 'IntersectionObserver' in window && target.length) {
        var pengamat = new IntersectionObserver(function (daftar) {
            daftar.forEach(function (entri) {
                if (!entri.isIntersecting) { return; }
                entri.target.classList.add('ik-tampak');
                pengamat.unobserve(entri.target);
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        target.forEach(function (el) {
            // Elemen yang sudah terlihat saat halaman dibuka tidak disembunyikan.
            if (el.getBoundingClientRect().top < window.innerHeight) { return; }
            el.classList.add('ik-siap');
            pengamat.observe(el);
        });
    }

    /* ---------- 4. Tab ---------- */
    document.querySelectorAll('[data-ik-tabs]').forEach(function (wadah) {
        var tombol = Array.prototype.slice.call(wadah.querySelectorAll('[role="tab"]'));
        var isi = Array.prototype.slice.call(wadah.querySelectorAll('[role="tabpanel"]'));

        function pilih(indeks, fokus) {
            tombol.forEach(function (t, j) {
                var aktif = indeks === j;
                t.setAttribute('aria-selected', aktif ? 'true' : 'false');
                t.tabIndex = aktif ? 0 : -1;
            });
            isi.forEach(function (p, j) { p.hidden = indeks !== j; });
            if (fokus) { tombol[indeks].focus(); }
        }

        tombol.forEach(function (t, i) {
            t.addEventListener('click', function () { pilih(i, false); });
            t.addEventListener('keydown', function (e) {
                var tujuan = null;
                if (e.key === 'ArrowRight') { tujuan = (i + 1) % tombol.length; }
                else if (e.key === 'ArrowLeft') { tujuan = (i - 1 + tombol.length) % tombol.length; }
                else if (e.key === 'Home') { tujuan = 0; }
                else if (e.key === 'End') { tujuan = tombol.length - 1; }
                if (tujuan !== null) {
                    e.preventDefault();
                    pilih(tujuan, true);
                }
            });
        });
    });
})();