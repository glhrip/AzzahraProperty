<footer class="footer">
    <div class="container">

        <div class="footer-grid">

            <!-- BRAND -->
            <div class="footer-brand">
                <h3>Azzahra<span>Property</span></h3>
                <p>
                    Mitra solusi investasi kos eksklusif
                    untuk pendapatan pasif jangka panjang
                    yang stabil dan terukur.
                </p>
            </div>

            <!-- MENU -->
            <div class="footer-links">
                <h6>Menu</h6>
                <ul>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/property') }}">Paket Investasi</a></li>
                    <li><a href="{{ url('/service') }}">Layanan</a></li>
                    <li><a href="{{ url('/about') }}">Tentang Kami</a></li>
                    <li><a href="{{ url('/contact') }}">Kontak</a></li>
                </ul>
            </div>

            <!-- CONTACT -->
            <div class="footer-contact">
                <h6>Kontak</h6>
                <p>
                    📍 Yogyakarta & Kota Pelajar Jawa<br>
                    📞 WhatsApp: 08xxxxxxxxxx<br>
                    ✉️ Email: info@azzahraproperty.id
                </p>
            </div>

        </div>

        <!-- COPYRIGHT -->
        <div class="footer-bottom">
            © {{ date('Y') }} Azzahra Property. All rights reserved.
        </div>

    </div>
</footer>
