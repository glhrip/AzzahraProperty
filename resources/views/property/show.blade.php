@extends('layouts.app')

@section('content')
    <section class="section" style="padding: 70px 20px">
        <div class="container">

            @php
                // ======================
                // DATA DARI DATABASE
                // ======================
                $modal = $property->harga_property;
                $kamar = $property->jumlah_kamar;
                $hargaKamar = $property->harga_sewa;
                $okupansi = $property->okupansi / 100;

                // ======================
                // HITUNGAN DASAR
                // ======================
                $incomeBulanan = $kamar * $hargaKamar * $okupansi;
                $biayaOperasional = $incomeBulanan * 0.3;
                $profitBersih = $incomeBulanan - $biayaOperasional;

                $roi = (($profitBersih * 12) / $modal) * 100;
                $bep = $modal / ($profitBersih * 12);
            @endphp

            <!-- HEADER -->
            <div class="project-header">
                <h1>{{ $property->nama_property }}</h1>
                <p class="text-muted">{{ $property->lokasi_property }}</p>
            </div>

            <!-- GALLERY -->
            <div class="project-gallery">
                @forelse ($property->images as $img)
                    <img src="{{ asset('storage/' . $img->image_path) }}" alt="Foto Properti">
                @empty
                    <img src="{{ asset('images/no-image.png') }}" alt="No Image">
                @endforelse
            </div>

            <!-- SUMMARY -->
            <div class="summary-grid">
                <div class="summary-box">
                    <span>Modal Investasi</span>
                    <h3>Rp {{ number_format($modal / 1_000_000_000, 1) }} M</h3>
                </div>
                <div class="summary-box">
                    <span>Jumlah Kamar</span>
                    <h3>{{ $kamar }} Unit</h3>
                </div>
                <div class="summary-box">
                    <span>Income Bersih / Bulan</span>
                    <h3>Rp {{ number_format($profitBersih / 1_000_000, 1) }} jt</h3>
                </div>
                <div class="summary-box highlight">
                    <span>ROI Tahunan</span>
                    <h3>{{ number_format($roi, 1) }}%</h3>
                </div>
            </div>

            <!-- ANALISIS -->
            <div class="analysis-grid">
                <div class="analysis-card">
                    <h3>Analisa Investasi</h3>
                    <ul>
                        <li>Harga sewa / kamar: Rp {{ number_format($hargaKamar) }}</li>
                        <li>Okupansi rata-rata: {{ $property->okupansi }}%</li>
                        <li>Biaya operasional: ±30%</li>
                        <li>BEP tercapai dalam: {{ number_format($bep, 1) }} tahun</li>
                    </ul>
                </div>

                <div class="analysis-card">
                    <h3>Keunggulan Proyek</h3>
                    <ul>
                        <li>Lokasi strategis dekat kampus</li>
                        <li>Permintaan kos stabil</li>
                        <li>Aset fisik bernilai naik</li>
                        <li>Dikelola profesional</li>
                    </ul>
                </div>
            </div>

            <!-- ROI SIMULATOR -->
            <div class="roi-simulator">
                <h2>Simulasi ROI Interaktif</h2>
                <p class="text-muted">Sesuaikan harga sewa & okupansi</p>

                <div class="sim-grid">
                    <div class="sim-control">
                        <label>Harga Sewa / Kamar</label>
                        <input type="range" min="800000" max="2500000" step="50000" value="{{ $hargaKamar }}"
                            id="hargaSlider">
                        <span id="hargaValue"></span>
                    </div>

                    <div class="sim-control">
                        <label>Okupansi (%)</label>
                        <input type="range" min="60" max="100" step="5"
                            value="{{ $property->okupansi }}" id="okupansiSlider">
                        <span id="okupansiValue"></span>
                    </div>
                </div>

                <div class="sim-result">
                    <div>
                        <span>Income Bersih / Bulan</span>
                        <strong id="profitBulanan"></strong>
                    </div>
                    <div>
                        <span>ROI Tahunan</span>
                        <strong id="roiValue"></strong>
                    </div>
                    <div>
                        <span>BEP</span>
                        <strong id="bepValue"></strong>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="cta-box">
                <h2>Konsultasi Proyek Ini</h2>
                <p>Dapatkan simulasi resmi & feasibility study</p>

                <a href="javascript:void(0)" class="btn-primary"
                    onclick="openWhatsApp(
                    '{{ $property->nama_property }}',
                    'Rp {{ number_format($modal, 0, ',', '.') }}',
                    '{{ number_format($roi, 1) }}%'
               )">
                    Konsultasi via WhatsApp
                </a>
            </div>

        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const hargaSlider = document.getElementById('hargaSlider');
            const okupansiSlider = document.getElementById('okupansiSlider');

            const hargaValue = document.getElementById('hargaValue');
            const okupansiValue = document.getElementById('okupansiValue');
            const profitBulanan = document.getElementById('profitBulanan');
            const roiValue = document.getElementById('roiValue');
            const bepValue = document.getElementById('bepValue');

            const modal = {{ $modal }};
            const kamar = {{ $kamar }};

            const formatRp = n => 'Rp ' + n.toLocaleString('id-ID');

            function calculate() {
                const harga = parseInt(hargaSlider.value);
                const okupansi = parseInt(okupansiSlider.value) / 100;

                const income = kamar * harga * okupansi;
                const profit = income * 0.7;

                const roi = (profit * 12 / modal) * 100;
                const bep = modal / (profit * 12);

                hargaValue.innerText = formatRp(harga);
                okupansiValue.innerText = Math.round(okupansi * 100) + '%';
                profitBulanan.innerText = formatRp(Math.round(profit));
                roiValue.innerText = roi.toFixed(1) + '%';
                bepValue.innerText = bep.toFixed(1) + ' Tahun';
            }

            hargaSlider.addEventListener('input', calculate);
            okupansiSlider.addEventListener('input', calculate);
            calculate();
        });
    </script>
@endsection
