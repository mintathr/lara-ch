@extends('skklweb-layout.main')
@section('title', 'Diaken')

@section('content')

@php
    $diakens = [
        [
            'name'  => 'Dkn. Anja Sembiring', 
            'image' => 'assets_skklweb/img/presbiter/dkn_anja.jpg', 
            'wa'    => '6281514342393', 
            'delay' => '0.1s'
        ],
        [
            'name' => 'Dkn. Christian Taroreh', 
            'image' => 'assets_skklweb/img/presbiter/dkn_christian.jpg', 
            'wa' => '6281289643716', 
            'delay' => '0.3s'
        ],
        [
            'name' => 'Dkn. Debby Amahorseja', 
            'image' => 'assets_skklweb/img/presbiter/dkn_debby_a.jpg', 
            'wa' => '628147294829', 
            'delay' => '0.5s'
        ],
        [
            'name' => 'Dkn. Debby Fangidae', 
            'image' => 'assets_skklweb/img/presbiter/dkn_debby_f.jpg', 
            'wa' => '6285310799270', 
            'delay' => '0.7s'
        ],
        [
            'name' => 'Dkn. Delima Tengker', 
            'image' => 'assets_skklweb/img/presbiter/dkn_delima.jpg', 
            'wa' => '6285319633307', 
            'delay' => '0.9s'
        ],
        [
            'name' => 'Dkn. Eva Marbun', 
            'image' => 'assets_skklweb/img/presbiter/dkn_eva.jpg', 
            'wa' => '62819426364', 
            'delay' => '0.11s'
        ],
        [
            'name' => 'Dkn. Frans Hutagalung', 
            'image' => 'assets_skklweb/img/presbiter/dkn_frans.jpg', 
            'wa' => '6285212509867', 
            'delay' => '0.13s'
        ],
        [
            'name' => 'Dkn. Gerrard Pakasi', 
            'image' => 'assets_skklweb/img/avatar.jpg', 
            'wa' => '6282122704966', 
            'delay' => '0.15s'
        ],
        [
            'name' => 'Dkn. Irma Situmorang', 
            'image' => 'assets_skklweb/img/avatar_girl.jpg', 
            'wa' => '6281398710717', 
            'delay' => '0.17s'
        ],
        [
            'name' => 'Dkn. Kevin Lepar', 
            'image' => 'assets_skklweb/img/presbiter/dkn_kevin.jpg', 
            'wa' => '6281291463611', 
            'delay' => '0.19s'
        ],
        [
            'name' => 'Dkn. Novny M. Pormes', 
            'image' => 'assets_skklweb/img/presbiter/dkn_novny.jpg', 
            'wa' => '6281398054475', 
            'delay' => '0.21s'
        ],
        [
            'name' => 'Dkn. Ruth E. Dethan', 
            'image' => 'assets_skklweb/img/presbiter/dkn_ruth.jpg', 
            'wa' => '6283899357516', 
            'delay' => '0.23s'
        ],
        [
            'name' => 'Dkn. Sri Ninta D. Sembiring', 
            'image' => 'assets_skklweb/img/presbiter/dkn_cici.jpg', 
            'wa' => '', 
            'delay' => '0.25s'
        ],
        [
            'name' => 'Dkn. Thenisia W. tarigan', 
            'image' => 'assets_skklweb/img/presbiter/dkn_nisya.jpg', 
            'wa' => '6281379049845', 
            'delay' => '0.27s'
        ],
        [
            'name' => 'Dkn. Vega R.J.P. Moto', 
            'image' => 'assets_skklweb/img/presbiter/dkn_vega.jpg', 
            'wa' => '6282231675774', 
            'delay' => '0.29s'
        ]
        
    ];
@endphp

<style>
    /* =====================================================================
       HALAMAN DIAKEN — GPIB SANGKAKALA
       Semua aturan di-scope dengan prefix .skkl-dkn-* agar tidak memengaruhi
       halaman lain (penatua, pelkat, komisi) yang memakai style_ori.css.
       Palet, radius, dan tipografi mengikuti beranda (.skkl-page).
       ===================================================================== */
    .skkl-dkn-page {
        --skkl-navy: var(--gpib-blue, #0b2545);
        --skkl-navy-deep: var(--gpib-blue-deep, #1d3557);
        --skkl-gold: var(--gpib-gold, #d4af37);
        --skkl-gold-soft: var(--gpib-gold-soft, #e9c46a);
        --skkl-border: var(--gpib-border, rgba(11, 37, 69, 0.12));
        --skkl-muted: #5b6470;
        background: #ffffff;
    }

    /* ---------- Page header (versi ringkas untuk subpage) ---------- */
    .skkl-dkn-hero {
        position: relative;
        overflow: hidden;
        padding: 0.9rem 0 1.9rem;
        background: linear-gradient(135deg, rgba(11, 37, 69, 0.98), rgba(29, 53, 87, 0.92));
        border-bottom: 1px solid rgba(212, 175, 55, 0.18);
    }

    .skkl-dkn-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 85% 15%, rgba(212, 175, 55, 0.22), transparent 34%),
            linear-gradient(120deg, rgba(255, 255, 255, 0.04), transparent 35%, rgba(212, 175, 55, 0.05) 100%);
        pointer-events: none;
    }

    .skkl-dkn-hero::after {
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

    .skkl-dkn-hero .container { position: relative; z-index: 1; }

    /* Breadcrumb */
    .skkl-dkn-crumb { margin-bottom: 0.9rem; }

    .skkl-dkn-hero .btn { font-size: 0.9rem; }

    .skkl-dkn-crumb .breadcrumb {
        margin: 0;
        padding: 0;
        background: transparent;
        align-items: center;
    }

    .skkl-dkn-crumb .breadcrumb-item {
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.03em;
        color: rgba(255, 255, 255, 0.6);
    }

    .skkl-dkn-crumb .breadcrumb-item a {
        display: inline-flex;
        align-items: center;
        color: rgba(255, 255, 255, 0.86);
        text-decoration: none;
        transition: color 0.25s ease;
    }

    .skkl-dkn-crumb .breadcrumb-item a:hover,
    .skkl-dkn-crumb .breadcrumb-item a:focus { color: var(--skkl-gold-soft); }

    .skkl-dkn-crumb .breadcrumb-item + .breadcrumb-item::before {
        content: "\203A";
        padding-right: 0.5rem;
        padding-left: 0.5rem;
        color: rgba(255, 255, 255, 0.35);
        font-size: 0.9rem;
    }

    .skkl-dkn-crumb .breadcrumb-item.active { color: var(--skkl-gold-soft); }
    /* Eyebrow, judul, dan teks pengantar */
    .skkl-dkn-eyebrow {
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

    .skkl-dkn-title {
        margin: 0 0 0.55rem;
        color: #ffffff;
        font-family: 'Nunito', sans-serif;
        font-size: clamp(1.45rem, 2.6vw, 2.1rem);
        font-weight: 800;
        line-height: 1.16;
        letter-spacing: -0.02em;
    }

    .skkl-dkn-rule {
        display: block;
        width: 52px;
        height: 3px;
        margin-bottom: 0.75rem;
        border-radius: 999px;
        background: linear-gradient(90deg, #f3dc9a 0%, var(--skkl-gold) 100%);
    }

    .skkl-dkn-lead {
        max-width: 540px;
        margin: 0 0 1.05rem;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        line-height: 1.65;
    }

    /* Tombol di atas latar navy (senada dengan hero beranda) */
    .skkl-dkn-page .skkl-dkn-hero .btn-primary,
    .skkl-dkn-page .skkl-dkn-cta .btn-primary {
        color: var(--skkl-navy);
        background: linear-gradient(135deg, #f3dc9a 0%, var(--skkl-gold) 100%);
        border-color: transparent;
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.22);
    }

    .skkl-dkn-page .skkl-dkn-hero .btn-primary:hover,
    .skkl-dkn-page .skkl-dkn-hero .btn-primary:focus,
    .skkl-dkn-page .skkl-dkn-cta .btn-primary:hover,
    .skkl-dkn-page .skkl-dkn-cta .btn-primary:focus {
        color: var(--skkl-navy-deep);
        background: #ffffff;
        border-color: #ffffff;
    }

    .skkl-dkn-page .skkl-dkn-hero .btn-outline-primary {
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.06) !important;
        border-color: rgba(255, 255, 255, 0.38) !important;
        box-shadow: none !important;
    }

    .skkl-dkn-page .skkl-dkn-hero .btn-outline-primary:hover,
    .skkl-dkn-page .skkl-dkn-hero .btn-outline-primary:focus {
        color: var(--skkl-navy) !important;
        background: var(--skkl-gold-soft) !important;
        border-color: var(--skkl-gold-soft) !important;
    }

    /* Panel kaca ringkas di sisi kanan hero (subpage: tanpa foto besar) */
    .skkl-dkn-panel {
        padding: 0.7rem 0.75rem 0.75rem;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(4px);
    }

    .skkl-dkn-panel-label {
        display: block;
        margin-bottom: 0.5rem;
        color: rgba(255, 255, 255, 0.55);
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .skkl-dkn-facts {
        display: grid;
        gap: 0.4rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .skkl-dkn-facts li {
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

    .skkl-dkn-facts strong {
        color: var(--skkl-gold-soft);
        font-weight: 800;
    }

    .skkl-dkn-facts i {
        width: 14px;
        color: var(--skkl-gold-soft);
        text-align: center;
    }
    /* ---------- Direktori ---------- */
    .skkl-dkn-directory {
        padding: 2.5rem 0;
        background: #ffffff;
        scroll-margin-top: 84px;
    }

    .skkl-dkn-head {
        max-width: 760px;
        margin: 0 auto 1.75rem;
        text-align: center;
    }

    .skkl-dkn-kicker {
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

    .skkl-dkn-heading {
        margin: 0;
        color: var(--skkl-navy);
        font-size: clamp(1.5rem, 3vw, 2.2rem);
        font-weight: 800;
        line-height: 1.2;
    }

    .skkl-dkn-desc {
        margin: 0.7rem 0 0;
        color: var(--skkl-muted);
        font-size: 0.96rem;
        line-height: 1.7;
    }

    /* Bar pencarian + penghitung hasil */
    .skkl-dkn-toolbar {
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

    .skkl-dkn-search {
        position: relative;
        flex: 1 1 240px;
        max-width: 420px;
    }

    .skkl-dkn-search > i {
        position: absolute;
        top: 50%;
        left: 0.95rem;
        transform: translateY(-50%);
        color: var(--skkl-muted);
        font-size: 0.85rem;
        pointer-events: none;
    }

    .skkl-dkn-search input {
        width: 100%;
        padding: 0.62rem 2.5rem 0.62rem 2.3rem;
        border: 1px solid var(--skkl-border);
        border-radius: 999px;
        background: #f8f9fb;
        color: var(--skkl-navy);
        font-size: 0.9rem;
        transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
    }

    .skkl-dkn-search input::placeholder { color: #93a0ae; }

    .skkl-dkn-search input:focus {
        outline: none;
        background: #ffffff;
        border-color: rgba(212, 175, 55, 0.65);
        box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.15);
    }

    .skkl-dkn-clear {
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

    .skkl-dkn-clear:hover { background: var(--skkl-navy); color: #ffffff; }
    .skkl-dkn-clear[hidden] { display: none; }

    .skkl-dkn-count {
        margin: 0;
        color: var(--skkl-muted);
        font-size: 0.82rem;
        font-weight: 600;
    }

    .skkl-dkn-count strong { color: var(--skkl-navy); }
    /* ---------- Kartu diaken ---------- */
    .skkl-dkn-card {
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

    .skkl-dkn-card:hover {
        transform: translateY(-6px);
        border-color: rgba(212, 175, 55, 0.45);
        box-shadow: 0 18px 38px rgba(11, 37, 69, 0.12);
    }

    .skkl-dkn-photo {
        position: relative;
        aspect-ratio: 4 / 4.4;
        background: #e8edf2;
        overflow: hidden;
    }

    .skkl-dkn-photo::after {
        content: "";
        position: absolute;
        inset: auto 0 0 0;
        height: 45%;
        background: linear-gradient(180deg, rgba(11, 37, 69, 0) 0%, rgba(11, 37, 69, 0.32) 100%);
        pointer-events: none;
    }

    .skkl-dkn-photo-img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        transition: transform 0.65s ease;
    }

    .skkl-dkn-card:hover .skkl-dkn-photo-img { transform: scale(1.05); }

    .skkl-dkn-index {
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

    .skkl-dkn-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.85rem;
        padding: 1rem 0.85rem;
        text-align: center;
    }

    .skkl-dkn-name {
        margin: 0;
        color: var(--skkl-navy);
        font-size: clamp(0.86rem, 1.5vw, 1rem);
        font-weight: 800;
        line-height: 1.35;
    }

    .skkl-dkn-social {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        margin-top: auto;
    }

    .skkl-dkn-sbtn {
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

    .skkl-dkn-sbtn:hover,
    .skkl-dkn-sbtn:focus {
        background: var(--skkl-navy);
        color: #ffffff;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .skkl-dkn-sbtn.is-wa {
        background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(18, 140, 126, 0.28);
    }

    .skkl-dkn-sbtn.is-wa:hover,
    .skkl-dkn-sbtn.is-wa:focus {
        background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
        color: #ffffff;
        filter: brightness(1.06);
    }

    /* Kondisi nama tidak ditemukan */
    .skkl-dkn-empty {
        padding: 2.5rem 1rem;
        border: 1px dashed rgba(11, 37, 69, 0.18);
        border-radius: 20px;
        background: #ffffff;
        color: var(--skkl-muted);
        text-align: center;
    }

    .skkl-dkn-empty i {
        display: block;
        margin-bottom: 0.75rem;
        color: var(--skkl-gold);
        font-size: 1.7rem;
    }

    .skkl-dkn-empty p { margin: 0; font-size: 0.92rem; }
    /* ---------- CTA ---------- */
    .skkl-dkn-cta-wrap {
        padding: 0 0 3rem;
        background: #ffffff;
    }

    .skkl-dkn-cta {
        position: relative;
        overflow: hidden;
        padding: 2rem 1.5rem;
        border-radius: 24px;
        background: linear-gradient(135deg, rgba(11, 37, 69, 0.98), rgba(29, 53, 87, 0.94));
        box-shadow: 0 20px 46px rgba(11, 37, 69, 0.18);
    }

    .skkl-dkn-cta::after {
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

    .skkl-dkn-cta .row {
        position: relative;
        z-index: 1;
    }

    .skkl-dkn-cta h2 {
        margin: 0 0 0.6rem;
        color: #ffffff;
        font-size: clamp(1.3rem, 2.4vw, 1.85rem);
        font-weight: 800;
        line-height: 1.25;
    }

    .skkl-dkn-cta p {
        margin: 0;
        color: rgba(255, 255, 255, 0.78);
        font-size: 0.93rem;
        line-height: 1.7;
    }

    .skkl-dkn-cta-links {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: 0.9rem;
    }

    .skkl-dkn-cta-links a {
        display: inline-flex;
        align-items: center;
        color: rgba(255, 255, 255, 0.85);
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: color 0.25s ease;
    }

    .skkl-dkn-cta-links a:hover,
    .skkl-dkn-cta-links a:focus { color: var(--skkl-gold-soft); }

    /* ---------- Responsif ---------- */
    @media (min-width: 992px) {
        .skkl-dkn-hero { padding: 1.15rem 0 2.25rem; }
        .skkl-dkn-directory { padding: 3.75rem 0; }
        .skkl-dkn-cta { padding: 2.5rem 2.25rem; }
        .skkl-dkn-cta-wrap { padding-bottom: 4rem; }
    }

    @media (max-width: 767.98px) {
        .skkl-dkn-panel { padding: 0.6rem 0.65rem; }
        .skkl-dkn-facts { display: flex; flex-wrap: wrap; gap: 0.4rem; }
        .skkl-dkn-facts li {
            padding: 0.32rem 0.6rem;
            border-left: 0;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            font-size: 0.72rem;
        }
        .skkl-dkn-toolbar { justify-content: center; text-align: center; }
        .skkl-dkn-count { width: 100%; text-align: center; }
    }

    @media (max-width: 575.98px) {
        .skkl-dkn-hero { padding: 0.7rem 0 1.6rem; }
        .skkl-dkn-crumb { margin-bottom: 0.7rem; }
        .skkl-dkn-crumb .breadcrumb-item { font-size: 0.72rem; }
        .skkl-dkn-title { font-size: 1.32rem; line-height: 1.2; }
        .skkl-dkn-lead { font-size: 0.84rem; margin-bottom: 0.9rem; }
        .skkl-dkn-directory { padding: 1.75rem 0; }
        .skkl-dkn-head { margin-bottom: 1.35rem; }
        .skkl-dkn-heading { font-size: 1.32rem; }
        .skkl-dkn-desc { font-size: 0.88rem; }
        .skkl-dkn-toolbar { padding: 0.7rem 0.75rem; margin-bottom: 1.25rem; }
        .skkl-dkn-search input { font-size: 0.85rem; }
        .skkl-dkn-body { padding: 0.8rem 0.55rem; gap: 0.6rem; }
        .skkl-dkn-name { font-size: 0.8rem; }
        .skkl-dkn-social { gap: 0.28rem; }
        .skkl-dkn-sbtn { width: 31px; height: 31px; border-radius: 10px; font-size: 0.78rem; }
        .skkl-dkn-index { top: 0.45rem; left: 0.45rem; height: 25px; min-width: 25px; font-size: 0.6rem; }
        .skkl-dkn-cta { padding: 1.6rem 1.15rem; border-radius: 20px; }
    }
</style>

<div class="skkl-dkn-page">

    <!-- Page Header Start -->
    <header class="skkl-dkn-hero">
        <div class="container">
            <nav class="skkl-dkn-crumb" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('webskkl') }}"><i class="fa fa-home me-2"></i>Home</a>
                    </li>
                    <li class="breadcrumb-item">Presbiter</li>
                    <li class="breadcrumb-item active" aria-current="page">Diaken</li>
                </ol>
            </nav>

            <div class="row align-items-center g-3 g-lg-4">
                <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.1s">
                    <span class="skkl-dkn-eyebrow"><i class="fa fa-id-badge"></i>Presbiter</span>
                    <h1 class="skkl-dkn-title">Diaken Periode 2023 - 2028</h1>
                    <span class="skkl-dkn-rule"></span>
                    <p class="skkl-dkn-lead">
                        Diaken adalah pelayan jemaat yang dipilih dan ditahbiskan untuk mendampingi
                        pelayanan kasih, kesaksian, serta penatalayanan di GPIB Sangkakala.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#direktori-diaken" class="btn btn-primary px-4 py-2">
                            <i class="fa fa-users me-2"></i>Lihat Daftar Diaken
                        </a>
                        <a href="{{ route('webskkl.penatua') }}" class="btn btn-outline-primary px-4 py-2">
                            <i class="fa fa-arrow-right me-2"></i>Halaman Penatua
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 offset-lg-1 wow fadeInUp" data-wow-delay="0.25s">
                    <div class="skkl-dkn-panel">
                        <span class="skkl-dkn-panel-label">Presbiter GPIB Sangkakala</span>
                        <ul class="skkl-dkn-facts">
                            <li>
                                <i class="fa fa-users"></i>
                                <span><strong>{{ count($diakens) }}</strong> Diaken melayani</span>
                            </li>
                            <li>
                                <i class="fa fa-id-badge"></i>
                                <span>Periode <strong>2023 - 2028</strong></span>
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

    <!-- Direktori Diaken Start -->
    <section class="skkl-dkn-directory" id="direktori-diaken">
        <div class="container">
            <div class="skkl-dkn-head wow fadeInUp" data-wow-delay="0.1s">
                <span class="skkl-dkn-kicker">Diaken</span>
                <h2 class="skkl-dkn-heading">Diaken Periode 2023 - 2028</h2>
                <p class="skkl-dkn-desc">
                    Kenali para diaken yang melayani di GPIB Sangkakala. Gunakan pencarian untuk
                    menemukan nama dengan cepat, lalu hubungi melalui WhatsApp.
                </p>
            </div>

            <div class="skkl-dkn-toolbar">
                <div class="skkl-dkn-search">
                    <i class="fa fa-search"></i>
                    <input type="search" id="diakenSearch" placeholder="Cari nama diaken..."
                        autocomplete="off" aria-label="Cari nama diaken">
                    <button type="button" class="skkl-dkn-clear" id="diakenSearchReset"
                        aria-label="Hapus pencarian" hidden>
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <p class="skkl-dkn-count" id="diakenCount" aria-live="polite">
                    Menampilkan <strong>{{ count($diakens) }}</strong> dari
                    <strong>{{ count($diakens) }}</strong> diaken
                </p>
            </div>

            <div class="row g-3 g-md-4" id="diakenGrid">
                @foreach ($diakens as $diaken)
                    <div class="col-6 col-md-4 col-lg-3 skkl-dkn-col wow fadeInUp"
                        data-wow-delay="{{ $diaken['delay'] }}" data-name="{{ $diaken['name'] }}">
                        <article class="skkl-dkn-card">
                            <div class="skkl-dkn-photo">
                                <span class="skkl-dkn-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <img class="skkl-dkn-photo-img" src="{{ url($diaken['image']) }}"
                                    alt="{{ $diaken['name'] }}" loading="lazy" decoding="async">
                            </div>
                            <div class="skkl-dkn-body">
                                <h3 class="skkl-dkn-name">{{ $diaken['name'] }}</h3>
                                <div class="skkl-dkn-social">
                                    <a class="skkl-dkn-sbtn" href="" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a class="skkl-dkn-sbtn" href="" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                    @if (!empty($diaken['wa']))
                                        <a class="skkl-dkn-sbtn is-wa" href="https://wa.me/{{ $diaken['wa'] }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                    @else
                                        <a class="skkl-dkn-sbtn is-wa" href="https://wa.me/" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="skkl-dkn-empty d-none" id="diakenEmpty">
                <i class="fa fa-user-slash"></i>
                <p>Nama diaken yang Anda cari belum ditemukan. Coba gunakan kata kunci lain.</p>
            </div>
        </div>
    </section>
    <!-- Direktori Diaken End -->

    <!-- CTA Start -->
    <section class="skkl-dkn-cta-wrap">
        <div class="container">
            <div class="skkl-dkn-cta wow fadeInUp" data-wow-delay="0.1s">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <h2>Ingin menghubungi pelayanan diaken?</h2>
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
                        <div class="skkl-dkn-cta-links">
                            <a href="{{ route('webskkl') }}"><i class="fa fa-arrow-left me-2"></i>Beranda</a>
                            <a href="{{ route('webskkl.penatua') }}">Penatua<i class="fa fa-chevron-right ms-2"></i></a>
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
        var input = document.getElementById('diakenSearch');
        if (!input) {
            return;
        }

        var cols = document.querySelectorAll('#diakenGrid .skkl-dkn-col');
        var count = document.getElementById('diakenCount');
        var empty = document.getElementById('diakenEmpty');
        var reset = document.getElementById('diakenSearchReset');
        var total = cols.length;

        function applyFilter() {
            var query = input.value.trim().toLowerCase();
            var shown = 0;

            Array.prototype.forEach.call(cols, function (col) {
                var name = (col.getAttribute('data-name') || '').toLowerCase();
                var match = query === '' || name.indexOf(query) !== -1;
                col.classList.toggle('d-none', !match);
                if (match) {
                    shown++;
                }
            });

            if (count) {
                count.innerHTML = 'Menampilkan <strong>' + shown + '</strong> dari <strong>' + total + '</strong> diaken';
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