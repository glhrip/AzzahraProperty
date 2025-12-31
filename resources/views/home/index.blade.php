@extends('layouts.app')

@section('content')
    <!-- HERO -->
    <section class="hero">
        <div class="container hero-inner">
            <div class="hero-text">
                <span class="hero-badge">Investasi Properti Kos</span>

                <h1>
                    Investasi Kos Eksklusif<br>
                    <span>Untuk Masa Pensiun Stabil</span>
                </h1>

                <p class="hero-desc">
                    Pendampingan investasi kos eksklusif dengan
                    perhitungan ROI transparan, aset fisik bernilai naik,
                    dan pendapatan pasif bulanan yang stabil.
                </p>

                <div class="hero-action">
                    <a href="{{ url('/property') }}" class="btn-primary">
                        Lihat Paket Investasi
                    </a>
                    <a href="{{ url('/contact') }}" class="btn-outline-light">
                        Konsultasi Gratis
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- TRUST -->
    <section class="section trust-section">
        <div class="container grid-3">
            <div class="trust-card">
                <h3>📊 ROI Terukur</h3>
                <p>
                    Simulasi ROI, BEP, dan cashflow
                    dihitung transparan sebelum Anda berinvestasi.
                </p>
            </div>

            <div class="trust-card">
                <h3>🏠 Aset Nyata</h3>
                <p>
                    Investasi berupa properti kos fisik
                    dengan potensi kenaikan nilai jangka panjang.
                </p>
            </div>

            <div class="trust-card">
                <h3>🤝 Dikelola Profesional</h3>
                <p>
                    Mulai pembangunan, operasional, hingga laporan bulanan
                    dikelola oleh tim berpengalaman.
                </p>
            </div>
        </div>
    </section>

    <!-- PROCESS -->
    <section class="section process-section">
        <div class="container">
            <h2 class="section-title text-center">
                Alur Investasi yang Aman & Jelas
            </h2>
            <p class="section-subtitle text-center">
                Dirancang khusus untuk investor yang menginginkan ketenangan.
            </p>

            <div class="process-grid">
                <div class="process-step">
                    {{-- <span>01</span> --}}
                    <h4>Analisa & Simulasi</h4>
                    <p>
                        Kami menyusun simulasi ROI dan BEP
                        berdasarkan lokasi dan kapasitas kos.
                    </p>
                </div>

                <div class="process-step">
                    {{-- <span>02</span> --}}
                    <h4>Pembangunan</h4>
                    <p>
                        Desain dan pembangunan kos dilakukan
                        sesuai standar pasar premium.
                    </p>
                </div>

                <div class="process-step">
                    {{-- <span>03</span> --}}
                    <h4>Operasional</h4>
                    <p>
                        Pengelolaan harian, pemasaran, dan perawatan
                        dilakukan oleh tim profesional.
                    </p>
                </div>

                <div class="process-step">
                    {{-- <span>04</span> --}}
                    <h4>Pendapatan Pasif</h4>
                    <p>
                        Anda menerima laporan dan pendapatan
                        secara rutin tanpa repot mengelola.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section cta-section">
        <div class="container cta-box">
            <h2>
                Mulai Investasi yang Memberi Ketenangan
            </h2>
            <p>
                Konsultasikan rencana investasi kos Anda bersama tim Azzahra Property.
            </p>

            <a href="{{ url('/contact') }}" class="btn-primary">
                Konsultasi Gratis Sekarang
            </a>
        </div>
    </section>
@endsection
