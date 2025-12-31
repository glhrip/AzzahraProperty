<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Azzahra Property</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    @include('layouts.navbar')

    @yield('content')

    @include('layouts.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggle = document.getElementById('navToggle');
            const menu = document.getElementById('mobileMenu');

            if (!toggle || !menu) return;

            toggle.addEventListener('click', function() {
                menu.classList.toggle('active');
            });
        });

        function openWhatsApp(lokasi, modal, roi) {
            const phone = '6281234567890'; // GANTI nomor admin
            const text = `
                        Halo Azzahra Property,

                        Saya tertarik dengan proyek:
                        📍 Lokasi: ${lokasi}
                        💰 Modal: ${modal}
                        📈 ROI: ${roi}

                        Mohon info detail & simulasi lengkap.
                            `.trim();

            const url = `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
            window.open(url, '_blank');
        }
    </script>

    <!-- FLOATING WHATSAPP -->
    <a href="javascript:void(0)" class="wa-float" onclick="openWhatsAppGeneral()" aria-label="Chat WhatsApp">
        <img src="{{ asset('images/icons/whatsapp.svg') }}" alt="WhatsApp">
    </a>

    <script>
        function openWhatsAppGeneral() {
            const phone = '6281234567890'; // 🔴 GANTI NOMOR ADMIN

            const text = `
Halo Azzahra Property 👋

Saya tertarik untuk konsultasi investasi kos.
Mohon informasi paket yang tersedia dan simulasi ROI-nya.

Terima kasih.
    `.trim();

            const url = `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
            window.open(url, '_blank');
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navbar = document.querySelector('.navbar');

            window.addEventListener('scroll', function() {
                if (window.scrollY > 10) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        });
    </script>

</body>

</html>
