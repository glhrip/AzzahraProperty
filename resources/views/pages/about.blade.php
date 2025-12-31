@extends('layouts.app')

@section('content')
    <!-- HERO ABOUT -->
    <section class="about-hero">
        <div class="container about-hero-inner">
            <span class="about-badge">Tentang Azzahra Property</span>
            <h1>
                Investasi Properti Kos<br>
                <span>Aman · Terukur · Berkelanjutan</span>
            </h1>
            <p>
                Kami membantu investor membangun aset kos eksklusif
                dengan pendapatan pasif stabil untuk masa depan yang tenang.
            </p>
        </div>
    </section>

    <!-- ABOUT INTRO -->
    <section class="section">
        <div class="container about-intro-grid">

            <div class="about-intro-text">
                <h2>Siapa Kami?</h2>
                <p>
                    <strong>Azzahra Property</strong> adalah mitra pendamping
                    investasi properti kos yang berfokus pada kota-kota pelajar
                    strategis di Pulau Jawa.
                </p>
                <p>
                    Kami hadir khusus untuk investor yang menginginkan
                    <strong>pendapatan pasif bulanan yang stabil</strong>
                    tanpa harus terlibat langsung dalam pengelolaan operasional.
                </p>
            </div>

            <div class="about-intro-points">
                <div class="point-card">
                    <h4>🏠 Fokus Kos Eksklusif</h4>
                    <p>Properti dirancang khusus untuk pasar premium & stabil.</p>
                </div>
                <div class="point-card">
                    <h4>📊 ROI Transparan</h4>
                    <p>Simulasi ROI, BEP, dan cashflow sejak awal.</p>
                </div>
                <div class="point-card">
                    <h4>🤝 End-to-End Service</h4>
                    <p>Dari lahan, bangun, hingga operasional.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- VISION & MISSION -->
    <section class="section section-soft">
        <div class="container vm-grid">

            <div class="vm-card highlight">
                <span>Visi</span>
                <h3>
                    Menjadi mitra investasi kos
                    paling terpercaya di Indonesia.
                </h3>
            </div>

            <div class="vm-card">
                <span>Misi</span>
                <ul>
                    <li>Menyediakan aset properti yang aman & bernilai</li>
                    <li>Menyederhanakan investasi properti</li>
                    <li>Menghadirkan pendapatan pasif berkelanjutan</li>
                    <li>Memberikan laporan & manajemen profesional</li>
                </ul>
            </div>

        </div>
    </section>

    <!-- CTA -->
    <section class="section" style="padding-bottom: 30px">
        <div class="container">
            <div class="about-cta-box">
                <h2>
                    Investasi Properti Tidak Harus Rumit
                </h2>
                <p>
                    Konsultasikan rencana investasi kos Anda
                    bersama tim Azzahra Property.
                </p>
                <a href="{{ url('/contact') }}" class="btn-primary">
                    Konsultasi Gratis
                </a>
            </div>
        </div>
    </section>
@endsection
