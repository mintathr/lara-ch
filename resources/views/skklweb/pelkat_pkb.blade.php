@extends('skklweb-layout.main')
@section('title', 'Pelkat PKB')

@section('content')

@php
    // Daftar pengurus Pelkat PKB (kartu tampil dengan badge jabatan)
    $pengurus = [
        [
            'name'    => 'Chokie Sihombing',
            'jabatan' => 'Ketua',
            'image'   => 'assets_skklweb/img/avatar.jpg',
            'wa'      => '628174820020',
            'delay'   => '0.1s',
        ],
        [
            'name'    => 'Waya Mowilos',
            'jabatan' => 'Sekretaris',
            'image'   => 'assets_skklweb/img/avatar.jpg',
            'wa'      => '6285298029207',
            'delay'   => '0.2s',
        ],
        [
            'name'    => 'Arif Sutrisno',
            'jabatan' => 'Anggota',
            'image'   => 'assets_skklweb/img/avatar.jpg',
            'wa'      => '6282277407763',
            'delay'   => '0.3s',
        ],
        [
            'name'    => 'Efram Badilo',
            'jabatan' => 'Anggota',
            'image'   => 'assets_skklweb/img/avatar.jpg',
            'wa'      => '6282191750292',
            'delay'   => '0.4s',
        ],
        [
            'name'    => 'Albert Tinangon',
            'jabatan' => 'Anggota',
            'image'   => 'assets_skklweb/img/avatar.jpg',
            'wa'      => '6287876798640',
            'delay'   => '0.4s',
        ],
    ];
@endphp

@include('skklweb.partials.unit_style')

<div class="skkl-unit-page">

    <!-- Page Header Start -->
    <header class="skkl-unit-hero">
        <div class="container">
            <nav class="skkl-unit-crumb" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('webskkl') }}"><i class="fa fa-home me-2"></i>Home</a>
                    </li>
                    <li class="breadcrumb-item">Pelkat</li>
                    <li class="breadcrumb-item active" aria-current="page">Pelkat PKB</li>
                </ol>
            </nav>

            <div class="row align-items-center g-3 g-lg-4">
                <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.1s">
                    <span class="skkl-unit-eyebrow"><i class="fa fa-male"></i>Pelkat</span>
                    <h1 class="skkl-unit-title">Pelkat PKB - Persekutuan Kaum Bapak</h1>
                    <span class="skkl-unit-rule"></span>
                    <p class="skkl-unit-lead">
                        Pelkat PKB (Persekutuan Kaum Bapak) menjadi wadah persekutuan dan kesaksian kaum bapak
                        GPIB Sangkakala dalam keluarga, gereja, dan masyarakat.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#direktori-pelkat-pkb" class="btn btn-primary px-4 py-2">
                            <i class="fa fa-users me-2"></i>Lihat Daftar Pengurus
                        </a>
                        <a href="{{ route('webskkl.penatua') }}" class="btn btn-outline-primary px-4 py-2">
                            <i class="fa fa-arrow-right me-2"></i>Halaman Penatua
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 offset-lg-1 wow fadeInUp" data-wow-delay="0.25s">
                    <div class="skkl-unit-panel">
                        <span class="skkl-unit-panel-label">Pelkat GPIB Sangkakala</span>
                        <ul class="skkl-unit-facts">
                            <li>
                                <i class="fa fa-users"></i>
                                <span><strong>{{ count($pengurus ?? []) }}</strong> Pengurus</span>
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

    <!-- Direktori Pelkat PKB Start -->
    <section class="skkl-unit-directory" id="direktori-pelkat-pkb">
        <div class="container">
            <div class="skkl-unit-head wow fadeInUp" data-wow-delay="0.1s">
                <span class="skkl-unit-kicker">Pelkat PKB</span>
                <h2 class="skkl-unit-heading">Pengurus Pelkat PKB</h2>
                <p class="skkl-unit-desc">
                    Kenali para pengurus Pelkat PKB GPIB Sangkakala. Gunakan pencarian untuk
                    menemukan nama dengan cepat, lalu hubungi melalui WhatsApp.
                </p>
            </div>

            <div class="skkl-unit-toolbar">
                <div class="skkl-unit-search">
                    <i class="fa fa-search"></i>
                    <input type="search" id="pelkatPkbSearch" placeholder="Cari nama pengurus Pelkat PKB..."
                        autocomplete="off" aria-label="Cari nama pengurus Pelkat PKB">
                    <button type="button" class="skkl-unit-clear" id="pelkatPkbSearchReset"
                        aria-label="Hapus pencarian" hidden>
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <p class="skkl-unit-count" id="pelkatPkbCount" aria-live="polite">
                    Menampilkan <strong>{{ count($pengurus ?? []) }}</strong> dari
                    <strong>{{ count($pengurus ?? []) }}</strong> pengurus
                </p>
            </div>

            <div class="row g-3 g-md-4" id="pelkatPkbGrid">
                @foreach ($pengurus as $item)
                    <div class="col-6 col-md-4 col-lg-3 skkl-unit-col wow fadeInUp"
                        data-wow-delay="{{ $item['delay'] }}" data-name="{{ $item['name'] }}">
                        <article class="skkl-unit-card">
                            <div class="skkl-unit-photo">
                                <span class="skkl-unit-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <img class="skkl-unit-photo-img" src="{{ url($item['image']) }}"
                                    alt="{{ $item['name'] }}" loading="lazy" decoding="async">
                            </div>
                            <div class="skkl-unit-body">
                                <h3 class="skkl-unit-name">{{ $item['name'] }}</h3>
                                @if (!empty($item['jabatan']))
                                    <span class="skkl-unit-role"><i class="fa fa-id-badge"></i>{{ $item['jabatan'] }}</span>
                                @endif
                                <div class="skkl-unit-social">
                                    <a class="skkl-unit-sbtn" href="" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a class="skkl-unit-sbtn" href="" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                    @if (!empty($item['wa']))
                                        <a class="skkl-unit-sbtn is-wa" href="https://wa.me/{{ $item['wa'] }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                    @else
                                        <a class="skkl-unit-sbtn is-wa" href="https://wa.me/" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="skkl-unit-empty d-none" id="pelkatPkbEmpty">
                <i class="fa fa-user-slash"></i>
                <p>Nama pengurus Pelkat PKB yang Anda cari belum ditemukan. Coba gunakan kata kunci lain.</p>
            </div>
        </div>
    </section>
    <!-- Direktori Pelkat PKB End -->

    <!-- CTA Start -->
    <section class="skkl-unit-cta-wrap">
        <div class="container">
            <div class="skkl-unit-cta wow fadeInUp" data-wow-delay="0.1s">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <h2>Ingin menghubungi pelayanan Pelkat PKB?</h2>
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
                        <div class="skkl-unit-cta-links">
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
        var input = document.getElementById('pelkatPkbSearch');
        if (!input) {
            return;
        }

        var cols = document.querySelectorAll('#pelkatPkbGrid .skkl-unit-col');
        var count = document.getElementById('pelkatPkbCount');
        var empty = document.getElementById('pelkatPkbEmpty');
        var reset = document.getElementById('pelkatPkbSearchReset');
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
                count.innerHTML = 'Menampilkan <strong>' + shown + '</strong> dari <strong>' + total + '</strong> pengurus';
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