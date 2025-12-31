@extends('layouts.app')

@section('content')
    <section class="section contact-section" style="padding: 70px 30px">
        <div class="container">

            <!-- HEADER -->
            <div class="contact-header">
                <h2>Konsultasi Investasi</h2>
                <p class="text-muted">
                    Sampaikan kebutuhan Anda, tim kami akan membantu
                    memberikan simulasi investasi terbaik.
                </p>
            </div>

            <!-- FORM -->
            <div class="contact-card" style="padding-bottom: 30px">
                <form id="waForm" class="contact-form">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" id="name" placeholder="Contoh: Budi Santoso" required>
                    </div>

                    <div class="form-group">
                        <label>Perkiraan Budget</label>
                        <input type="text" id="budget" placeholder="Contoh: 1 – 5 Miliar">
                    </div>

                    <div class="form-group">
                        <label>Kota Target & Pertanyaan</label>
                        <textarea id="message" rows="4" placeholder="Contoh: Yogyakarta, ingin ROI stabil untuk pensiun"></textarea>
                    </div>

                    <button type="submit" class="btn-primary btn-full">
                        Hubungi via WhatsApp
                    </button>

                </form>
            </div>

        </div>
    </section>

    <script>
        document.getElementById('waForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const name = document.getElementById('name').value;
            const budget = document.getElementById('budget').value;
            const message = document.getElementById('message').value;

            const phone = '6281234567890'; // 🔴 GANTI NOMOR ADMIN

            const text = `
Halo Azzahra Property 👋

Nama: ${name}
Budget: ${budget}
Kebutuhan:
${message}

Mohon info paket investasi yang sesuai.
    `.trim();

            const url = `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
            window.open(url, '_blank');
        });
    </script>
@endsection
