<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::orderBy('id_product', 'desc')->paginate(9);

        return view('property.index', compact('properties'));
    }

    public function show($id)
    {
        $property = Property::with('images')->findOrFail($id);

        return view('property.show', compact('property'));
    }

    /* =========================
    ADMIN
    ========================= */

    public function adminIndex()
    {
        $properties = Property::with('images')
            ->orderBy('id_product', 'desc')
            ->get();

        return view('admin.property.index', compact('properties'));
    }

    public function create()
    {
        return view('admin.property.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_property'   => 'required',
            'lokasi_property' => 'required',
            'status'          => 'required',
            'tipe_property'   => 'required',
            'jumlah_kamar'    => 'required|integer',
            'harga_property'  => 'required|numeric',
            'harga_sewa'      => 'required|numeric',
            'okupansi'        => 'required|integer',
            'images.*'        => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        /* SIMPAN PROPERTY */
        $property = Property::create([
            'nama_property'   => $request->nama_property,
            'lokasi_property' => $request->lokasi_property,
            'status'          => $request->status,
            'tipe_property'   => $request->tipe_property,
            'jumlah_kamar'    => $request->jumlah_kamar,
            'harga_property'  => $request->harga_property,
            'harga_sewa'      => $request->harga_sewa,
            'okupansi'        => $request->okupansi,
            'deskripsi'       => $request->deskripsi,
        ]);

        /* SIMPAN BANYAK GAMBAR */
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');

                PropertyImage::create([
                    'id_property' => $property->id_product,
                    'image_path'  => $path
                ]);
            }
        }

        return redirect()
            ->route('admin.property.index')
            ->with('success', 'Property berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        // VALIDASI
        $request->validate([
            'nama_property'   => 'required|string|max:255',
            'lokasi_property' => 'required|string|max:255',
            'status'          => 'required|string',
            'tipe_property'   => 'required|string',
            'jumlah_kamar'    => 'required|integer',
            'harga_property'  => 'required|numeric',
            'harga_sewa'      => 'required|numeric',
            'okupansi'        => 'required|integer',
            'deskripsi'       => 'nullable|string',
            'images.*'        => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // UPDATE DATA PROPERTY (AMAN & EKSPLISIT)
        $property->update([
            'nama_property'   => $request->nama_property,
            'lokasi_property' => $request->lokasi_property,
            'status'          => $request->status,
            'tipe_property'   => $request->tipe_property,
            'jumlah_kamar'    => $request->jumlah_kamar,
            'harga_property'  => $request->harga_property,
            'harga_sewa'      => $request->harga_sewa,
            'okupansi'        => $request->okupansi,
            'deskripsi'       => $request->deskripsi ?? $property->deskripsi,
        ]);

        // TAMBAH GAMBAR BARU (JIKA ADA)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $path = $img->store('properties', 'public');

                PropertyImage::create([
                    'id_property' => $property->id_product,
                    'image_path'  => $path,
                ]);
            }
        }

        return redirect()
            ->route('admin.property.index')
            ->with('success', 'Property berhasil diperbarui');
    }

    public function destroy($id)
    {
        $property = Property::with('images')->findOrFail($id);

        foreach ($property->images as $img) {
            if (Storage::disk('public')->exists($img->image_path)) {
                Storage::disk('public')->delete($img->image_path);
            }
        }

        $property->images()->delete();
        $property->delete();

        return back()->with('success', 'Property berhasil dihapus');
    }

}
