@extends('skklweb-layout.main')
@section('title', 'GPIB SANGKAKALA')

@section('content')

<style>
    /* =====================================================================
       BERANDA GPIB SANGKAKALA
       Seluruh aturan di-scope ke .skkl-page agar tidak bentrok dengan
       halaman lain (diaken, penatua, pelkat, komisi, dll).
       ===================================================================== */
    .skkl-page {
        --skkl-navy: var(--gpib-blue, #0b2545);
        --skkl-navy-deep: var(--gpib-blue-deep, #1d3557);
        --skkl-gold: var(--gpib-gold, #d4af37);
        --skkl-gold-soft: var(--gpib-gold-soft, #e9c46a);
        --skkl-border: var(--gpib-border, rgba(11, 37, 69, 0.12));
        --skkl-muted: #5b6470;
    }

    /* Jarak antar section lebih ringkas di HP, lega di desktop */
    .skkl-page .section-padding {
        padding-top: 3.5rem;
        padding-bottom: 3.5rem;
    }

    /* ---------- Judul section ---------- */
    .skkl-head {
        max-width: 760px;
        margin: 0 auto 2.5rem;
        text-align: center;
    }

    .skkl-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 0.85rem;
        padding: 0.4rem 0.95rem;
        border-radius: 999px;
        background: rgba(212, 175, 55, 0.14);
        border: 1px solid rgba(212, 175, 55, 0.38);
        color: #8a6d1f;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .skkl-title {
        margin: 0;
        color: var(--skkl-navy);
        font-size: clamp(1.55rem, 3.2vw, 2.35rem);
        font-weight: 800;
        line-height: 1.2;
    }

    .skkl-subtitle {
        margin: 0.7rem 0 0;
        color: var(--skkl-muted);
        font-size: 0.98rem;
        line-height: 1.7;
    }

    /* Varian untuk section berlatar gelap */
    .skkl-dark-section .skkl-kicker {
        background: rgba(233, 196, 106, 0.12);
        border-color: rgba(233, 196, 106, 0.35);
        color: var(--skkl-gold-soft);
    }

    .skkl-dark-section .skkl-title { color: #ffffff; }
    .skkl-dark-section .skkl-subtitle { color: rgba(255, 255, 255, 0.75); }

    /* ---------- Hero ---------- */
    .gpib-hero.skkl-hero { padding: 3.25rem 0 5.25rem; }

    .skkl-hero .gpib-vision-title { margin: 0.35rem 0 0.85rem; }

    .skkl-hero-verse {
        margin: 0 0 1.6rem;
        color: rgba(255, 255, 255, 0.85);
        font-size: 1.02rem;
        line-height: 1.75;
    }

    .skkl-hero-verse span {
        color: var(--skkl-gold-soft);
        font-weight: 700;
        white-space: nowrap;
    }

    /* Tombol utama di atas latar navy: pakai aksen emas agar kontras */
    .skkl-page .skkl-hero .btn-primary {
        color: var(--skkl-navy);
        background: linear-gradient(135deg, #f3dc9a 0%, var(--skkl-gold) 100%);
        border-color: transparent;
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.22);
    }

    .skkl-page .skkl-hero .btn-primary:hover,
    .skkl-page .skkl-hero .btn-primary:focus {
        color: var(--skkl-navy-deep);
        background: #ffffff;
        border-color: #ffffff;
    }

    .skkl-hero .gpib-stat { height: 100%; }

    /* ---------- Akses cepat (menumpuk di tepi bawah hero) ---------- */
    .skkl-quickbar-wrap {
        position: relative;
        z-index: 3;
        margin-top: -3.25rem;
    }

    .skkl-quick {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        height: 100%;
        padding: 0.85rem 1rem;
        border: 1px solid var(--skkl-border);
        border-radius: 16px;
        background: #ffffff;
        color: var(--skkl-navy);
        text-decoration: none;
        box-shadow: 0 12px 30px rgba(11, 37, 69, 0.08);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .skkl-quick:hover,
    .skkl-quick:focus {
        color: var(--skkl-navy);
        border-color: rgba(212, 175, 55, 0.5);
        box-shadow: 0 18px 36px rgba(11, 37, 69, 0.14);
        transform: translateY(-3px);
    }

    .skkl-quick-icon {
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(11, 37, 69, 0.06);
        color: var(--skkl-navy);
        font-size: 1rem;
    }

    .skkl-quick-text {
        display: flex;
        flex-direction: column;
        min-width: 0;
        line-height: 1.25;
    }

    .skkl-quick-text strong {
        color: var(--skkl-navy);
        font-size: 0.92rem;
        font-weight: 700;
    }

    .skkl-quick-text small {
        margin-top: 0.15rem;
        color: var(--skkl-muted);
        font-size: 0.78rem;
    }

    /* ---------- Kartu jadwal ibadah ---------- */
    .skkl-jadwal-card {
        position: relative;
        height: 100%;
        padding: 1.5rem 1.35rem;
        border: 1px solid var(--skkl-border);
        border-radius: 18px;
        background: #ffffff;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(11, 37, 69, 0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .skkl-jadwal-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--skkl-gold), var(--skkl-gold-soft));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .skkl-jadwal-card:hover {
        border-color: rgba(212, 175, 55, 0.45);
        box-shadow: 0 18px 36px rgba(11, 37, 69, 0.1);
        transform: translateY(-6px);
    }

    .skkl-jadwal-card:hover::before { opacity: 1; }

    .skkl-jadwal-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin-bottom: 1rem;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--skkl-navy), var(--skkl-navy-deep));
        color: var(--skkl-gold-soft);
        font-size: 1.15rem;
    }

    .skkl-jadwal-title {
        margin: 0 0 0.5rem;
        color: var(--skkl-navy);
        font-size: 1.02rem;
        font-weight: 800;
        line-height: 1.35;
    }

    .skkl-jadwal-desc {
        margin: 0;
        color: var(--skkl-muted);
        font-size: 0.92rem;
        line-height: 1.65;
    }

    /* ---------- Live streaming (section gelap) ---------- */
    .skkl-dark-section {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #081c33 0%, var(--skkl-navy) 55%, var(--skkl-navy-deep) 100%);
    }

    .skkl-dark-section::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 85% 15%, rgba(212, 175, 55, 0.18), transparent 42%);
        pointer-events: none;
    }

    .skkl-dark-section .container {
        position: relative;
        z-index: 1;
    }

    .skkl-video {
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow: 0 24px 50px rgba(0, 0, 0, 0.35);
    }

    .skkl-video iframe { border: 0; }

    .skkl-dark-text {
        margin: 0 0 0.85rem;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.98rem;
        line-height: 1.75;
    }

    .skkl-dark-text-muted {
        color: rgba(255, 255, 255, 0.62);
        font-size: 0.92rem;
    }

    .skkl-page .skkl-dark-section .btn-light:hover,
    .skkl-page .skkl-dark-section .btn-light:focus {
        color: var(--skkl-navy);
        background: var(--skkl-gold-soft);
        border-color: var(--skkl-gold-soft);
    }

    /* ---------- Tabel jadwal kegiatan ---------- */
    .skkl-table-wrap {
        border: 1px solid var(--skkl-border);
        border-radius: 20px;
        background: #ffffff;
        overflow: hidden;
        box-shadow: 0 12px 32px rgba(11, 37, 69, 0.06);
    }

    .skkl-table {
        min-width: 680px;
        margin: 0;
    }

    .skkl-table thead th {
        padding: 0.95rem 1rem;
        border: 0;
        background: linear-gradient(135deg, var(--skkl-navy), var(--skkl-navy-deep));
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .skkl-table thead th:first-child { color: var(--skkl-gold-soft); }

    .skkl-table tbody td {
        padding: 0.9rem 1rem;
        border-color: rgba(11, 37, 69, 0.08);
        vertical-align: middle;
    }

    .skkl-table tbody td:not(:first-child) { text-align: center; }

    .skkl-table tbody td:first-child {
        background: rgba(11, 37, 69, 0.04);
        color: var(--skkl-navy);
        font-weight: 700;
        white-space: nowrap;
    }

    .skkl-table tbody tr:last-child td { border-bottom: 0; }

    .skkl-table .skkl-cell-empty { color: #cbd5e1; }

    .skkl-cell-event {
        display: inline-block;
        padding: 0.3rem 0.7rem;
        border: 1px solid rgba(212, 175, 55, 0.4);
        border-radius: 999px;
        background: rgba(212, 175, 55, 0.16);
        color: var(--skkl-navy);
        font-size: 0.8rem;
        font-weight: 700;
        white-space: nowrap;
    }

    /* ---------- Kartu pengurus (PHMJ) ---------- */
    .skkl-person-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        border: 1px solid var(--skkl-border);
        border-radius: 20px;
        background: #ffffff;
        overflow: hidden;
        box-shadow: 0 10px 28px rgba(11, 37, 69, 0.06);
        transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
    }

    .skkl-person-card:hover {
        border-color: rgba(212, 175, 55, 0.45);
        box-shadow: 0 20px 40px rgba(11, 37, 69, 0.12);
        transform: translateY(-6px);
    }

    .skkl-person-media {
        aspect-ratio: 4 / 4.4;
        background: #e8edf2;
        overflow: hidden;
    }

    .skkl-person-media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        transition: transform 0.6s ease;
    }

    .skkl-person-card:hover .skkl-person-media img { transform: scale(1.05); }

    .skkl-person-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 1rem 0.9rem 1.15rem;
        text-align: center;
    }

    .skkl-person-name {
        margin: 0;
        color: var(--skkl-navy);
        font-size: 1rem;
        font-weight: 800;
        line-height: 1.35;
    }

    .skkl-person-role {
        margin: 0.25rem 0 0.9rem;
        color: var(--skkl-muted);
        font-size: 0.82rem;
    }

    .skkl-person-social {
        display: flex;
        gap: 0.4rem;
        margin-top: auto;
    }

    .skkl-person-social a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(11, 37, 69, 0.07);
        color: var(--skkl-navy);
        font-size: 0.82rem;
        text-decoration: none;
        transition: background 0.25s ease, color 0.25s ease, transform 0.25s ease;
    }

    .skkl-person-social a:hover,
    .skkl-person-social a:focus {
        background: var(--skkl-gold);
        color: #ffffff;
        transform: translateY(-2px);
    }

    /* ---------- Artikel / blog ---------- */
    .blog-card {
        height: 100%;
        border-radius: 20px;
        background: #ffffff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .blog-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 0.9rem 1.9rem rgba(11, 37, 69, 0.12) !important;
    }

    .blog-card .card-body {
        display: flex;
        flex-direction: column;
    }

    .blog-card .card-text {
        flex: 1;
        color: var(--skkl-muted) !important;
        font-size: 0.94rem;
        line-height: 1.7;
    }

    .skkl-post-media {
        aspect-ratio: 16 / 10;
        background: #e8edf2;
        overflow: hidden;
    }

    .skkl-post-media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .blog-card:hover .skkl-post-media img { transform: scale(1.05); }

    .blog-card .card-title {
        color: var(--skkl-navy);
        font-weight: 800;
        line-height: 1.4;
    }

    /* Badge kategori dari controller memakai kelas Bootstrap 5.2+;
       sediakan fallback agar tetap tampil rapi di Bootstrap 5.0 lokal */
    .skkl-page .bg-primary-subtle { background-color: rgba(11, 37, 69, 0.08) !important; }
    .skkl-page .badge.text-primary { color: var(--skkl-navy) !important; }

    .blog-read-more {
        display: inline-flex;
        align-items: center;
        align-self: flex-start;
        margin-top: auto;
        opacity: 1;
        visibility: visible;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .blog-read-more:hover,
    .blog-read-more:focus,
    .blog-read-more:active {
        opacity: 1;
        transform: translateY(-1px);
        box-shadow: 0 0.25rem 0.75rem rgba(11, 37, 69, 0.18);
    }

    /* ---------- PELKAT ---------- */
    .skkl-pelkat-section {
        background: #ffffff;
        border-top: 1px solid var(--skkl-border);
        border-bottom: 1px solid var(--skkl-border);
    }

    /* Matikan gradasi putih bawaan .testimonial-carousel agar kartu tidak pudar */
    .skkl-page .skkl-pelkat::before,
    .skkl-page .skkl-pelkat::after {
        content: none;
        display: none;
    }

    .skkl-pelkat-item { padding: 0.5rem 0.5rem 1rem; }

    .skkl-pelkat-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.9rem;
        min-height: 220px;
        padding: 1.5rem 1rem;
        border: 1px solid var(--skkl-border);
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(11, 37, 69, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .skkl-pelkat-card:hover {
        border-color: rgba(212, 175, 55, 0.5);
        box-shadow: 0 16px 34px rgba(11, 37, 69, 0.1);
        transform: translateY(-5px);
    }

    .skkl-pelkat-card img {
        width: 120px;
        height: 120px;
        object-fit: contain;
    }

    .skkl-pelkat-card span {
        color: var(--skkl-navy);
        font-size: 0.92rem;
        font-weight: 700;
    }

    /* ---------- Peta lokasi ---------- */
    .skkl-map-frame {
        border: 1px solid var(--skkl-border);
        border-radius: 22px;
        background: #ffffff;
        overflow: hidden;
        box-shadow: 0 18px 40px rgba(11, 37, 69, 0.1);
    }

    .skkl-map-frame iframe {
        display: block;
        width: 100%;
        height: 340px;
        border: 0;
    }

    /* ---------- Penyesuaian responsive (mobile-first) ---------- */
    @media (max-width: 575.98px) {
        .skkl-quickbar-wrap { margin-top: -2.5rem; }

        .skkl-quick {
            flex-direction: column;
            gap: 0.4rem;
            padding: 0.75rem 0.4rem;
            text-align: center;
        }

        .skkl-quick-icon {
            flex: 0 0 auto;
            width: 36px;
            height: 36px;
            font-size: 0.9rem;
        }

        .skkl-quick-text strong { font-size: 0.78rem; }
        .skkl-quick-text small { display: none; }

        .skkl-person-name { font-size: 0.86rem; }
        .skkl-person-role { font-size: 0.74rem; }
        .skkl-person-body { padding: 0.85rem 0.6rem 1rem; }
        .skkl-pelkat-card { min-height: 190px; padding: 1.15rem 0.75rem; }
        .skkl-pelkat-card img { width: 96px; height: 96px; }
    }

    @media (min-width: 768px) {
        .skkl-page .section-padding {
            padding-top: 5rem;
            padding-bottom: 5rem;
        }

        .skkl-map-frame iframe { height: 420px; }
    }

    @media (min-width: 992px) {
        .gpib-hero.skkl-hero { padding: 4.5rem 0 6rem; }
    }

    /* Tombol outline di atas section gelap */
    .skkl-page .skkl-dark-section .btn-outline-primary {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.4);
    }

    .skkl-page .skkl-dark-section .btn-outline-primary:hover,
    .skkl-page .skkl-dark-section .btn-outline-primary:focus {
        color: var(--skkl-navy);
        background: var(--skkl-gold-soft);
        border-color: var(--skkl-gold-soft);
    }

    /* =====================================================================
       POP-UP JEMAAT (dipakai bila modal pengumuman diaktifkan kembali)
       ===================================================================== */
    .popup-jemaat-content {
        overflow: hidden;
        border-radius: 0.5rem;
        border: none;
        max-height: 85vh;
    }

    .popup-jemaat-body {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        height: 100%;
    }

    .popup-jemaat-left {
        flex: 0 0 380px;
        max-width: 380px;
        height: 100%;
    }

    .popup-jemaat-left .popup-jemaat-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center center;
        display: block;
    }

    .popup-jemaat-right {
        flex: 1 1 0;
        overflow: auto;
        min-width: 0;
    }

    @media (max-width: 991.98px) {
        .popup-jemaat-body { flex-wrap: wrap; }

        .popup-jemaat-left {
            flex-basis: 100%;
            max-width: 100%;
            height: auto;
        }

        .popup-jemaat-left .popup-jemaat-img {
            height: auto;
            max-height: 450px;
            width: 100%;
            object-fit: contain;
            background-color: #000;
        }

        .popup-jemaat-right { padding: 1rem 1rem 1.25rem 1rem; }
    }

    @media (max-width: 575.98px) {
        .skkl-page .modal { overflow: auto !important; }

        .skkl-page .modal-dialog {
            max-height: 95vh;
            margin: 1rem;
        }

        .popup-jemaat-content {
            max-height: 95vh;
            display: flex;
            flex-direction: column;
        }

        .popup-jemaat-body {
            flex-direction: column;
            height: auto;
        }

        .popup-jemaat-left {
            flex-basis: 100%;
            max-width: 100%;
            height: 60vh;
        }

        .popup-jemaat-left .popup-jemaat-img {
            max-height: 100%;
            width: auto;
            height: 100%;
            object-fit: contain;
            display: block;
            margin: 0 auto;
            background-color: #000;
        }

        .popup-jemaat-right {
            max-height: calc(90vh - 60vh);
            overflow: auto;
            -webkit-overflow-scrolling: touch;
        }
    }
</style>

{{-- =====================================================================
     START: TEMA NATAL 2026 (1/3) - GAYA / CSS
     ---------------------------------------------------------------------
     Seluruh aturan di-scope ke .skkl-page.christmas-theme sehingga hanya
     berlaku di halaman beranda ini (tidak mengganggu subpage lain).
     Warna brand navy + gold GPIB Sangkakala tetap dipertahankan; merah
     Natal hanya dipakai sebagai aksen tipis.

     CARA MENONAKTIFKAN (setelah musim Natal selesai):
       1) Hapus class "christmas-theme" pada <div class="skkl-page ...">
          di bawah  -> banner, ornamen, CSS, dan efek salju ikut mati.
       2) Atau hapus seluruh blok bertanda START/END TEMA NATAL 2026
          (ada 3 blok: 1/3 CSS, 2/3 banner+ornamen, 3/3 script salju).
     ===================================================================== --}}
<style>
    /* ---------- Token warna tema (aksen, bukan pengganti warna brand) ---------- */
    .skkl-page.christmas-theme {
        --xmas-red: #c0392b;
        --xmas-red-soft: #e2624f;
        --xmas-gold: var(--skkl-gold, #d4af37);
        --xmas-gold-soft: var(--skkl-gold-soft, #e9c46a);
    }

    /* Elemen Natal tersembunyi selama class .christmas-theme tidak aktif */
    .skkl-page .xmas-banner-wrap,
    .skkl-page .xmas-snow-canvas,
    .skkl-page .xmas-hero-ornaments { display: none; }

    .skkl-page.christmas-theme .xmas-banner-wrap,
    .skkl-page.christmas-theme .xmas-snow-canvas,
    .skkl-page.christmas-theme .xmas-hero-ornaments { display: block; }

    /* ---------- Efek salju halus (canvas, hanya di area Hero) ---------- */
    .skkl-page .xmas-snow-canvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        pointer-events: none; /* tidak pernah menghalangi klik atau seleksi teks */
    }

    /* ---------- Banner sapaan Natal ---------- */
    .skkl-page .xmas-banner-wrap {
        position: relative;
        z-index: 1;
    }

    .skkl-page .xmas-banner {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        margin: 0 0 1.6rem;
        padding: 0.7rem 1.1rem;
        border-radius: 16px;
        background: linear-gradient(135deg, rgba(192, 57, 43, 0.22) 0%, rgba(212, 175, 55, 0.18) 100%);
        border: 1px solid rgba(233, 196, 106, 0.4);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
        color: #ffffff;
        animation: xmasBannerIn 0.8s ease both;
    }

    .skkl-page .xmas-banner-text {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
        min-width: 0;
    }

    .skkl-page .xmas-banner-text strong {
        font-size: clamp(0.95rem, 1.5vw, 1.08rem);
        font-weight: 800;
        letter-spacing: 0.01em;
        line-height: 1.3;
    }

    .skkl-page .xmas-banner-text small {
        color: rgba(255, 255, 255, 0.82);
        font-size: 0.8rem;
        line-height: 1.45;
    }

    /* Info tambahan (mis. jadwal libur operasional) */
    .skkl-page .xmas-banner-note {
        margin-top: 0.15rem;
        color: var(--xmas-gold-soft);
        font-size: 0.78rem;
        font-weight: 600;
        line-height: 1.45;
    }

    /* ---------- Ornamen SVG minimalis (bintang & snowflake) ---------- */
    .skkl-page .xmas-orn {
        flex: 0 0 auto;
        width: 22px;
        height: 22px;
        pointer-events: none;
    }

    .skkl-page .xmas-orn-star { color: var(--xmas-gold-soft); }

    .skkl-page .xmas-orn-flake { color: var(--xmas-red-soft); }

    .skkl-page .xmas-hero-ornaments {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
    }

    .skkl-page.christmas-theme .xmas-hero-ornaments .xmas-orn {
        position: absolute;
        opacity: 0.34;
        animation: xmasTwinkle 4.5s ease-in-out infinite;
        filter: drop-shadow(0 0 12px rgba(233, 196, 106, 0.35));
    }

    .skkl-page.christmas-theme .xmas-hero-ornaments .xmas-orn-star {
        top: 1.4rem;
        right: 2.2rem;
        width: 34px;
        height: 34px;
    }

    .skkl-page.christmas-theme .xmas-hero-ornaments .xmas-orn-flake {
        bottom: 1.6rem;
        left: 1.6rem;
        width: 42px;
        height: 42px;
        animation-delay: 1.2s;
    }

    /* ---------- Aksen tipis pada CTA hero & kartu unggulan ---------- */
    .skkl-page.christmas-theme .skkl-hero .btn-primary::after {
        content: "";
        display: inline-block;
        width: 15px;
        height: 15px;
        margin-left: 0.55rem;
        vertical-align: -2px;
        background-color: currentColor;
        -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M12 1.8l2.7 6.1 6.6.6-5 4.4 1.5 6.5L12 16l-5.8 3.4 1.5-6.5-5-4.4 6.6-.6L12 1.8z'/%3E%3C/svg%3E") center / contain no-repeat;
        mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M12 1.8l2.7 6.1 6.6.6-5 4.4 1.5 6.5L12 16l-5.8 3.4 1.5-6.5-5-4.4 6.6-.6L12 1.8z'/%3E%3C/svg%3E") center / contain no-repeat;
    }

    .skkl-page.christmas-theme .skkl-hero .gpib-hero-card {
        position: relative;
        box-shadow: 0 0 0 1px rgba(212, 175, 55, 0.45), 0 24px 60px rgba(11, 37, 69, 0.16) !important;
    }

    .skkl-page.christmas-theme .skkl-hero .gpib-hero-card::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, var(--xmas-red) 0%, var(--xmas-gold) 50%, var(--xmas-red) 100%);
        pointer-events: none;
    }

    .skkl-page.christmas-theme .skkl-quick {
        border-color: rgba(212, 175, 55, 0.32);
    }

    /* ---------- Animasi ringan (dihormati preferensi reduced-motion) ---------- */
    @keyframes xmasBannerIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes xmasTwinkle {
        0%, 100% { opacity: 0.34; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(1.08); }
    }

    @media (max-width: 575.98px) {
        .skkl-page .xmas-banner {
            flex-wrap: wrap;
            justify-content: flex-start;
            gap: 0.5rem;
            padding: 0.75rem 0.9rem;
        }

        .skkl-page.christmas-theme .xmas-hero-ornaments .xmas-orn-star { display: none; }

        .skkl-page.christmas-theme .xmas-hero-ornaments .xmas-orn-flake {
            width: 30px;
            height: 30px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .skkl-page.christmas-theme .xmas-banner { animation: none; }

        .skkl-page.christmas-theme .xmas-hero-ornaments .xmas-orn { animation: none; }

        .skkl-page .xmas-snow-canvas { display: none; }
    }
</style>
{{-- END: TEMA NATAL 2026 (1/3) --}}

{{-- Toggle tema: hapus kata "christmas-theme" pada class di bawah untuk mematikan tema Natal --}}
<div class="skkl-page christmas-theme">

    <!-- Hero / Welcome Start -->
    <section class="gpib-hero skkl-hero" id="section_1" aria-label="Welcome to GPIB Sangkakala">
        {{-- =====================================================================
             START: TEMA NATAL 2026 (2/3) - BANNER & ORNAMEN (area Hero)
             ---------------------------------------------------------------------
             Canvas salju + ornamen bersifat dekoratif (aria-hidden,
             pointer-events: none) sehingga tidak mengganggu klik maupun
             pembacaan teks. Teks banner hanya satu baris dan tidak
             mengubah struktur konten utama gereja.
             ===================================================================== --}}
        <canvas id="xmasSnowCanvas" class="xmas-snow-canvas" aria-hidden="true"></canvas>

        <div class="xmas-hero-ornaments" aria-hidden="true">
            <svg class="xmas-orn xmas-orn-star" viewBox="0 0 24 24" fill="currentColor" focusable="false">
                <path d="M12 1.8l2.7 6.1 6.6.6-5 4.4 1.5 6.5L12 16l-5.8 3.4 1.5-6.5-5-4.4 6.6-.6L12 1.8z" />
            </svg>
            <svg class="xmas-orn xmas-orn-flake" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.5" stroke-linecap="round" focusable="false">
                <path d="M12 2v20" />
                <path d="M3.4 6.9l17.2 10.2M20.6 6.9L3.4 17.1" />
                <path d="M12 5.6L9.6 3.9M12 5.6l2.4-1.7M12 18.4l-2.4 1.7M12 18.4l2.4 1.7" />
            </svg>
        </div>

        <div class="xmas-banner-wrap">
            <div class="container">
                <div class="xmas-banner" role="note">
                    <svg class="xmas-orn xmas-orn-star" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                        focusable="false">
                        <path d="M12 1.8l2.7 6.1 6.6.6-5 4.4 1.5 6.5L12 16l-5.8 3.4 1.5-6.5-5-4.4 6.6-.6L12 1.8z" />
                    </svg>
                    <span class="xmas-banner-text">
                        <strong>Selamat Hari Natal 2026 &amp; Tahun Baru 2027</strong>
                        <small>Terang itu Bercahaya di dalam Kegelapan (Yohanes 1:5)</small>
                        {{-- Info jadwal libur operasional (opsional). Buka komentar di bawah dan sesuaikan
                             tanggalnya bila ingin ditampilkan:
                        <span class="xmas-banner-note"><i class="fa fa-info-circle me-1"></i>Sekretariat
                            Jemaat libur pada 25 Desember 2026 &amp; 1 Januari 2027.</span>
                        --}}
                    </span>
                    <svg class="xmas-orn xmas-orn-flake" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" aria-hidden="true" focusable="false">
                        <path d="M12 2v20" />
                        <path d="M3.4 6.9l17.2 10.2M20.6 6.9L3.4 17.1" />
                        <path d="M12 5.6L9.6 3.9M12 5.6l2.4-1.7M12 18.4l-2.4 1.7M12 18.4l2.4 1.7" />
                    </svg>
                </div>
            </div>
        </div>
        {{-- END: TEMA NATAL 2026 (2/3) --}}

        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="mb-3">
                        <span class="gpib-badge"><i class="fa fa-church"></i>Gereja Protestan Indonesia di Bagian Barat</span>
                    </div>
                    <span class="gpib-kicker">Visi GPIB</span>
                    <h2 class="gpib-vision-title">Gereja Yang Hidup Untuk Keadilan, Kebenaran dan Pemulihan</h2>
                    <h3 class="gpib-theme-title">Tema 5 Tahun</h3>
                    <p class="skkl-hero-verse">
                        Tuhan Ada Terlebih Dahulu Dari Segala Sesuatu, dan Segala Sesuatu Ada di Dalam DIA
                        <span>(Kolose 1:17)</span>
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="#section_2" class="btn btn-primary btn-lg px-4 py-3">
                            <i class="fa fa-calendar-alt me-2"></i>Lihat Jadwal Ibadah
                        </a>
                        <a href="#section_3" class="btn btn-outline-primary btn-lg px-4 py-3">
                            <i class="fa fa-play-circle me-2"></i>Live Streaming
                        </a>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-6 col-sm-4">
                            <div class="gpib-stat">
                                <strong>09.00 WIB</strong>
                                <span>Ibadah Pagi</span>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="gpib-stat">
                                <strong>18.00 WIB</strong>
                                <span>Ibadah Sore</span>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="gpib-stat">
                                <strong>09.00 WIB</strong>
                                <span>IHMPA &amp; IHMPT</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="gpib-hero-card shadow-lg">
                        <img src="{{ url('assets_skklweb/img/gpib-sangkakala-setelah-renovasi.jpg') }}"
                            alt="Gedung GPIB Sangkakala" class="img-fluid gpib-hero-image">
                        <div class="gpib-hero-card-body">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <span class="gpib-kicker mb-0">Misi GPIB</span>
                                <span class="gpib-pill"><i class="fa fa-heart me-2"></i>Damai Sejahtera</span>
                            </div>
                            <ul class="gpib-list list-unstyled mb-0">
                                <li><i class="fa fa-check-circle me-2"></i>Menjadi persekutuan yang menghidupi keadilan</li>
                                <li><i class="fa fa-check-circle me-2"></i>Menjadi pribadi teladan dalam melaksanakan kebenaran Allah</li>
                                <li><i class="fa fa-check-circle me-2"></i>Mendorong pemulihan bagi seluruh ciptaan melalui kepedulian lingkungan, keadilan sosial, dan hidup yang berkelanjutan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero / Welcome End -->

    <!-- Akses Cepat Start -->
    <div class="container skkl-quickbar-wrap">
        <div class="row g-2 g-sm-3">
            <div class="col-4">
                <a class="skkl-quick" href="{{ route('warta.jemaat') }}" target="_blank" rel="noopener">
                    <span class="skkl-quick-icon"><i class="fa fa-file-pdf"></i></span>
                    <span class="skkl-quick-text">
                        <strong>Warta Jemaat</strong>
                        <small>Unduh edisi terbaru</small>
                    </span>
                </a>
            </div>
            <div class="col-4">
                <a class="skkl-quick" href="{{ route('taib') }}" target="_blank" rel="noopener">
                    <span class="skkl-quick-icon"><i class="fa fa-file-alt"></i></span>
                    <span class="skkl-quick-text">
                        <strong>Tata Ibadah</strong>
                        <small>Urutan liturgi ibadah</small>
                    </span>
                </a>
            </div>
            <div class="col-4">
                <a class="skkl-quick" href="#section_7">
                    <span class="skkl-quick-icon"><i class="fa fa-map-marker-alt"></i></span>
                    <span class="skkl-quick-text">
                        <strong>Lokasi</strong>
                        <small>Peta &amp; alamat gereja</small>
                    </span>
                </a>
            </div>
        </div>
    </div>
    <!-- Akses Cepat End -->

    @php
        $jadwalIbadah = [
            ['icon' => 'fa-child', 'title' => 'IHMPA', 'desc' => 'Ibadah Hari Minggu Pelayanan Anak di Gedung Serba Guna lt 1, pada pukul 09.00 wib.'],
            ['icon' => 'fa-user-friends', 'title' => 'IHMPT', 'desc' => 'Ibadah Hari Minggu Persekutuan Teruna di Gedung Serba Guna lt 2, pada pukul 09.00 wib.'],
            ['icon' => 'fa-church', 'title' => 'Ibadah Pagi', 'desc' => 'Ibadah Hari Minggu (Dewasa) di Gedung Gereja diadakan pada pukul 09.00 wib.'],
            ['icon' => 'fa-church', 'title' => 'Ibadah Sore', 'desc' => 'Ibadah Hari Minggu (Dewasa) di Gedung Gereja diadakan pada pukul 18.00 wib.'],
            ['icon' => 'fa-users', 'title' => 'Gerakan Pemuda', 'desc' => 'Ibadah Setiap Hari Jumat di Gedung Serba Guna lt 1, pada pukul 20.00 wib.'],
            ['icon' => 'fa-user-tie', 'title' => 'Persekutuan Kaum Bapak', 'desc' => 'Ibadah Setiap hari Jumat di Gedung Gereja pada pukul 19.00 wib.'],
            ['icon' => 'fa-female', 'title' => 'Persekutuan Kaum Perempuan', 'desc' => 'Ibadah Setiap Hari Sabtu di GSG Lt 2 pada pukul 11.00 wib.'],
            ['icon' => 'fa-user-plus', 'title' => 'Persekutuan Kaum Lanjut Usia', 'desc' => 'Ibadah Setiap Hari Sabtu di Gedung Gereja pada pukul 11.00.'],
        ];
    @endphp

    <!-- Jadwal Ibadah Start -->
    <section class="section-padding" id="section_2">
        <div class="container">
            <div class="skkl-head wow fadeInUp" data-wow-delay="0.1s">
                <span class="skkl-kicker"><i class="fa fa-church"></i>Ibadah</span>
                <h2 class="skkl-title">Jadwal Ibadah</h2>
                <p class="skkl-subtitle">
                    Persekutuan ibadah yang berlangsung setiap pekan di GPIB Sangkakala, dari pelayanan anak
                    hingga persekutuan kaum lanjut usia.
                </p>
            </div>
            <div class="row g-3 g-md-4">
                @foreach ($jadwalIbadah as $item)
                    <div class="col-12 col-sm-6 col-lg-3 wow fadeInUp"
                        data-wow-delay="{{ number_format(0.1 + ($loop->index * 0.1), 1) }}s">
                        <div class="skkl-jadwal-card">
                            <span class="skkl-jadwal-icon"><i class="fa {{ $item['icon'] }}"></i></span>
                            <h3 class="skkl-jadwal-title">{{ $item['title'] }}</h3>
                            <p class="skkl-jadwal-desc">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- Jadwal Ibadah End -->

    <!-- Livestream Start -->
    <section class="skkl-dark-section section-padding" id="section_3">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="skkl-video ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/{{ optional($linkUtube)->link_utube }}"
                            title="Live Streaming GPIB Sangkakala" loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.2s">
                    <span class="skkl-kicker"><i class="fa fa-play-circle"></i>Live Streaming</span>
                    <h2 class="skkl-title">{{ optional($linkUtube)->subject ?? 'Ibadah GPIB Sangkakala' }}</h2>
                    @if (!empty($formatDate))
                        <p class="skkl-dark-text skkl-dark-text-muted mt-2 mb-0">
                            <i class="fa fa-calendar-alt me-2"></i>{{ $formatDate }}
                        </p>
                    @endif
                    <p class="skkl-dark-text mt-3">{{ optional($linkUtube)->keterangan }}</p>
                    <p class="skkl-dark-text skkl-dark-text-muted">{{ optional($linkUtube)->sub_header }}</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a class="btn btn-light btn-lg px-4 py-3" href="{{ route('warta.jemaat') }}"
                            target="_blank" rel="noopener">
                            <i class="fa fa-file-pdf me-2"></i>Warta Jemaat
                        </a>
                        <a class="btn btn-outline-primary btn-lg px-4 py-3" href="{{ route('taib') }}"
                            target="_blank" rel="noopener">
                            <i class="fa fa-file-pdf me-2"></i>Tata Ibadah
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Livestream End -->

    <!-- Jadwal Kegiatan Start -->
    <section class="section-padding" id="section_4">
        <div class="container">
            <div class="skkl-head wow fadeInUp" data-wow-delay="0.1s">
                <span class="skkl-kicker"><i class="fa fa-calendar-week"></i>Timetable</span>
                <h2 class="skkl-title">Jadwal Kegiatan Sepekan</h2>
                <p class="skkl-subtitle">Kegiatan pelayanan dan persekutuan jemaat yang berlangsung setiap pekan.</p>
            </div>
            <div class="skkl-table-wrap wow fadeInUp" data-wow-delay="0.2s">
                <div class="table-responsive">
                    <table class="table skkl-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col"><i class="fa fa-calendar-week me-2"></i>Waktu</th>
                                <th scope="col">Mon</th>
                                <th scope="col">Tue</th>
                                <th scope="col">Wed</th>
                                <th scope="col">Thu</th>
                                <th scope="col">Fri</th>
                                <th scope="col">Sat</th>
                                <th scope="col">Sun</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>11.00</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                            </tr>
                            <tr>
                                <td>13.00</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                            </tr>
                            <tr>
                                <td>19.00</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td><span class="skkl-cell-event">Rapat PHMJ</span></td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                                <td class="skkl-cell-empty">&ndash;</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <!-- Jadwal Kegiatan End -->

    @php
        $phmj = [
            ['img' => 'pdt_leli.jpeg', 'name' => 'Pdt. Wilhelmina Lawalata', 'role' => 'Ketua Majelis Jemaat', 'wa' => '#'],
            ['img' => 'pnt_sumantri.jpg', 'name' => 'Pnt. Sumantri Purba', 'role' => 'Ketua I', 'wa' => '628129317212'],
            ['img' => 'pnt_sarwoto.jpg', 'name' => 'Pnt. Sarwoto', 'role' => 'Ketua II', 'wa' => '6281546233021'],
            ['img' => 'pnt_rudy.jpg', 'name' => 'Pnt. Rudy Lumentut', 'role' => 'Ketua III', 'wa' => '62811771958'],
            ['img' => 'pnt_sylvi.jpg', 'name' => 'Pnt. Silvya A. Tupamahu', 'role' => 'Sekretaris', 'wa' => '628161437690'],
            ['img' => 'dkn_eva.jpg', 'name' => 'Dkn. Eva Marbun', 'role' => 'Sekretaris I', 'wa' => '628129426364'],
            ['img' => 'dkn_novny.jpg', 'name' => 'Dkn. Novny M. Pormes', 'role' => 'Bendahara', 'wa' => '6281398054475'],
        ];
    @endphp

    <!-- PHMJ Start -->
    <section class="section-padding" id="section_5">
        <div class="container">
            <div class="skkl-head wow fadeInUp" data-wow-delay="0.1s">
                <span class="skkl-kicker"><i class="fa fa-user-plus"></i>PHMJ</span>
                <h2 class="skkl-title">Pelaksana Harian Majelis Jemaat</h2>
                <p class="skkl-subtitle">Presbiter yang melayani dan mendampingi jemaat GPIB Sangkakala.</p>
            </div>
            <div class="row g-3 g-md-4 justify-content-center">
                @foreach ($phmj as $person)
                    <div class="col-6 col-md-4 col-lg-3 wow fadeInUp"
                        data-wow-delay="{{ number_format(0.1 + ($loop->index * 0.1), 1) }}s">
                        <div class="skkl-person-card">
                            <div class="skkl-person-media">
                                <img src="{{ url('assets_skklweb/img/presbiter/' . $person['img']) }}"
                                    alt="{{ $person['name'] }}" loading="lazy">
                            </div>
                            <div class="skkl-person-body">
                                <h3 class="skkl-person-name">{{ $person['name'] }}</h3>
                                <p class="skkl-person-role">{{ $person['role'] }}</p>
                                <div class="skkl-person-social">
                                    <a href="#" aria-label="Facebook {{ $person['name'] }}"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" aria-label="Instagram {{ $person['name'] }}"><i class="fab fa-instagram"></i></a>
                                    @if ($person['wa'] !== '#')
                                        <a href="https://wa.me/{{ $person['wa'] }}" target="_blank" rel="noopener"
                                            aria-label="WhatsApp {{ $person['name'] }}"><i class="fab fa-whatsapp"></i></a>
                                    @else
                                        <a href="https://wa.me/#" target="_blank" rel="noopener"
                                            aria-label="WhatsApp {{ $person['name'] }}"><i class="fab fa-whatsapp"></i></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- PHMJ End -->

    <!-- Blog / News Start -->
    <section class="section-padding" id="section_blog">
        <div class="container">
            <div class="skkl-head wow fadeInUp" data-wow-delay="0.1s">
                <span class="skkl-kicker"><i class="fa fa-file-alt"></i>Blog &amp; Berita</span>
                <h2 class="skkl-title">Kabar, Renungan, dan Kegiatan Jemaat</h2>
                <p class="skkl-subtitle">Informasi terbaru dari pelayanan dan persekutuan GPIB Sangkakala.</p>
            </div>

            @if (!empty($posts))
                <div class="row g-4">
                    @foreach ($posts as $post)
                        <div class="col-12 col-md-6 col-lg-4 wow fadeInUp"
                            data-wow-delay="{{ number_format(0.1 + ($loop->index * 0.1), 1) }}s">
                            <div class="card blog-card border-0 shadow-sm overflow-hidden">
                                <div class="skkl-post-media">
                                    <img src="{{ $post['featured_image'] ?? url('assets_skklweb/img/gpib-sangkakala-setelah-renovasi.jpg') }}"
                                        class="card-img-top" alt="{{ $post['title'] }}" loading="lazy">
                                </div>
                                <div class="card-body p-4">
                                    <span class="badge {{ $post['category_class'] ?? 'bg-primary-subtle text-primary' }} mb-3">{{ $post['category_label'] ?? 'Artikel' }}</span>
                                    <h5 class="card-title mb-3">{{ $post['title'] }}</h5>
                                    <p class="card-text text-muted mb-4">{{ $post['excerpt'] ?: 'Baca informasi lengkap di artikel resmi kami.' }}</p>
                                    <a href="{{ $post['read_more_link'] ?? $post['link'] ?? config('services.wordpress.site_url') }}"
                                        target="_blank" rel="noopener noreferrer" class="btn btn-primary blog-read-more">
                                        Baca Selengkapnya <i class="fa fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-light border text-center mb-0" role="alert">
                    Belum ada artikel terbaru dari WordPress saat ini.
                </div>
            @endif

            <div class="text-center mt-5 wow fadeInUp" data-wow-delay="0.4s">
                <a href="{{ config('services.wordpress.site_url') }}" target="_blank" rel="noopener noreferrer"
                    class="btn btn-primary btn-lg px-5 py-3">
                    Lihat Semua Artikel <i class="fa fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>
    <!-- Blog / News End -->

    @php
        $pelkat = [
            ['img' => 'pelkat_pt.png', 'name' => 'Persekutuan Teruna (PT)'],
            ['img' => 'pelkat_gp.png', 'name' => 'Gerakan Pemuda (GP)'],
            ['img' => 'pelkat_pkp.png', 'name' => 'Persekutuan Kaum Perempuan (PKP)'],
            ['img' => 'pelkat_pkb.png', 'name' => 'Persekutuan Kaum Bapak (PKB)'],
            ['img' => 'pelkat_pklu.png', 'name' => 'Persekutuan Kaum Lanjut Usia (PKLU)'],
            ['img' => 'pelkat_pa.png', 'name' => 'Pelayanan Anak (PA)'],
        ];
    @endphp

    <!-- PELKAT Start -->
    <section class="section-padding skkl-pelkat-section" id="section_6">
        <div class="container">
            <div class="skkl-head wow fadeInUp" data-wow-delay="0.1s">
                <span class="skkl-kicker"><i class="fa fa-heart"></i>PELKAT</span>
                <h2 class="skkl-title">Pelayanan Kategorial</h2>
                <p class="skkl-subtitle">Pelayanan menurut kelompok usia dan kategorial di GPIB Sangkakala.</p>
            </div>
            <div class="owl-carousel testimonial-carousel skkl-pelkat">
                @foreach ($pelkat as $item)
                    <div class="testimonial-item skkl-pelkat-item">
                        <div class="skkl-pelkat-card">
                            <img src="{{ url('assets_skklweb/img/' . $item['img']) }}"
                                alt="{{ $item['name'] }}" loading="lazy">
                            <span>{{ $item['name'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- PELKAT End -->

    <!-- Maps Start -->
    <section class="section-padding" id="section_7">
        <div class="container">
            <div class="skkl-head wow fadeInUp" data-wow-delay="0.1s">
                <span class="skkl-kicker"><i class="fa fa-map-marker-alt"></i>Maps</span>
                <h2 class="skkl-title">Lokasi Kami</h2>
                <p class="skkl-subtitle">
                    Jl. Teratai Ujung No. 155 A, Komplek Kodam, Kebon Jeruk, Jakarta Barat 11530
                </p>
            </div>
            <div class="skkl-map-frame wow fadeInUp" data-wow-delay="0.2s">
                <iframe title="Peta lokasi GPIB Sangkakala" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://maps.google.com/maps?q=gpib sangkakala&t=&z=16&ie=UTF8&iwloc=&output=embed"></iframe>
            </div>
        </div>
    </section>
    <!-- Maps End -->

    {{-- ==================================================================
        Modal Pop-up Pengumuman (nonaktif).
        Hapus tanda komentar Blade di bawah untuk menampilkan kembali.
        ================================================================== --}}
    {{--
    <div class="modal fade" id="announcementModal" tabindex="-1" aria-labelledby="announcementModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content popup-jemaat-content shadow-lg">
                <div class="modal-body p-0 position-relative popup-jemaat-body">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3 bg-white p-2 rounded-circle shadow-sm"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="row g-0 align-items-center">
                        <div class="col-lg-5 popup-jemaat-left bg-dark d-flex justify-content-center align-items-center p-0">
                            <img src="{{ url('assets_skklweb/img/sertijab.jpeg') }}" alt="Utus Sambut" class="popup-jemaat-img">
                        </div>
                        <div class="col-lg-7 popup-jemaat-right p-4 p-lg-5">
                            <span class="badge bg-danger mb-2">Pengumuman Penting</span>
                            <h4 class="fw-bold mb-3" id="announcementModalLabel">Utus Sambut Ketua Majelis Jemaat</h4>
                            <p class="text-secondary small mb-3">
                                Dalam rangka Acara <strong>Utus Sambut Ketua Majelis Jemaat</strong> yang akan diadakan pada:
                            </p>
                            <ul class="list-unstyled small text-secondary mb-3 ps-2 border-start border-3 border-danger">
                                <li><strong>Hari/Tanggal:</strong> Minggu, 24 Agustus 2026</li>
                                <li><strong>Pukul:</strong> 16.00 WIB</li>
                            </ul>
                            <p class="text-secondary small mb-3">
                                Maka seluruh pelaksanaan <strong>Ibadah Hari Minggu</strong> pada tanggal tersebut ditiadakan, meliputi:
                            </p>
                            <ul class="small text-secondary mb-4">
                                <li>IHMPA &amp; IHMPT</li>
                                <li>IHM Pukul 09.00 WIB</li>
                                <li>IHM Pukul 18.00 WIB</li>
                            </ul>
                            <div class="alert alert-warning small mb-0 py-2" role="alert">
                                Jemaat diundang untuk bersama-sama mengikuti ibadah dan acara utus sambut pada pukul 16.00 WIB.
                                Tuhan memberkati.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    --}}

    {{-- Script otomatis menampilkan pop-up saat halaman dimuat.
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var modalEl = document.getElementById('announcementModal');
            if (modalEl) {
                new bootstrap.Modal(modalEl).show();
            }
        });
    </script>
    --}}

    {{-- =====================================================================
         START: TEMA NATAL 2026 (3/3) - EFEK SALJU HALUS (canvas)
         ---------------------------------------------------------------------
         Salju digambar hanya di dalam area Hero. Canvas bersifat
         pointer-events: none sehingga tidak menghalangi klik, scroll, atau
         pembacaan teks. Animasi berhenti otomatis saat tab tidak aktif,
         saat Hero keluar dari viewport, dan saat pengguna mengaktifkan
         prefers-reduced-motion. Bila class "christmas-theme" tidak ada,
         script ini langsung berhenti tanpa menggambar apa pun.
         ===================================================================== --}}
    <script>
        (function () {
            'use strict';

            /* Toggle tema: cukup hapus class "christmas-theme" pada .skkl-page untuk mematikan */
            if (!document.querySelector('.skkl-page.christmas-theme')) { return; }

            var canvas = document.getElementById('xmasSnowCanvas');
            if (!canvas || !canvas.getContext) { return; }

            var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduceMotion) { return; }

            var ctx = canvas.getContext('2d');
            var hero = canvas.parentElement;
            var flakes = [];
            var w = 0, h = 0;
            var dpr = Math.min(window.devicePixelRatio || 1, 2);
            var rafId = null;
            var heroVisible = true;

            function rnd(min, max) { return Math.random() * (max - min) + min; }

            function makeFlake(seed) {
                var r = rnd(0.7, 2.0);
                return {
                    x: rnd(0, w),
                    y: seed ? rnd(0, h) : rnd(-20, -4),
                    r: r,
                    speed: rnd(0.25, 0.7) + r * 0.08,
                    drift: rnd(-0.22, 0.22),
                    sway: rnd(0, Math.PI * 2),
                    swaySpeed: rnd(0.008, 0.018),
                    alpha: rnd(0.25, 0.7)
                };
            }

            function buildFlakes() {
                var total = Math.round((w * h) / 26000);
                total = Math.max(12, Math.min(64, total));
                flakes = [];
                for (var i = 0; i < total; i++) { flakes.push(makeFlake(true)); }
            }

            function resize() {
                w = hero.clientWidth;
                h = hero.clientHeight;
                canvas.width = Math.round(w * dpr);
                canvas.height = Math.round(h * dpr);
                canvas.style.width = w + 'px';
                canvas.style.height = h + 'px';
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                buildFlakes();
            }

            function draw() {
                ctx.clearRect(0, 0, w, h);
                for (var i = 0; i < flakes.length; i++) {
                    var f = flakes[i];
                    f.sway += f.swaySpeed;
                    f.y += f.speed;
                    f.x += f.drift + Math.sin(f.sway) * 0.35;

                    if (f.y - f.r > h) { f.y = -f.r; f.x = rnd(0, w); }
                    if (f.x < -8) { f.x = w + 6; }
                    if (f.x > w + 8) { f.x = -6; }

                    ctx.beginPath();
                    ctx.fillStyle = 'rgba(255, 255, 255, ' + f.alpha.toFixed(2) + ')';
                    ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
                    ctx.fill();
                }
                rafId = window.requestAnimationFrame(draw);
            }

            function start() {
                if (rafId === null && heroVisible) { rafId = window.requestAnimationFrame(draw); }
            }

            function stop() {
                if (rafId !== null) { window.cancelAnimationFrame(rafId); rafId = null; }
            }

            resize();
            start();

            var resizeTimer = null;
            window.addEventListener('resize', function () {
                if (resizeTimer) { window.clearTimeout(resizeTimer); }
                resizeTimer = window.setTimeout(resize, 200);
            });

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) { stop(); } else { start(); }
            });

            if ('IntersectionObserver' in window) {
                new IntersectionObserver(function (entries) {
                    heroVisible = entries[0].isIntersecting;
                    if (heroVisible) { start(); } else { stop(); }
                }, { threshold: 0 }).observe(hero);
            }
        })();
    </script>
    {{-- END: TEMA NATAL 2026 (3/3) --}}

</div>
@endsection
