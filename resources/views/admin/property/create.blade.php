@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="container" style="max-width:700px">

            <h2>Tambah Property</h2>

            <form method="POST" action="{{ route('admin.property.store') }}" enctype="multipart/form-data">

                @csrf

                <input type="text" name="nama_property" placeholder="Nama Property" required>
                <input type="text" name="lokasi_property" placeholder="Lokasi" required>

                <select name="status" required>
                    <option value="">Pilih Paket</option>
                    <option>Paket A</option>
                    <option>Paket B</option>
                    <option>Paket C</option>
                </select>

                <select name="tipe_property" required>
                    <option>Kos 10-15 Kamar</option>
                    <option>Kos 20-25 Kamar</option>
                    <option>Kos 30+ Kamar</option>
                </select>

                <input type="number" name="jumlah_kamar" placeholder="Jumlah Kamar" required>
                <input type="number" name="harga_property" placeholder="Harga Property" required>
                <input type="number" name="harga_sewa" placeholder="Harga Sewa / Kamar" required>
                <input type="number" name="okupansi" value="90" placeholder="Okupansi (%)">

                <textarea name="deskripsi" placeholder="Deskripsi"></textarea>

                <label>Upload Gambar (bisa banyak)</label>
                <input type="file" name="images[]" multiple>

                <button class="btn-primary">
                    Simpan Property
                </button>
            </form>

        </div>
    </section>
@endsection
