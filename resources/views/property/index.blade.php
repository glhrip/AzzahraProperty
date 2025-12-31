@extends('layouts.app')

@section('content')
    <!-- HEADER -->
    <section class="section">
        <div class="container listing-header">
            <h1 class="section-title">
                Paket Investasi Kos Eksklusif
            </h1>
            <p class="section-subtitle">
                Pilihan proyek kos dengan potensi pendapatan pasif stabil
                dan perhitungan ROI transparan.
            </p>
        </div>
    </section>

    <!-- FILTER (OPSIONAL, SIAP DIPAKAI NANTI) -->
    <section class="section">
        <div class="container">
            <div class="filter-box mb-10">
                <select disabled>
                    <option>Semua Paket</option>
                </select>
                <select disabled>
                    <option>Semua Lokasi</option>
                </select>
                <select disabled>
                    <option>ROI Tertinggi</option>
                </select>
            </div>
        </div>
    </section>

    <!-- LISTING -->
    <section class="section">
        <div class="container">
            <div class="grid-3">

                @forelse ($properties as $property)
                    <div class="investment-card">

                        <!-- IMAGE -->
                        <div class="investment-img">
                            @if ($property->images && $property->images->count() > 0)
                                <img src="{{ asset('storage/' . $property->images->first()->image_path) }}"
                                    alt="{{ $property->nama_property }}">
                            @else
                                <img src="{{ asset('images/no-image.png') }}" alt="No Image">
                            @endif

                            <span class="badge">{{ $property->status }}</span>
                        </div>

                        <!-- BODY -->
                        <div class="investment-body">
                            <h3>{{ $property->nama_property }}</h3>
                            <p class="text-muted">{{ $property->lokasi_property }}</p>

                            <ul class="investment-spec">
                                <li>🏠 {{ $property->jumlah_kamar }} Kamar</li>
                                <li>
                                    💰 Modal:
                                    <strong>
                                        Rp {{ number_format($property->harga_property, 0, ',', '.') }}
                                    </strong>
                                </li>
                                <li>
                                    📈 Income Bersih:
                                    <strong>
                                        Rp {{ number_format($property->profit_bulanan, 0, ',', '.') }}
                                        / bulan
                                    </strong>
                                </li>
                                <li>
                                    🔁 ROI Tahunan:
                                    <strong>
                                        {{ number_format($property->roi_tahunan, 1) }}%
                                    </strong>
                                </li>
                            </ul>

                            <a href="{{ route('property.show', $property->id_product) }}" class="btn-outline">
                                Lihat Detail Proyek
                            </a>
                        </div>

                    </div>
                @empty
                    <p>Tidak ada paket investasi tersedia.</p>
                @endforelse

            </div>

            <!-- PAGINATION -->
            <div class="mt-4">
                {{ $properties->links() }}
            </div>
        </div>
    </section>
@endsection
