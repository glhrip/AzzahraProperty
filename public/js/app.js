document.getElementById('waForm')?.addEventListener('submit', function (e) {
    e.preventDefault();

    const name = document.getElementById('name').value;
    const msg = document.getElementById('message').value;
    const admin = '628xxxxxxxxxx';

    const text = `Halo Azzahra Property%0A
Nama: ${name}%0A
Pesan: ${msg}`;

    window.open(`https://wa.me/${admin}?text=${text}`, '_blank');
});

function openWhatsApp(lokasi, modal, roi) {
    const admin = '628xxxxxxxxxx';
    const text = `
Halo Azzahra Property

Saya tertarik dengan proyek kos eksklusif:
Lokasi: ${lokasi}
Modal: ${modal}
ROI: ${roi}

Mohon info detail & feasibility study.
    `;
    window.open(`https://wa.me/${admin}?text=${encodeURIComponent(text)}`, '_blank');
}

document.addEventListener('DOMContentLoaded', function () {

    if (!window.simulationData) return;

    const hargaSlider = document.getElementById('hargaSlider');
    const okupansiSlider = document.getElementById('okupansiSlider');

    const hargaValue = document.getElementById('hargaValue');
    const okupansiValue = document.getElementById('okupansiValue');

    const profitBulanan = document.getElementById('profitBulanan');
    const roiValue = document.getElementById('roiValue');
    const bepValue = document.getElementById('bepValue');

    function formatRp(num) {
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    function calculate() {
        const harga = parseInt(hargaSlider.value);
        const okupansi = parseInt(okupansiSlider.value) / 100;

        const kamar = simulationData.kamar;
        const modal = simulationData.modal;

        const income = kamar * harga * okupansi;
        const biaya = income * 0.3;
        const profit = income - biaya;

        const roi = (profit * 12 / modal) * 100;
        const bep = modal / (profit * 12);

        hargaValue.innerText = formatRp(harga);
        okupansiValue.innerText = okupansi * 100 + '%';

        profitBulanan.innerText = formatRp(Math.round(profit));
        roiValue.innerText = roi.toFixed(1) + '% / tahun';
        bepValue.innerText = bep.toFixed(1) + ' tahun';
    }

    hargaSlider.addEventListener('input', calculate);
    okupansiSlider.addEventListener('input', calculate);

    calculate();
});
