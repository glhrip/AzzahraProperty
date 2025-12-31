@extends('admin.app')
@section('title', 'Manajemen Property')

@section('content')
    @if (session('success'))
        <div class="auth-success">{{ session('success') }}</div>
    @endif

    <button class="btn-primary" style="margin-bottom: 20px" onclick="openCreate()">➕ Tambah Property</button>

    <div class="card">
        <table width="100%" cellpadding="12">
            <thead>
                <tr>
                    {{-- <th>Foto</th> --}}
                    <th>Nama</th>
                    <th>Lokasi</th>
                    <th>Paket</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

                {{-- MODAL CREATE --}}
                <div id="createModal" class="modal-overlay">
                    <div class="modal-box">

                        <div class="modal-header">
                            <h3>Tambah Property</h3>
                            <button type="button" onclick="closeCreate()">✕</button>
                        </div>

                        <form action="{{ route('admin.property.store') }}" method="POST" enctype="multipart/form-data">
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
                            <input type="number" name="okupansi" value="90" required>

                            <textarea name="deskripsi" placeholder="Deskripsi"></textarea>

                            <input type="file" name="images[]" multiple>

                            <button class="btn-primary" style="width:100%">Simpan</button>
                        </form>

                    </div>
                </div>

                @foreach ($properties as $p)
                    <tr>
                        {{-- <td>
                            @if ($p->images->first())
                                <img src="{{ asset('storage/' . $p->images->first()->image_path) }}" width="60"
                                    style="border-radius:8px;">
                            @else
                                -
                            @endif
                        </td> --}}
                        <td>{{ $p->nama_property }}</td>
                        <td>{{ $p->lokasi_property }}</td>
                        <td>{{ $p->status }}</td>
                        <td>Rp {{ number_format($p->harga_property, 0, ',', '.') }}</td>
                        <td>
                            <button class="btn-icon btn-eye" onclick="openDetail({{ $p->id_product }})">👁</button>

                            <button class="btn-icon btn-edit" onclick="openEdit({{ $p->id_product }})">✏️</button>

                            <form action="{{ route('admin.property.destroy', $p->id_product) }}" method="POST"
                                style="display:inline" onsubmit="return confirm('Hapus property ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-icon btn-delete">🗑️</button>
                            </form>
                        </td>
                    </tr>

                    {{-- MODAL EDIT --}}
                    <div id="edit{{ $p->id_product }}" class="modal-overlay">
                        <div class="modal-box">
                            <h3>Edit Property</h3>

                            <form method="POST" action="{{ route('admin.property.update', $p->id_product) }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <input name="nama_property" value="{{ $p->nama_property }}" required>
                                <input name="lokasi_property" value="{{ $p->lokasi_property }}" required>

                                <select name="status" required>
                                    <option {{ $p->status == 'Paket A' ? 'selected' : '' }}>Paket A</option>
                                    <option {{ $p->status == 'Paket B' ? 'selected' : '' }}>Paket B</option>
                                    <option {{ $p->status == 'Paket C' ? 'selected' : '' }}>Paket C</option>
                                </select>

                                <select name="tipe_property" required>
                                    <option {{ $p->tipe_property == 'Kos 10-15 Kamar' ? 'selected' : '' }}>Kos 10-15 Kamar
                                    </option>
                                    <option {{ $p->tipe_property == 'Kos 20-25 Kamar' ? 'selected' : '' }}>Kos 20-25 Kamar
                                    </option>
                                    <option {{ $p->tipe_property == 'Kos 30+ Kamar' ? 'selected' : '' }}>Kos 30+ Kamar
                                    </option>
                                </select>

                                <input name="jumlah_kamar" value="{{ $p->jumlah_kamar }}" required>
                                <input name="harga_property" value="{{ $p->harga_property }}" required>
                                <input name="harga_sewa" value="{{ $p->harga_sewa }}" required>
                                <input name="okupansi" value="{{ $p->okupansi }}" required>
                                <textarea name="deskripsi" placeholder="Deskripsi property">{{ $p->deskripsi }}</textarea>

                                <input type="file" name="images[]" multiple>

                                <button class="btn-primary">Update</button>
                                <button type="button" onclick="closeEdit({{ $p->id_product }})">Batal</button>
                            </form>
                        </div>
                    </div>

                    {{-- MODAL DETAIL --}}
                    <div id="detail{{ $p->id_product }}" class="modal-overlay">
                        <div class="modal-box detail">

                            <div class="modal-header">
                                <h3>Detail Property</h3>
                                <button class="modal-close" onclick="closeDetail({{ $p->id_product }})">✕</button>
                            </div>

                            <div class="detail-grid">

                                {{-- INFO --}}
                                <div class="detail-section">
                                    <h4>Nama Property</h4>
                                    <p>{{ $p->nama_property }}</p>

                                    <h4>Lokasi</h4>
                                    <p>{{ $p->lokasi_property }}</p>

                                    <h4>Paket</h4>
                                    <span class="detail-badge">{{ $p->status }}</span>

                                    <h4 style="margin-top:16px">Tipe Property</h4>
                                    <p>{{ $p->tipe_property }}</p>

                                    <h4>Jumlah Kamar</h4>
                                    <p>{{ $p->jumlah_kamar }} Unit</p>

                                    <h4>Harga Property</h4>
                                    <p class="detail-price">
                                        Rp {{ number_format($p->harga_property, 0, ',', '.') }}
                                    </p>

                                    <h4>Harga Sewa / Kamar</h4>
                                    <p>Rp {{ number_format($p->harga_sewa, 0, ',', '.') }}</p>

                                    <h4>Okupansi</h4>
                                    <p>{{ $p->okupansi }}%</p>

                                    <h4>Deskripsi</h4>
                                    <p>{{ $p->deskripsi ?: '-' }}</p>
                                </div>

                                {{-- GALERI --}}
                                <div class="detail-section">
                                    <h4>Galeri Foto</h4>

                                    <div class="gallery-preview">
                                        @forelse ($p->images as $img)
                                            <img src="{{ asset('storage/' . $img->image_path) }}">
                                        @empty
                                            <p style="color:#94a3b8">Belum ada gambar</p>
                                        @endforelse
                                    </div>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button class="btn-primary" onclick="closeDetail({{ $p->id_product }})">
                                    Tutup
                                </button>
                            </div>

                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        function openEdit(id) {
            document.getElementById('edit' + id).style.display = 'flex';
        }

        function closeEdit(id) {
            document.getElementById('edit' + id).style.display = 'none';
        }

        function openCreate() {
            document.getElementById('createModal').style.display = 'flex';
        }

        function closeCreate() {
            document.getElementById('createModal').style.display = 'none';
        }

        function openDetail(id) {
            document.getElementById('detail' + id).style.display = 'flex';
        }

        function closeDetail(id) {
            document.getElementById('detail' + id).style.display = 'none';
        }
    </script>

@endsection
