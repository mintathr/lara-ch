<style>
    /* =====================================================================
       GAYA BERSAMA HALAMAN UNIT (PELKAT) — GPIB SANGKAKALA
       Partial: resources/views/skklweb/partials/unit_style.blade.php
       Dipakai oleh pelkat_gp, pelkat_pkp, pelkat_pkb, pelkat_pklu.
       Semua aturan di-scope dengan prefix .skkl-unit-* agar tidak memengaruhi
       halaman lain (penatua, pelkat, komisi) yang memakai style_ori.css.
       Palet, radius, dan tipografi mengikuti beranda (.skkl-page).
       ===================================================================== */
    .skkl-unit-page {
        --skkl-navy: var(--gpib-blue, #0b2545);
        --skkl-navy-deep: var(--gpib-blue-deep, #1d3557);
        --skkl-gold: var(--gpib-gold, #d4af37);
        --skkl-gold-soft: var(--gpib-gold-soft, #e9c46a);
        --skkl-border: var(--gpib-border, rgba(11, 37, 69, 0.12));
        --skkl-muted: #5b6470;
        background: #ffffff;
    }

    /* ---------- Page header (versi ringkas untuk subpage) ---------- */
    .skkl-unit-hero {
        position: relative;
        overflow: hidden;
        padding: 0.9rem 0 1.9rem;
        background: linear-gradient(135deg, rgba(11, 37, 69, 0.98), rgba(29, 53, 87, 0.92));
        border-bottom: 1px solid rgba(212, 175, 55, 0.18);
    }

    .skkl-unit-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 85% 15%, rgba(212, 175, 55, 0.22), transparent 34%),
            linear-gradient(120deg, rgba(255, 255, 255, 0.04), transparent 35%, rgba(212, 175, 55, 0.05) 100%);
        pointer-events: none;
    }

    .skkl-unit-hero::after {
        content: "";
        position: absolute;
        top: -150px;
        right: -110px;
        width: 460px;
        height: 460px;
        border-radius: 50%;
        background: rgba(212, 175, 55, 0.08);
        filter: blur(14px);
        pointer-events: none;
    }

    .skkl-unit-hero .container { position: relative; z-index: 1; }

    /* Breadcrumb */
    .skkl-unit-crumb { margin-bottom: 0.9rem; }

    .skkl-unit-hero .btn { font-size: 0.9rem; }

    .skkl-unit-crumb .breadcrumb {
        margin: 0;
        padding: 0;
        background: transparent;
        align-items: center;
    }

    .skkl-unit-crumb .breadcrumb-item {
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.03em;
        color: rgba(255, 255, 255, 0.6);
    }

    .skkl-unit-crumb .breadcrumb-item a {
        display: inline-flex;
        align-items: center;
        color: rgba(255, 255, 255, 0.86);
        text-decoration: none;
        transition: color 0.25s ease;
    }

    .skkl-unit-crumb .breadcrumb-item a:hover,
    .skkl-unit-crumb .breadcrumb-item a:focus { color: var(--skkl-gold-soft); }

    .skkl-unit-crumb .breadcrumb-item + .breadcrumb-item::before {
        content: "\203A";
        padding-right: 0.5rem;
        padding-left: 0.5rem;
        color: rgba(255, 255, 255, 0.35);
        font-size: 0.9rem;
    }

    .skkl-unit-crumb .breadcrumb-item.active { color: var(--skkl-gold-soft); }
    /* Eyebrow, judul, dan teks pengantar */
    .skkl-unit-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.6rem;
        padding: 0.28rem 0.8rem;
        border-radius: 999px;
        background: rgba(233, 196, 106, 0.12);
        border: 1px solid rgba(233, 196, 106, 0.35);
        color: var(--skkl-gold-soft);
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .skkl-unit-title {
        margin: 0 0 0.55rem;
        color: #ffffff;
        font-family: 'Nunito', sans-serif;
        font-size: clamp(1.45rem, 2.6vw, 2.1rem);
        font-weight: 800;
        line-height: 1.16;
        letter-spacing: -0.02em;
    }

    .skkl-unit-rule {
        display: block;
        width: 52px;
        height: 3px;
        margin-bottom: 0.75rem;
        border-radius: 999px;
        background: linear-gradient(90deg, #f3dc9a 0%, var(--skkl-gold) 100%);
    }

    .skkl-unit-lead {
        max-width: 540px;
        margin: 0 0 1.05rem;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        line-height: 1.65;
    }

    /* Tombol di atas latar navy (senada dengan hero beranda) */
    .skkl-unit-page .skkl-unit-hero .btn-primary,
    .skkl-unit-page .skkl-unit-cta .btn-primary {
        color: var(--skkl-navy);
        background: linear-gradient(135deg, #f3dc9a 0%, var(--skkl-gold) 100%);
        border-color: transparent;
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.22);
    }

    .skkl-unit-page .skkl-unit-hero .btn-primary:hover,
    .skkl-unit-page .skkl-unit-hero .btn-primary:focus,
    .skkl-unit-page .skkl-unit-cta .btn-primary:hover,
    .skkl-unit-page .skkl-unit-cta .btn-primary:focus {
        color: var(--skkl-navy-deep);
        background: #ffffff;
        border-color: #ffffff;
    }

    .skkl-unit-page .skkl-unit-hero .btn-outline-primary {
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.06) !important;
        border-color: rgba(255, 255, 255, 0.38) !important;
        box-shadow: none !important;
    }

    .skkl-unit-page .skkl-unit-hero .btn-outline-primary:hover,
    .skkl-unit-page .skkl-unit-hero .btn-outline-primary:focus {
        color: var(--skkl-navy) !important;
        background: var(--skkl-gold-soft) !important;
        border-color: var(--skkl-gold-soft) !important;
    }

    /* Panel kaca ringkas di sisi kanan hero (subpage: tanpa foto besar) */
    .skkl-unit-panel {
        padding: 0.7rem 0.75rem 0.75rem;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(4px);
    }

    .skkl-unit-panel-label {
        display: block;
        margin-bottom: 0.5rem;
        color: rgba(255, 255, 255, 0.55);
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .skkl-unit-facts {
        display: grid;
        gap: 0.4rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .skkl-unit-facts li {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.4rem 0.6rem;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.06);
        border-left: 3px solid var(--skkl-gold);
        color: rgba(255, 255, 255, 0.88);
        font-size: 0.77rem;
        font-weight: 600;
        line-height: 1.35;
    }

    .skkl-unit-facts strong {
        color: var(--skkl-gold-soft);
        font-weight: 800;
    }

    .skkl-unit-facts i {
        width: 14px;
        color: var(--skkl-gold-soft);
        text-align: center;
    }
    /* ---------- Direktori ---------- */
    .skkl-unit-directory {
        padding: 2.5rem 0;
        background: #ffffff;
        scroll-margin-top: 84px;
    }

    .skkl-unit-head {
        max-width: 760px;
        margin: 0 auto 1.75rem;
        text-align: center;
    }

    .skkl-unit-kicker {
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

    .skkl-unit-heading {
        margin: 0;
        color: var(--skkl-navy);
        font-size: clamp(1.5rem, 3vw, 2.2rem);
        font-weight: 800;
        line-height: 1.2;
    }

    .skkl-unit-desc {
        margin: 0.7rem 0 0;
        color: var(--skkl-muted);
        font-size: 0.96rem;
        line-height: 1.7;
    }

    /* Bar pencarian + penghitung hasil */
    .skkl-unit-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.85rem;
        margin-bottom: 1.75rem;
        padding: 0.85rem 1rem;
        border: 1px solid var(--skkl-border);
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 10px 26px rgba(11, 37, 69, 0.06);
    }

    .skkl-unit-search {
        position: relative;
        flex: 1 1 240px;
        max-width: 420px;
    }

    .skkl-unit-search > i {
        position: absolute;
        top: 50%;
        left: 0.95rem;
        transform: translateY(-50%);
        color: var(--skkl-muted);
        font-size: 0.85rem;
        pointer-events: none;
    }

    .skkl-unit-search input {
        width: 100%;
        padding: 0.62rem 2.5rem 0.62rem 2.3rem;
        border: 1px solid var(--skkl-border);
        border-radius: 999px;
        background: #f8f9fb;
        color: var(--skkl-navy);
        font-size: 0.9rem;
        transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
    }

    .skkl-unit-search input::placeholder { color: #93a0ae; }

    .skkl-unit-search input:focus {
        outline: none;
        background: #ffffff;
        border-color: rgba(212, 175, 55, 0.65);
        box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.15);
    }

    .skkl-unit-clear {
        position: absolute;
        top: 50%;
        right: 0.55rem;
        transform: translateY(-50%);
        width: 28px;
        height: 28px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 50%;
        background: rgba(11, 37, 69, 0.08);
        color: var(--skkl-navy);
        font-size: 0.7rem;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .skkl-unit-clear:hover { background: var(--skkl-navy); color: #ffffff; }
    .skkl-unit-clear[hidden] { display: none; }

    .skkl-unit-count {
        margin: 0;
        color: var(--skkl-muted);
        font-size: 0.82rem;
        font-weight: 600;
    }

    .skkl-unit-count strong { color: var(--skkl-navy); }
    /* ---------- Kartu pengurus ---------- */
    .skkl-unit-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        background: #ffffff;
        border: 1px solid rgba(11, 37, 69, 0.08);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 26px rgba(11, 37, 69, 0.06);
        transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
    }

    .skkl-unit-card:hover {
        transform: translateY(-6px);
        border-color: rgba(212, 175, 55, 0.45);
        box-shadow: 0 18px 38px rgba(11, 37, 69, 0.12);
    }

    .skkl-unit-photo {
        position: relative;
        aspect-ratio: 4 / 4.4;
        background: #e8edf2;
        overflow: hidden;
    }

    .skkl-unit-photo::after {
        content: "";
        position: absolute;
        inset: auto 0 0 0;
        height: 45%;
        background: linear-gradient(180deg, rgba(11, 37, 69, 0) 0%, rgba(11, 37, 69, 0.32) 100%);
        pointer-events: none;
    }

    .skkl-unit-photo-img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        transition: transform 0.65s ease;
    }

    .skkl-unit-card:hover .skkl-unit-photo-img { transform: scale(1.05); }

    .skkl-unit-index {
        position: absolute;
        top: 0.65rem;
        left: 0.65rem;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 30px;
        padding: 0 0.45rem;
        border-radius: 999px;
        background: rgba(11, 37, 69, 0.74);
        color: var(--skkl-gold-soft);
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.06em;
    }

    .skkl-unit-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.85rem;
        padding: 1rem 0.85rem;
        text-align: center;
    }

    .skkl-unit-name {
        margin: 0;
        color: var(--skkl-navy);
        font-size: clamp(0.86rem, 1.5vw, 1rem);
        font-weight: 800;
        line-height: 1.35;
    }

    .skkl-unit-role {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        max-width: 100%;
        margin-top: -0.35rem;
        padding: 0.24rem 0.7rem;
        border: 1px solid rgba(212, 175, 55, 0.4);
        border-radius: 999px;
        background: rgba(212, 175, 55, 0.14);
        color: #8a6d1f;
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        line-height: 1.45;
        text-transform: uppercase;
    }

    .skkl-unit-role i { font-size: 0.62rem; }

    .skkl-unit-social {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        margin-top: auto;
    }

    .skkl-unit-sbtn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 12px;
        background: rgba(11, 37, 69, 0.06);
        color: var(--skkl-navy);
        font-size: 0.88rem;
        text-decoration: none;
        transition: background 0.25s ease, color 0.25s ease, transform 0.25s ease;
    }

    .skkl-unit-sbtn:hover,
    .skkl-unit-sbtn:focus {
        background: var(--skkl-navy);
        color: #ffffff;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .skkl-unit-sbtn.is-wa {
        background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(18, 140, 126, 0.28);
    }

    .skkl-unit-sbtn.is-wa:hover,
    .skkl-unit-sbtn.is-wa:focus {
        background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
        color: #ffffff;
        filter: brightness(1.06);
    }

    /* Kondisi nama tidak ditemukan */
    .skkl-unit-empty {
        padding: 2.5rem 1rem;
        border: 1px dashed rgba(11, 37, 69, 0.18);
        border-radius: 20px;
        background: #ffffff;
        color: var(--skkl-muted);
        text-align: center;
    }

    .skkl-unit-empty i {
        display: block;
        margin-bottom: 0.75rem;
        color: var(--skkl-gold);
        font-size: 1.7rem;
    }

    .skkl-unit-empty p { margin: 0; font-size: 0.92rem; }
    /* ---------- CTA ---------- */
    .skkl-unit-cta-wrap {
        padding: 0 0 3rem;
        background: #ffffff;
    }

    .skkl-unit-cta {
        position: relative;
        overflow: hidden;
        padding: 2rem 1.5rem;
        border-radius: 24px;
        background: linear-gradient(135deg, rgba(11, 37, 69, 0.98), rgba(29, 53, 87, 0.94));
        box-shadow: 0 20px 46px rgba(11, 37, 69, 0.18);
    }

    .skkl-unit-cta::after {
        content: "";
        position: absolute;
        right: -90px;
        bottom: -120px;
        width: 320px;
        height: 320px;
        border-radius: 50%;
        background: rgba(212, 175, 55, 0.12);
        filter: blur(10px);
        pointer-events: none;
    }

    .skkl-unit-cta .row {
        position: relative;
        z-index: 1;
    }

    .skkl-unit-cta h2 {
        margin: 0 0 0.6rem;
        color: #ffffff;
        font-size: clamp(1.3rem, 2.4vw, 1.85rem);
        font-weight: 800;
        line-height: 1.25;
    }

    .skkl-unit-cta p {
        margin: 0;
        color: rgba(255, 255, 255, 0.78);
        font-size: 0.93rem;
        line-height: 1.7;
    }

    .skkl-unit-cta-links {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: 0.9rem;
    }

    .skkl-unit-cta-links a {
        display: inline-flex;
        align-items: center;
        color: rgba(255, 255, 255, 0.85);
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: color 0.25s ease;
    }

    .skkl-unit-cta-links a:hover,
    .skkl-unit-cta-links a:focus { color: var(--skkl-gold-soft); }

    /* ---------- Responsif ---------- */
    @media (min-width: 992px) {
        .skkl-unit-hero { padding: 1.15rem 0 2.25rem; }
        .skkl-unit-directory { padding: 3.75rem 0; }
        .skkl-unit-cta { padding: 2.5rem 2.25rem; }
        .skkl-unit-cta-wrap { padding-bottom: 4rem; }
    }

    @media (max-width: 767.98px) {
        .skkl-unit-panel { padding: 0.6rem 0.65rem; }
        .skkl-unit-facts { display: flex; flex-wrap: wrap; gap: 0.4rem; }
        .skkl-unit-facts li {
            padding: 0.32rem 0.6rem;
            border-left: 0;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            font-size: 0.72rem;
        }
        .skkl-unit-toolbar { justify-content: center; text-align: center; }
        .skkl-unit-count { width: 100%; text-align: center; }
    }

    @media (max-width: 575.98px) {
        .skkl-unit-hero { padding: 0.7rem 0 1.6rem; }
        .skkl-unit-crumb { margin-bottom: 0.7rem; }
        .skkl-unit-crumb .breadcrumb-item { font-size: 0.72rem; }
        .skkl-unit-title { font-size: 1.32rem; line-height: 1.2; }
        .skkl-unit-lead { font-size: 0.84rem; margin-bottom: 0.9rem; }
        .skkl-unit-directory { padding: 1.75rem 0; }
        .skkl-unit-head { margin-bottom: 1.35rem; }
        .skkl-unit-heading { font-size: 1.32rem; }
        .skkl-unit-desc { font-size: 0.88rem; }
        .skkl-unit-toolbar { padding: 0.7rem 0.75rem; margin-bottom: 1.25rem; }
        .skkl-unit-search input { font-size: 0.85rem; }
        .skkl-unit-body { padding: 0.8rem 0.55rem; gap: 0.6rem; }
        .skkl-unit-name { font-size: 0.8rem; }
        .skkl-unit-role { margin-top: -0.25rem; padding: 0.2rem 0.55rem; font-size: 0.6rem; letter-spacing: 0.03em; gap: 0.28rem; }
        .skkl-unit-role i { font-size: 0.56rem; }
        .skkl-unit-social { gap: 0.28rem; }
        .skkl-unit-sbtn { width: 31px; height: 31px; border-radius: 10px; font-size: 0.78rem; }
        .skkl-unit-index { top: 0.45rem; left: 0.45rem; height: 25px; min-width: 25px; font-size: 0.6rem; }
        .skkl-unit-cta { padding: 1.6rem 1.15rem; border-radius: 20px; }
    }
</style>
