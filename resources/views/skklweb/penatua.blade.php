@extends('skklweb-layout.main')
@section('title', 'Penatua')

@section('content')

@php
    $penatua = [
        [
            'name'  => 'Pnt. Agustinus C. Patty',
            'image' => 'assets_skklweb/img/presbiter/pnt_jimmy.jpg',
            'wa'    => '62818988906',
            'delay' => '0.1s',
        ],
        [
            'name'  => 'Pnt. Flora V. Pattynama',
            'image' => 'assets_skklweb/img/presbiter/pnt_vonny.jpg',
            'wa'    => '6282197144896',
            'delay' => '0.3s',
        ],
        [
            'name'  => 'Pnt. Johanis A. Pattinaja',
            'image' => 'assets_skklweb/img/presbiter/pnt_kun.jpg',
            'wa'    => '6281340397023',
            'delay' => '0.5s',
        ],
        [
            'name'  => 'Pnt. Josef J. Nunumete',
            'image' => 'assets_skklweb/img/presbiter/pnt_nunumete.jpg',
            'wa'    => '6281292767848',
            'delay' => '0.7s',
        ],
        [
            'name'  => 'Pnt. Rudy Lumentut',
            'image' => 'assets_skklweb/img/presbiter/pnt_rudy.jpg',
            'wa'    => '62811771958',
            'delay' => '0.9s',
        ],
        [
            'name'  => 'Pnt. Ryan Kiryanto',
            'image' => 'assets_skklweb/img/presbiter/pnt_ryan.jpg',
            'wa'    => '6281807464645',
            'delay' => '0.11s',
        ],
        [
            'name'  => 'Pnt. Sarwoto',
            'image' => 'assets_skklweb/img/presbiter/pnt_sarwoto.jpg',
            'wa'    => '6281546233021',
            'delay' => '0.13s',
        ],
        [
            'name'  => 'Pnt. Sumantri Purba',
            'image' => 'assets_skklweb/img/presbiter/pnt_sumantri.jpg',
            'wa'    => '628129317212',
            'delay' => '0.15s',
        ],
        [
            'name'  => 'Pnt. Sylvia A. Tupamahu',
            'image' => 'assets_skklweb/img/presbiter/pnt_sylvi.jpg',
            'wa'    => '628161437690',
            'delay' => '0.17s',
        ],
        [
            'name'  => 'Pnt. Wilhelmina S. Liman',
            'image' => 'assets_skklweb/img/presbiter/pnt_wilma.jpg',
            'wa'    => '628129612640',
            'delay' => '0.19s',
        ],
        [
            'name'  => 'Pnt. Yanise Daeli',
            'image' => 'assets_skklweb/img/presbiter/pnt_yanise.jpg',
            'wa'    => '6281286918205',
            'delay' => '0.21s',
        ],
        [
            'name'  => 'Pnt. Zeth Sumual',
            'image' => 'assets_skklweb/img/presbiter/pnt_zeth.jpg',
            'wa'    => '6287862973678',
            'delay' => '0.23s',
        ],
    ];
@endphp

<style>
    /* =====================================================================
       HALAMAN PENATUA — GPIB SANGKAKALA
       Semua aturan di-scope dengan prefix .skkl-pnt-* agar tidak memengaruhi
       halaman lain (penatua, pelkat, komisi) yang memakai style_ori.css.
       Palet, radius, dan tipografi mengikuti beranda (.skkl-page).
       ===================================================================== */
    .skkl-pnt-page {
        --skkl-navy: var(--gpib-blue, #0b2545);
        --skkl-navy-deep: var(--gpib-blue-deep, #1d3557);
        --skkl-gold: var(--gpib-gold, #d4af37);
        --skkl-gold-soft: var(--gpib-gold-soft, #e9c46a);
        --skkl-border: var(--gpib-border, rgba(11, 37, 69, 0.12));
        --skkl-muted: #5b6470;
        background: #ffffff;
    }

    /* ---------- Page header (versi ringkas untuk subpage) ---------- */
    .skkl-pnt-hero {
        position: relative;
        overflow: hidden;
        padding: 0.9rem 0 1.9rem;
        background: linear-gradient(135deg, rgba(11, 37, 69, 0.98), rgba(29, 53, 87, 0.92));
        border-bottom: 1px solid rgba(212, 175, 55, 0.18);
    }

    .skkl-pnt-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 85% 15%, rgba(212, 175, 55, 0.22), transparent 34%),
            linear-gradient(120deg, rgba(255, 255, 255, 0.04), transparent 35%, rgba(212, 175, 55, 0.05) 100%);
        pointer-events: none;
    }

    .skkl-pnt-hero::after {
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

    .skkl-pnt-hero .container { position: relative; z-index: 1; }

    /* Breadcrumb */
    .skkl-pnt-crumb { margin-bottom: 0.9rem; }

    .skkl-pnt-hero .btn { font-size: 0.9rem; }

    .skkl-pnt-crumb .breadcrumb {
        margin: 0;
        padding: 0;
        background: transparent;
        align-items: center;
    }

    .skkl-pnt-crumb .breadcrumb-item {
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.03em;
        color: rgba(255, 255, 255, 0.6);
    }

    .skkl-pnt-crumb .breadcrumb-item a {
        display: inline-flex;
        align-items: center;
        color: rgba(255, 255, 255, 0.86);
        text-decoration: none;
        transition: color 0.25s ease;
    }

    .skkl-pnt-crumb .breadcrumb-item a:hover,
    .skkl-pnt-crumb .breadcrumb-item a:focus { color: var(--skkl-gold-soft); }

    .skkl-pnt-crumb .breadcrumb-item + .breadcrumb-item::before {
        content: "\203A";
        padding-right: 0.5rem;
        padding-left: 0.5rem;
        color: rgba(255, 255, 255, 0.35);
        font-size: 0.9rem;
    }

    .skkl-pnt-crumb .breadcrumb-item.active { color: var(--skkl-gold-soft); }
    /* Eyebrow, judul, dan teks pengantar */
    .skkl-pnt-eyebrow {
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

    .skkl-pnt-title {
        margin: 0 0 0.55rem;
        color: #ffffff;
        font-family: 'Nunito', sans-serif;
        font-size: clamp(1.45rem, 2.6vw, 2.1rem);
        font-weight: 800;
        line-height: 1.16;
        letter-spacing: -0.02em;
    }

    .skkl-pnt-rule {
        display: block;
        width: 52px;
        height: 3px;
        margin-bottom: 0.75rem;
        border-radius: 999px;
        background: linear-gradient(90deg, #f3dc9a 0%, var(--skkl-gold) 100%);
    }

    .skkl-pnt-lead {
        max-width: 540px;
        margin: 0 0 1.05rem;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        line-height: 1.65;
    }

    /* Tombol di atas latar navy (senada dengan hero beranda) */
    .skkl-pnt-page .skkl-pnt-hero .btn-primary,
    .skkl-pnt-page .skkl-pnt-cta .btn-primary {
        color: var(--skkl-navy);
        background: linear-gradient(135deg, #f3dc9a 0%, var(--skkl-gold) 100%);
        border-color: transparent;
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.22);
    }

    .skkl-pnt-page .skkl-pnt-hero .btn-primary:hover,
    .skkl-pnt-page .skkl-pnt-hero .btn-primary:focus,
    .skkl-pnt-page .skkl-pnt-cta .btn-primary:hover,
    .skkl-pnt-page .skkl-pnt-cta .btn-primary:focus {
        color: var(--skkl-navy-deep);
        background: #ffffff;
        border-color: #ffffff;
    }

    .skkl-pnt-page .skkl-pnt-hero .btn-outline-primary {
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.06) !important;
        border-color: rgba(255, 255, 255, 0.38) !important;
        box-shadow: none !important;
    }

    .skkl-pnt-page .skkl-pnt-hero .btn-outline-primary:hover,
    .skkl-pnt-page .skkl-pnt-hero .btn-outline-primary:focus {
        color: var(--skkl-navy) !important;
        background: var(--skkl-gold-soft) !important;
        border-color: var(--skkl-gold-soft) !important;
    }

    /* Panel kaca ringkas di sisi kanan hero (subpage: tanpa foto besar) */
    .skkl-pnt-panel {
        padding: 0.7rem 0.75rem 0.75rem;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(4px);
    }

    .skkl-pnt-panel-label {
        display: block;
        margin-bottom: 0.5rem;
        color: rgba(255, 255, 255, 0.55);
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .skkl-pnt-facts {
        display: grid;
        gap: 0.4rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .skkl-pnt-facts li {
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

    .skkl-pnt-facts strong {
        color: var(--skkl-gold-soft);
        font-weight: 800;
    }

    .skkl-pnt-facts i {
        width: 14px;
        color: var(--skkl-gold-soft);
        text-align: center;
    }
    /* ---------- Direktori ---------- */
    .skkl-pnt-directory {
        padding: 2.5rem 0;
        background: #ffffff;
        scroll-margin-top: 84px;
    }

    .skkl-pnt-head {
        max-width: 760px;
        margin: 0 auto 1.75rem;
        text-align: center;
    }

    .skkl-pnt-kicker {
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

    .skkl-pnt-heading {
        margin: 0;
        color: var(--skkl-navy);
        font-size: clamp(1.5rem, 3vw, 2.2rem);
        font-weight: 800;
        line-height: 1.2;
    }

    .skkl-pnt-desc {
        margin: 0.7rem 0 0;
        color: var(--skkl-muted);
        font-size: 0.96rem;
        line-height: 1.7;
    }

    /* Bar pencarian + penghitung hasil */
    .skkl-pnt-toolbar {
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

    .skkl-pnt-search {
        position: relative;
        flex: 1 1 240px;
        max-width: 420px;
    }

    .skkl-pnt-search > i {
        position: absolute;
        top: 50%;
        left: 0.95rem;
        transform: translateY(-50%);
        color: var(--skkl-muted);
        font-size: 0.85rem;
        pointer-events: none;
    }

    .skkl-pnt-search input {
        width: 100%;
        padding: 0.62rem 2.5rem 0.62rem 2.3rem;
        border: 1px solid var(--skkl-border);
        border-radius: 999px;
        background: #f8f9fb;
        color: var(--skkl-navy);
        font-size: 0.9rem;
        transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
    }

    .skkl-pnt-search input::placeholder { color: #93a0ae; }

    .skkl-pnt-search input:focus {
        outline: none;
        background: #ffffff;
        border-color: rgba(212, 175, 55, 0.65);
        box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.15);
    }

    .skkl-pnt-clear {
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

    .skkl-pnt-clear:hover { background: var(--skkl-navy); color: #ffffff; }
    .skkl-pnt-clear[hidden] { display: none; }

    .skkl-pnt-count {
        margin: 0;
        color: var(--skkl-muted);
        font-size: 0.82rem;
        font-weight: 600;
    }

    .skkl-pnt-count strong { color: var(--skkl-navy); }
    /* ---------- Kartu Penatua ---------- */
    .skkl-pnt-card {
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

    .skkl-pnt-card:hover {
        transform: translateY(-6px);
        border-color: rgba(212, 175, 55, 0.45);
        box-shadow: 0 18px 38px rgba(11, 37, 69, 0.12);
    }

    .skkl-pnt-photo {
        position: relative;
        aspect-ratio: 4 / 4.4;
        background: #e8edf2;
        overflow: hidden;
    }

    .skkl-pnt-photo::after {
        content: "";
        position: absolute;
        inset: auto 0 0 0;
        height: 45%;
        background: linear-gradient(180deg, rgba(11, 37, 69, 0) 0%, rgba(11, 37, 69, 0.32) 100%);
        pointer-events: none;
    }

    .skkl-pnt-photo-img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        transition: transform 0.65s ease;
    }

    .skkl-pnt-card:hover .skkl-pnt-photo-img { transform: scale(1.05); }

    .skkl-pnt-index {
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

    .skkl-pnt-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.85rem;
        padding: 1rem 0.85rem;
        text-align: center;
    }

    .skkl-pnt-name {
        margin: 0;
        color: var(--skkl-navy);
        font-size: clamp(0.86rem, 1.5vw, 1rem);
        font-weight: 800;
        line-height: 1.35;
    }

    .skkl-pnt-social {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        margin-top: auto;
    }

    .skkl-pnt-sbtn {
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

    .skkl-pnt-sbtn:hover,
    .skkl-pnt-sbtn:focus {
        background: var(--skkl-navy);
        color: #ffffff;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .skkl-pnt-sbtn.is-wa {
        background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(18, 140, 126, 0.28);
    }

    .skkl-pnt-sbtn.is-wa:hover,
    .skkl-pnt-sbtn.is-wa:focus {
        background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
        color: #ffffff;
        filter: brightness(1.06);
    }

    /* Kondisi nama tidak ditemukan */
    .skkl-pnt-empty {
        padding: 2.5rem 1rem;
        border: 1px dashed rgba(11, 37, 69, 0.18);
        border-radius: 20px;
        background: #ffffff;
        color: var(--skkl-muted);
        text-align: center;
    }

    .skkl-pnt-empty i {
        display: block;
        margin-bottom: 0.75rem;
        color: var(--skkl-gold);
        font-size: 1.7rem;
    }

    .skkl-pnt-empty p { margin: 0; font-size: 0.92rem; }
    /* ---------- CTA ---------- */
    .skkl-pnt-cta-wrap {
        padding: 0 0 3rem;
        background: #ffffff;
    }

    .skkl-pnt-cta {
        position: relative;
        overflow: hidden;
        padding: 2rem 1.5rem;
        border-radius: 24px;
        background: linear-gradient(135deg, rgba(11, 37, 69, 0.98), rgba(29, 53, 87, 0.94));
        box-shadow: 0 20px 46px rgba(11, 37, 69, 0.18);
    }

    .skkl-pnt-cta::after {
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

    .skkl-pnt-cta .row {
        position: relative;
        z-index: 1;
    }

    .skkl-pnt-cta h2 {
        margin: 0 0 0.6rem;
        color: #ffffff;
        font-size: clamp(1.3rem, 2.4vw, 1.85rem);
        font-weight: 800;
        line-height: 1.25;
    }

    .skkl-pnt-cta p {
        margin: 0;
        color: rgba(255, 255, 255, 0.78);
        font-size: 0.93rem;
        line-height: 1.7;
    }

    .skkl-pnt-cta-links {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: 0.9rem;
    }

    .skkl-pnt-cta-links a {
        display: inline-flex;
        align-items: center;
        color: rgba(255, 255, 255, 0.85);
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: color 0.25s ease;
    }

    .skkl-pnt-cta-links a:hover,
    .skkl-pnt-cta-links a:focus { color: var(--skkl-gold-soft); }

    /* ---------- Responsif ---------- */
    @media (min-width: 992px) {
        .skkl-pnt-hero { padding: 1.15rem 0 2.25rem; }
        .skkl-pnt-directory { padding: 3.75rem 0; }
        .skkl-pnt-cta { padding: 2.5rem 2.25rem; }
        .skkl-pnt-cta-wrap { padding-bottom: 4rem; }
    }

    @media (max-width: 767.98px) {
        .skkl-pnt-panel { padding: 0.6rem 0.65rem; }
        .skkl-pnt-facts { display: flex; flex-wrap: wrap; gap: 0.4rem; }
        .skkl-pnt-facts li {
            padding: 0.32rem 0.6rem;
            border-left: 0;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            font-size: 0.72rem;
        }
        .skkl-pnt-toolbar { justify-content: center; text-align: center; }
        .skkl-pnt-count { width: 100%; text-align: center; }
    }

    @media (max-width: 575.98px) {
        .skkl-pnt-hero { padding: 0.7rem 0 1.6rem; }
        .skkl-pnt-crumb { margin-bottom: 0.7rem; }
        .skkl-pnt-crumb .breadcrumb-item { font-size: 0.72rem; }
        .skkl-pnt-title { font-size: 1.32rem; line-height: 1.2; }
        .skkl-pnt-lead { font-size: 0.84rem; margin-bottom: 0.9rem; }
        .skkl-pnt-directory { padding: 1.75rem 0; }
        .skkl-pnt-head { margin-bottom: 1.35rem; }
        .skkl-pnt-heading { font-size: 1.32rem; }
        .skkl-pnt-desc { font-size: 0.88rem; }
        .skkl-pnt-toolbar { padding: 0.7rem 0.75rem; margin-bottom: 1.25rem; }
        .skkl-pnt-search input { font-size: 0.85rem; }
        .skkl-pnt-body { padding: 0.8rem 0.55rem; gap: 0.6rem; }
        .skkl-pnt-name { font-size: 0.8rem; }
        .skkl-pnt-social { gap: 0.28rem; }
        .skkl-pnt-sbtn { width: 31px; height: 31px; border-radius: 10px; font-size: 0.78rem; }
        .skkl-pnt-index { top: 0.45rem; left: 0.45rem; height: 25px; min-width: 25px; font-size: 0.6rem; }
        .skkl-pnt-cta { padding: 1.6rem 1.15rem; border-radius: 20px; }
    }
</style>

<div class="skkl-pnt-page">

    <!-- Page Header Start -->
    <header class="skkl-pnt-hero">
        <div class="container">
            <nav class="skkl-pnt-crumb" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('webskkl') }}"><i class="fa fa-home me-2"></i>Home</a>
                    </li>
                    <li class="breadcrumb-item">Presbiter</li>
                    <li class="breadcrumb-item active" aria-current="page">Penatua</li>
                </ol>
            </nav>

            <div class="row align-items-center g-3 g-lg-4">
                <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.1s">
                    <span class="skkl-pnt-eyebrow"><i class="fa fa-id-badge"></i>Presbiter</span>
                    <h1 class="skkl-pnt-title">Penatua Periode 2023 - 2028</h1>
                    <span class="skkl-pnt-rule"></span>
                    <p class="skkl-pnt-lead">
                        Penatua adalah presbiter yang dipilih dan ditahbiskan untuk memimpin pelayanan jemaat,
                        memberitakan firman Tuhan, serta menggembalakan warga GPIB Sangkakala.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#direktori-penatua" class="btn btn-primary px-4 py-2">
                            <i class="fa fa-users me-2"></i>Lihat Daftar Penatua
                        </a>
                        <a href="{{ route('webskkl.diaken') }}" class="btn btn-outline-primary px-4 py-2">
                            <i class="fa fa-arrow-right me-2"></i>Halaman Diaken
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 offset-lg-1 wow fadeInUp" data-wow-delay="0.25s">
                    <div class="skkl-pnt-panel">
                        <span class="skkl-pnt-panel-label">Presbiter GPIB Sangkakala</span>
                        <ul class="skkl-pnt-facts">
                            <li>
                                <i class="fa fa-users"></i>
                                <span><strong>{{ count($penatua) }}</strong> Penatua melayani</span>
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

    <!-- Direktori Penatua Start -->
    <section class="skkl-pnt-directory" id="direktori-penatua">
        <div class="container">
            <div class="skkl-pnt-head wow fadeInUp" data-wow-delay="0.1s">
                <span class="skkl-pnt-kicker">Penatua</span>
                <h2 class="skkl-pnt-heading">Penatua Periode 2023 - 2028</h2>
                <p class="skkl-pnt-desc">
                    Kenali para penatua yang melayani di GPIB Sangkakala. Gunakan pencarian untuk
                    menemukan nama dengan cepat, lalu hubungi melalui WhatsApp.
                </p>
            </div>

            <div class="skkl-pnt-toolbar">
                <div class="skkl-pnt-search">
                    <i class="fa fa-search"></i>
                    <input type="search" id="penatuaSearch" placeholder="Cari nama penatua..."
                        autocomplete="off" aria-label="Cari nama penatua">
                    <button type="button" class="skkl-pnt-clear" id="penatuaSearchReset"
                        aria-label="Hapus pencarian" hidden>
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <p class="skkl-pnt-count" id="penatuaCount" aria-live="polite">
                    Menampilkan <strong>{{ count($penatua) }}</strong> dari
                    <strong>{{ count($penatua) }}</strong> penatua
                </p>
            </div>

            <div class="row g-3 g-md-4" id="penatuaGrid">
                @foreach ($penatua as $item)
                    <div class="col-6 col-md-4 col-lg-3 skkl-pnt-col wow fadeInUp"
                        data-wow-delay="{{ $item['delay'] }}" data-name="{{ $item['name'] }}">
                        <article class="skkl-pnt-card">
                            <div class="skkl-pnt-photo">
                                <span class="skkl-pnt-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <img class="skkl-pnt-photo-img" src="{{ url($item['image']) }}"
                                    alt="{{ $item['name'] }}" loading="lazy" decoding="async">
                            </div>
                            <div class="skkl-pnt-body">
                                <h3 class="skkl-pnt-name">{{ $item['name'] }}</h3>
                                <div class="skkl-pnt-social">
                                    <a class="skkl-pnt-sbtn" href="" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a class="skkl-pnt-sbtn" href="" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                    @if (!empty($item['wa']))
                                        <a class="skkl-pnt-sbtn is-wa" href="https://wa.me/{{ $item['wa'] }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                    @else
                                        <a class="skkl-pnt-sbtn is-wa" href="https://wa.me/" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="skkl-pnt-empty d-none" id="penatuaEmpty">
                <i class="fa fa-user-slash"></i>
                <p>Nama penatua yang Anda cari belum ditemukan. Coba gunakan kata kunci lain.</p>
            </div>
        </div>
    </section>
    <!-- Direktori Penatua End -->

    <!-- CTA Start -->
    <section class="skkl-pnt-cta-wrap">
        <div class="container">
            <div class="skkl-pnt-cta wow fadeInUp" data-wow-delay="0.1s">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <h2>Ingin menghubungi pelayanan penatua?</h2>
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
                        <div class="skkl-pnt-cta-links">
                            <a href="{{ route('webskkl') }}"><i class="fa fa-arrow-left me-2"></i>Beranda</a>
                            <a href="{{ route('webskkl.diaken') }}">Diaken<i class="fa fa-chevron-right ms-2"></i></a>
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
        var input = document.getElementById('penatuaSearch');
        if (!input) {
            return;
        }

        var cols = document.querySelectorAll('#penatuaGrid .skkl-pnt-col');
        var count = document.getElementById('penatuaCount');
        var empty = document.getElementById('penatuaEmpty');
        var reset = document.getElementById('penatuaSearchReset');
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
                count.innerHTML = 'Menampilkan <strong>' + shown + '</strong> dari <strong>' + total + '</strong> penatua';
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