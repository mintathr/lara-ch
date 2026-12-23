@extends('skklweb-layout.main')
@section('title', 'Pelkat PA')

@section('content')

@php
    // Bagian 1: Pengurus (tampil dengan badge jabatan)
    $pengurus = [
        [
            'name'    => 'Kak Anggy',
            'jabatan' => 'Ketua',
            'image'   => 'assets_skklweb/img/avatar.jpg',
            'wa'      => '6281932822530',
            'delay'   => '0.1s',
        ],
        [
            'name'    => 'Kak Andrew',
            'jabatan' => 'Sekretaris',
            'image'   => 'assets_skklweb/img/avatar_girl.jpg',
            'wa'      => '628161944066',
            'delay'   => '0.2s',
        ],
        [
            'name'    => 'Kak Cellia',
            'jabatan' => 'Bendahara',
            'image'   => 'assets_skklweb/img/avatar.jpg',
            'wa'      => '628551001010',
            'delay'   => '0.3s',
        ],
    ];

    // Bagian 2: Pelayan / kakak layan (tanpa badge jabatan). Biarkan [] bila belum ada.
    $pelayan = [
        [
            'name'  => 'Kak Debby',
            'image' => 'assets_skklweb/img/avatar_girl.jpg',
            'wa'    => '6282147294829',
            'delay' => '0.4s',
        ],
        [
            'name'  => 'Kak Berna',
            'image' => 'assets_skklweb/img/avatar_girl.jpg',
            'wa'    => '6285779108467',
            'delay' => '0.5s',
        ],
        [
            'name'    => 'Kak Flo',
            'image'   => 'assets_skklweb/img/avatar_girl.jpg',
            'wa'      => '6281280222093',
            'delay'   => '0.6s',
        ],
        [
            'name'  => 'Kak Kert',
            'image' => 'assets_skklweb/img/avatar.jpg',
            'wa'    => '6285892542608',
            'delay' => '0.7s',
        ],
        [
            'name'  => 'Kak Lila',
            'image' => 'assets_skklweb/img/avatar_girl.jpg',
            'wa'    => '6285718188541',
            'delay' => '0.8s',
        ],
        [
            'name'  => 'Kak Lisa',
            'image' => 'assets_skklweb/img/avatar_girl.jpg',
            'wa'    => '6289609499961',
            'delay' => '0.9s',
        ],
        [
            'name'  => 'Kak Novi',
            'image' => 'assets_skklweb/img/avatar.jpg',
            'wa'    => '6285777733221',
            'delay' => '0.10s',
        ],
        [
            'name'  => 'Kak Willy',
            'image' => 'assets_skklweb/img/avatar.jpg',
            'wa'    => '6285864225012',
            'delay' => '0.11s',
        ],
    ];
@endphp

<style>
    /* =====================================================================
       HALAMAN PELKAT PA — GPIB SANGKAKALA
       Semua aturan di-scope dengan prefix .skkl-pa-* agar tidak memengaruhi
       halaman lain (penatua, pelkat, komisi) yang memakai style_ori.css.
       Palet, radius, dan tipografi mengikuti beranda (.skkl-page).
       ===================================================================== */
    .skkl-pa-page {
        --skkl-navy: var(--gpib-blue, #0b2545);
        --skkl-navy-deep: var(--gpib-blue-deep, #1d3557);
        --skkl-gold: var(--gpib-gold, #d4af37);
        --skkl-gold-soft: var(--gpib-gold-soft, #e9c46a);
        --skkl-border: var(--gpib-border, rgba(11, 37, 69, 0.12));
        --skkl-muted: #5b6470;
        background: #ffffff;
    }

    /* ---------- Page header (versi ringkas untuk subpage) ---------- */
    .skkl-pa-hero {
        position: relative;
        overflow: hidden;
        padding: 0.9rem 0 1.9rem;
        background: linear-gradient(135deg, rgba(11, 37, 69, 0.98), rgba(29, 53, 87, 0.92));
        border-bottom: 1px solid rgba(212, 175, 55, 0.18);
    }

    .skkl-pa-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 85% 15%, rgba(212, 175, 55, 0.22), transparent 34%),
            linear-gradient(120deg, rgba(255, 255, 255, 0.04), transparent 35%, rgba(212, 175, 55, 0.05) 100%);
        pointer-events: none;
    }

    .skkl-pa-hero::after {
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

    .skkl-pa-hero .container { position: relative; z-index: 1; }

    /* Breadcrumb */
    .skkl-pa-crumb { margin-bottom: 0.9rem; }

    .skkl-pa-hero .btn { font-size: 0.9rem; }

    .skkl-pa-crumb .breadcrumb {
        margin: 0;
        padding: 0;
        background: transparent;
        align-items: center;
    }

    .skkl-pa-crumb .breadcrumb-item {
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.03em;
        color: rgba(255, 255, 255, 0.6);
    }

    .skkl-pa-crumb .breadcrumb-item a {
        display: inline-flex;
        align-items: center;
        color: rgba(255, 255, 255, 0.86);
        text-decoration: none;
        transition: color 0.25s ease;
    }

    .skkl-pa-crumb .breadcrumb-item a:hover,
    .skkl-pa-crumb .breadcrumb-item a:focus { color: var(--skkl-gold-soft); }

    .skkl-pa-crumb .breadcrumb-item + .breadcrumb-item::before {
        content: "\203A";
        padding-right: 0.5rem;
        padding-left: 0.5rem;
        color: rgba(255, 255, 255, 0.35);
        font-size: 0.9rem;
    }

    .skkl-pa-crumb .breadcrumb-item.active { color: var(--skkl-gold-soft); }
    /* Eyebrow, judul, dan teks pengantar */
    .skkl-pa-eyebrow {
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

    .skkl-pa-title {
        margin: 0 0 0.55rem;
        color: #ffffff;
        font-family: 'Nunito', sans-serif;
        font-size: clamp(1.45rem, 2.6vw, 2.1rem);
        font-weight: 800;
        line-height: 1.16;
        letter-spacing: -0.02em;
    }

    .skkl-pa-rule {
        display: block;
        width: 52px;
        height: 3px;
        margin-bottom: 0.75rem;
        border-radius: 999px;
        background: linear-gradient(90deg, #f3dc9a 0%, var(--skkl-gold) 100%);
    }

    .skkl-pa-lead {
        max-width: 540px;
        margin: 0 0 1.05rem;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        line-height: 1.65;
    }

    /* Tombol di atas latar navy (senada dengan hero beranda) */
    .skkl-pa-page .skkl-pa-hero .btn-primary,
    .skkl-pa-page .skkl-pa-cta .btn-primary {
        color: var(--skkl-navy);
        background: linear-gradient(135deg, #f3dc9a 0%, var(--skkl-gold) 100%);
        border-color: transparent;
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.22);
    }

    .skkl-pa-page .skkl-pa-hero .btn-primary:hover,
    .skkl-pa-page .skkl-pa-hero .btn-primary:focus,
    .skkl-pa-page .skkl-pa-cta .btn-primary:hover,
    .skkl-pa-page .skkl-pa-cta .btn-primary:focus {
        color: var(--skkl-navy-deep);
        background: #ffffff;
        border-color: #ffffff;
    }

    .skkl-pa-page .skkl-pa-hero .btn-outline-primary {
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.06) !important;
        border-color: rgba(255, 255, 255, 0.38) !important;
        box-shadow: none !important;
    }

    .skkl-pa-page .skkl-pa-hero .btn-outline-primary:hover,
    .skkl-pa-page .skkl-pa-hero .btn-outline-primary:focus {
        color: var(--skkl-navy) !important;
        background: var(--skkl-gold-soft) !important;
        border-color: var(--skkl-gold-soft) !important;
    }

    /* Panel kaca ringkas di sisi kanan hero (subpage: tanpa foto besar) */
    .skkl-pa-panel {
        padding: 0.7rem 0.75rem 0.75rem;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(4px);
    }

    .skkl-pa-panel-label {
        display: block;
        margin-bottom: 0.5rem;
        color: rgba(255, 255, 255, 0.55);
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .skkl-pa-facts {
        display: grid;
        gap: 0.4rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .skkl-pa-facts li {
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

    .skkl-pa-facts strong {
        color: var(--skkl-gold-soft);
        font-weight: 800;
    }

    .skkl-pa-facts i {
        width: 14px;
        color: var(--skkl-gold-soft);
        text-align: center;
    }
    /* ---------- Direktori ---------- */
    .skkl-pa-directory {
        padding: 2.5rem 0;
        background: #ffffff;
        scroll-margin-top: 84px;
    }

    .skkl-pa-head {
        max-width: 760px;
        margin: 0 auto 1.75rem;
        text-align: center;
    }

    .skkl-pa-kicker {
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

    .skkl-pa-heading {
        margin: 0;
        color: var(--skkl-navy);
        font-size: clamp(1.5rem, 3vw, 2.2rem);
        font-weight: 800;
        line-height: 1.2;
    }

    .skkl-pa-desc {
        margin: 0.7rem 0 0;
        color: var(--skkl-muted);
        font-size: 0.96rem;
        line-height: 1.7;
    }

    /* Bar pencarian + penghitung hasil */
    .skkl-pa-toolbar {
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

    .skkl-pa-search {
        position: relative;
        flex: 1 1 240px;
        max-width: 420px;
    }

    .skkl-pa-search > i {
        position: absolute;
        top: 50%;
        left: 0.95rem;
        transform: translateY(-50%);
        color: var(--skkl-muted);
        font-size: 0.85rem;
        pointer-events: none;
    }

    .skkl-pa-search input {
        width: 100%;
        padding: 0.62rem 2.5rem 0.62rem 2.3rem;
        border: 1px solid var(--skkl-border);
        border-radius: 999px;
        background: #f8f9fb;
        color: var(--skkl-navy);
        font-size: 0.9rem;
        transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
    }

    .skkl-pa-search input::placeholder { color: #93a0ae; }

    .skkl-pa-search input:focus {
        outline: none;
        background: #ffffff;
        border-color: rgba(212, 175, 55, 0.65);
        box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.15);
    }

    .skkl-pa-clear {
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

    .skkl-pa-clear:hover { background: var(--skkl-navy); color: #ffffff; }
    .skkl-pa-clear[hidden] { display: none; }

    .skkl-pa-count {
        margin: 0;
        color: var(--skkl-muted);
        font-size: 0.82rem;
        font-weight: 600;
    }

    .skkl-pa-count strong { color: var(--skkl-navy); }

    /* ---------- Sub-section Pengurus & Pelayan ---------- */
    .skkl-pa-group + .skkl-pa-group {
        margin-top: 2.75rem;
        padding-top: 2.25rem;
        border-top: 1px dashed rgba(11, 37, 69, 0.16);
    }

    .skkl-pa-group-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }

    .skkl-pa-group-title {
        display: flex;
        align-items: center;
        margin: 0;
        color: var(--skkl-navy);
        font-size: clamp(1.1rem, 2.2vw, 1.45rem);
        font-weight: 800;
        line-height: 1.3;
    }

    .skkl-pa-group-title::before {
        content: "";
        width: 4px;
        height: 1.15em;
        margin-right: 0.6rem;
        border-radius: 999px;
        background: linear-gradient(180deg, var(--skkl-gold-soft), var(--skkl-gold));
    }

    .skkl-pa-group-meta {
        display: inline-flex;
        align-items: center;
        padding: 0.3rem 0.8rem;
        border: 1px solid rgba(11, 37, 69, 0.1);
        border-radius: 999px;
        background: #f8f9fb;
        color: var(--skkl-muted);
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.04em;
    }

    /* ---------- Kartu Pelkat PA ---------- */
    .skkl-pa-card {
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

    .skkl-pa-card:hover {
        transform: translateY(-6px);
        border-color: rgba(212, 175, 55, 0.45);
        box-shadow: 0 18px 38px rgba(11, 37, 69, 0.12);
    }

    .skkl-pa-photo {
        position: relative;
        aspect-ratio: 4 / 4.4;
        background: #e8edf2;
        overflow: hidden;
    }

    .skkl-pa-photo::after {
        content: "";
        position: absolute;
        inset: auto 0 0 0;
        height: 45%;
        background: linear-gradient(180deg, rgba(11, 37, 69, 0) 0%, rgba(11, 37, 69, 0.32) 100%);
        pointer-events: none;
    }

    .skkl-pa-photo-img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        transition: transform 0.65s ease;
    }

    .skkl-pa-card:hover .skkl-pa-photo-img { transform: scale(1.05); }

    .skkl-pa-index {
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

    .skkl-pa-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.85rem;
        padding: 1rem 0.85rem;
        text-align: center;
    }

    .skkl-pa-name {
        margin: 0;
        color: var(--skkl-navy);
        font-size: clamp(0.86rem, 1.5vw, 1rem);
        font-weight: 800;
        line-height: 1.35;
    }

    /* Badge jabatan (hanya untuk kartu Pengurus) */
    .skkl-pa-role {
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

    .skkl-pa-role i { font-size: 0.62rem; }

    .skkl-pa-social {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        margin-top: auto;
    }

    .skkl-pa-sbtn {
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

    .skkl-pa-sbtn:hover,
    .skkl-pa-sbtn:focus {
        background: var(--skkl-navy);
        color: #ffffff;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .skkl-pa-sbtn.is-wa {
        background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(18, 140, 126, 0.28);
    }

    .skkl-pa-sbtn.is-wa:hover,
    .skkl-pa-sbtn.is-wa:focus {
        background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
        color: #ffffff;
        filter: brightness(1.06);
    }

    /* Kondisi nama tidak ditemukan */
    .skkl-pa-empty {
        padding: 2.5rem 1rem;
        border: 1px dashed rgba(11, 37, 69, 0.18);
        border-radius: 20px;
        background: #ffffff;
        color: var(--skkl-muted);
        text-align: center;
    }

    .skkl-pa-empty i {
        display: block;
        margin-bottom: 0.75rem;
        color: var(--skkl-gold);
        font-size: 1.7rem;
    }

    .skkl-pa-empty p { margin: 0; font-size: 0.92rem; }
    /* ---------- CTA ---------- */
    .skkl-pa-cta-wrap {
        padding: 0 0 3rem;
        background: #ffffff;
    }

    .skkl-pa-cta {
        position: relative;
        overflow: hidden;
        padding: 2rem 1.5rem;
        border-radius: 24px;
        background: linear-gradient(135deg, rgba(11, 37, 69, 0.98), rgba(29, 53, 87, 0.94));
        box-shadow: 0 20px 46px rgba(11, 37, 69, 0.18);
    }

    .skkl-pa-cta::after {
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

    .skkl-pa-cta .row {
        position: relative;
        z-index: 1;
    }

    .skkl-pa-cta h2 {
        margin: 0 0 0.6rem;
        color: #ffffff;
        font-size: clamp(1.3rem, 2.4vw, 1.85rem);
        font-weight: 800;
        line-height: 1.25;
    }

    .skkl-pa-cta p {
        margin: 0;
        color: rgba(255, 255, 255, 0.78);
        font-size: 0.93rem;
        line-height: 1.7;
    }

    .skkl-pa-cta-links {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: 0.9rem;
    }

    .skkl-pa-cta-links a {
        display: inline-flex;
        align-items: center;
        color: rgba(255, 255, 255, 0.85);
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: color 0.25s ease;
    }

    .skkl-pa-cta-links a:hover,
    .skkl-pa-cta-links a:focus { color: var(--skkl-gold-soft); }

    /* ---------- Responsif ---------- */
    @media (min-width: 992px) {
        .skkl-pa-hero { padding: 1.15rem 0 2.25rem; }
        .skkl-pa-directory { padding: 3.75rem 0; }
        .skkl-pa-cta { padding: 2.5rem 2.25rem; }
        .skkl-pa-cta-wrap { padding-bottom: 4rem; }
    }

    @media (max-width: 767.98px) {
        .skkl-pa-panel { padding: 0.6rem 0.65rem; }
        .skkl-pa-facts { display: flex; flex-wrap: wrap; gap: 0.4rem; }
        .skkl-pa-facts li {
            padding: 0.32rem 0.6rem;
            border-left: 0;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            font-size: 0.72rem;
        }
        .skkl-pa-toolbar { justify-content: center; text-align: center; }
        .skkl-pa-count { width: 100%; text-align: center; }
    }

    @media (max-width: 575.98px) {
        .skkl-pa-hero { padding: 0.7rem 0 1.6rem; }
        .skkl-pa-crumb { margin-bottom: 0.7rem; }
        .skkl-pa-crumb .breadcrumb-item { font-size: 0.72rem; }
        .skkl-pa-title { font-size: 1.32rem; line-height: 1.2; }
        .skkl-pa-lead { font-size: 0.84rem; margin-bottom: 0.9rem; }
        .skkl-pa-directory { padding: 1.75rem 0; }
        .skkl-pa-head { margin-bottom: 1.35rem; }
        .skkl-pa-heading { font-size: 1.32rem; }
        .skkl-pa-desc { font-size: 0.88rem; }
        .skkl-pa-toolbar { padding: 0.7rem 0.75rem; margin-bottom: 1.25rem; }
        .skkl-pa-search input { font-size: 0.85rem; }
        .skkl-pa-body { padding: 0.8rem 0.55rem; gap: 0.6rem; }
        .skkl-pa-name { font-size: 0.8rem; }
        .skkl-pa-role { margin-top: -0.25rem; padding: 0.2rem 0.55rem; font-size: 0.6rem; letter-spacing: 0.03em; gap: 0.28rem; }
        .skkl-pa-role i { font-size: 0.56rem; }
        .skkl-pa-group + .skkl-pa-group { margin-top: 2rem; padding-top: 1.75rem; }
        .skkl-pa-group-head { margin-bottom: 1rem; }
        .skkl-pa-group-title { font-size: 1.05rem; }
        .skkl-pa-group-meta { padding: 0.24rem 0.65rem; font-size: 0.68rem; }
        .skkl-pa-social { gap: 0.28rem; }
        .skkl-pa-sbtn { width: 31px; height: 31px; border-radius: 10px; font-size: 0.78rem; }
        .skkl-pa-index { top: 0.45rem; left: 0.45rem; height: 25px; min-width: 25px; font-size: 0.6rem; }
        .skkl-pa-cta { padding: 1.6rem 1.15rem; border-radius: 20px; }
    }
</style>

<div class="skkl-pa-page">

    <!-- Page Header Start -->
    <header class="skkl-pa-hero">
        <div class="container">
            <nav class="skkl-pa-crumb" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('webskkl') }}"><i class="fa fa-home me-2"></i>Home</a>
                    </li>
                    <li class="breadcrumb-item">Pelkat</li>
                    <li class="breadcrumb-item active" aria-current="page">Pelkat PA</li>
                </ol>
            </nav>

            <div class="row align-items-center g-3 g-lg-4">
                <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.1s">
                    <span class="skkl-pa-eyebrow"><i class="fa fa-child"></i>Pelkat</span>
                    <h1 class="skkl-pa-title">Pelkat PA - Pelayanan Anak</h1>
                    <span class="skkl-pa-rule"></span>
                    <p class="skkl-pa-lead">
                        Pelkat PA (Pelayanan Anak) mendampingi pertumbuhan iman anak-anak melalui sekolah minggu,
                        ibadah anak, dan kegiatan kreatif di GPIB Sangkakala.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#direktori-pelkat-pa" class="btn btn-primary px-4 py-2">
                            <i class="fa fa-users me-2"></i>Lihat Pengurus &amp; Pelayan
                        </a>
                        <a href="{{ route('webskkl.penatua') }}" class="btn btn-outline-primary px-4 py-2">
                            <i class="fa fa-arrow-right me-2"></i>Halaman Penatua
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 offset-lg-1 wow fadeInUp" data-wow-delay="0.25s">
                    <div class="skkl-pa-panel">
                        <span class="skkl-pa-panel-label">Pelkat GPIB Sangkakala</span>
                        <ul class="skkl-pa-facts">
                            <li>
                                <i class="fa fa-users"></i>
                                <span><strong>{{ count($pengurus ?? []) + count($pelayan ?? []) }}</strong> Pengurus &amp; pelayan</span>
                            </li>
                            <li>
                                <i class="fa fa-id-badge"></i>
                                <span>Periode <strong>2025 - 2028</strong></span>
                            </li>
                            <li>
                                <i class="fab fa-whatsapp"></i>
                                <span>Terhubung langsung via WhatsApp</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Page Header End -->

    <!-- Direktori Pelkat PA Start -->
    <section class="skkl-pa-directory" id="direktori-pelkat-pa">
        <div class="container">
            <div class="skkl-pa-head wow fadeInUp" data-wow-delay="0.1s">
                <span class="skkl-pa-kicker">Pelkat PA</span>
                <h2 class="skkl-pa-heading">Pengurus &amp; Pelayan Pelkat PA</h2>
                <p class="skkl-pa-desc">
                    Kenali para pengurus dan pelayan Pelkat PA GPIB Sangkakala. Gunakan pencarian untuk
                    menemukan nama dengan cepat, lalu hubungi melalui WhatsApp.
                </p>
            </div>

            <div class="skkl-pa-toolbar">
                <div class="skkl-pa-search">
                    <i class="fa fa-search"></i>
                    <input type="search" id="pelkatPaSearch" placeholder="Cari nama pengurus atau pelayan Pelkat PA..."
                        autocomplete="off" aria-label="Cari nama pengurus atau pelayan Pelkat PA">
                    <button type="button" class="skkl-pa-clear" id="pelkatPaSearchReset"
                        aria-label="Hapus pencarian" hidden>
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <p class="skkl-pa-count" id="pelkatPaCount" aria-live="polite">
                    Menampilkan <strong>{{ count($pengurus ?? []) + count($pelayan ?? []) }}</strong> dari
                    <strong>{{ count($pengurus ?? []) + count($pelayan ?? []) }}</strong> pengurus &amp; pelayan
                </p>
            </div>

            @if (!empty($pengurus))
                <div class="skkl-pa-group" id="pelkatPaPengurusGroup">
                    <div class="skkl-pa-group-head wow fadeInUp" data-wow-delay="0.1s">
                        <h3 class="skkl-pa-group-title">Pengurus</h3>
                        <span class="skkl-pa-group-meta">{{ count($pengurus) }} orang</span>
                    </div>
                    <div class="row g-3 g-md-4" id="pelkatPaPengurusGrid">
                        @foreach ($pengurus as $item)
                            <div class="col-6 col-md-4 col-lg-3 skkl-pa-col wow fadeInUp"
                                data-wow-delay="{{ $item['delay'] }}" data-name="{{ $item['name'] }}">
                                <article class="skkl-pa-card">
                                    <div class="skkl-pa-photo">
                                        <span class="skkl-pa-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <img class="skkl-pa-photo-img" src="{{ url($item['image']) }}"
                                            alt="{{ $item['name'] }}" loading="lazy" decoding="async">
                                    </div>
                                    <div class="skkl-pa-body">
                                        <h3 class="skkl-pa-name">{{ $item['name'] }}</h3>
                                        @if (!empty($item['jabatan']))
                                            <span class="skkl-pa-role"><i class="fa fa-id-badge"></i>{{ $item['jabatan'] }}</span>
                                        @endif
                                        <div class="skkl-pa-social">
                                            <a class="skkl-pa-sbtn" href="" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                            <a class="skkl-pa-sbtn" href="" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                            @if (!empty($item['wa']))
                                                <a class="skkl-pa-sbtn is-wa" href="https://wa.me/{{ $item['wa'] }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                            @else
                                                <a class="skkl-pa-sbtn is-wa" href="https://wa.me/" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (!empty($pelayan))
                <div class="skkl-pa-group" id="pelkatPaPelayanGroup">
                    <div class="skkl-pa-group-head wow fadeInUp" data-wow-delay="0.1s">
                        <h3 class="skkl-pa-group-title">Pelayan</h3>
                        <span class="skkl-pa-group-meta">{{ count($pelayan) }} orang</span>
                    </div>
                    <div class="row g-3 g-md-4" id="pelkatPaPelayanGrid">
                        @foreach ($pelayan as $item)
                            <div class="col-6 col-md-4 col-lg-3 skkl-pa-col wow fadeInUp"
                                data-wow-delay="{{ $item['delay'] }}" data-name="{{ $item['name'] }}">
                                <article class="skkl-pa-card">
                                    <div class="skkl-pa-photo">
                                        <span class="skkl-pa-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <img class="skkl-pa-photo-img" src="{{ url($item['image']) }}"
                                            alt="{{ $item['name'] }}" loading="lazy" decoding="async">
                                    </div>
                                    <div class="skkl-pa-body">
                                        <h3 class="skkl-pa-name">{{ $item['name'] }}</h3>
                                        <div class="skkl-pa-social">
                                            <a class="skkl-pa-sbtn" href="" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                            <a class="skkl-pa-sbtn" href="" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                            @if (!empty($item['wa']))
                                                <a class="skkl-pa-sbtn is-wa" href="https://wa.me/{{ $item['wa'] }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                            @else
                                                <a class="skkl-pa-sbtn is-wa" href="https://wa.me/" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="skkl-pa-empty d-none" id="pelkatPaEmpty">
                <i class="fa fa-user-slash"></i>
                <p>Nama pengurus atau pelayan Pelkat PA yang Anda cari belum ditemukan. Coba gunakan kata kunci lain.</p>
            </div>
        </div>
    </section>
    <!-- Direktori Pelkat PA End -->

    <!-- CTA Start -->
    <section class="skkl-pa-cta-wrap">
        <div class="container">
            <div class="skkl-pa-cta wow fadeInUp" data-wow-delay="0.1s">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <h2>Ingin menghubungi pelayanan Pelkat PA?</h2>
                        <p>
                            Sampaikan kebutuhan pelayanan, permohonan doa, atau kunjungan jemaat melalui
                            sekretariat GPIB Sangkakala.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                            <a class="btn btn-primary px-4 py-3" href="tel:0215491545">
                                <i class="fa fa-phone-alt me-2"></i>021 5491545
                            </a>
                            <a class="btn btn-outline-light px-4 py-3" href="mailto:sekretariat@gpibskkl.com">
                                <i class="fa fa-envelope me-2"></i>Email Sekretariat
                            </a>
                        </div>
                        <div class="skkl-pa-cta-links">
                            <a href="{{ route('webskkl') }}"><i class="fa fa-arrow-left me-2"></i>Beranda</a>
                            <a href="{{ route('webskkl.pelkat.pt') }}">Pelkat PT<i class="fa fa-chevron-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CTA End -->

</div>

<script>
    (function () {
        var input = document.getElementById('pelkatPaSearch');
        if (!input) {
            return;
        }

        var cols = document.querySelectorAll('#pelkatPaPengurusGrid .skkl-pa-col, #pelkatPaPelayanGrid .skkl-pa-col');
        var groups = document.querySelectorAll('.skkl-pa-group');
        var count = document.getElementById('pelkatPaCount');
        var empty = document.getElementById('pelkatPaEmpty');
        var reset = document.getElementById('pelkatPaSearchReset');
        var total = cols.length;

        function applyFilter() {
            var query = input.value.trim().toLowerCase();
            var shown = 0;

            // Filter tiap section secara terpisah, lalu sembunyikan section yang kosong
            Array.prototype.forEach.call(groups, function (group) {
                var groupCols = group.querySelectorAll('.skkl-pa-col');
                var groupShown = 0;

                Array.prototype.forEach.call(groupCols, function (col) {
                    var name = (col.getAttribute('data-name') || '').toLowerCase();
                    var match = query === '' || name.indexOf(query) !== -1;
                    col.classList.toggle('d-none', !match);
                    if (match) {
                        groupShown++;
                    }
                });

                group.classList.toggle('d-none', groupShown === 0);
                shown += groupShown;
            });

            if (count) {
                count.innerHTML = 'Menampilkan <strong>' + shown + '</strong> dari <strong>' + total + '</strong> pengurus &amp; pelayan';
            }
            if (empty) {
                empty.classList.toggle('d-none', shown !== 0);
            }
            if (reset) {
                reset.hidden = query === '';
            }
        }

        input.addEventListener('input', applyFilter);

        if (reset) {
            reset.addEventListener('click', function () {
                input.value = '';
                applyFilter();
                input.focus();
            });
        }
    })();
</script>
@endsection