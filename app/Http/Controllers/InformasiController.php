<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Informasi;
use Illuminate\Support\Facades\Storage;

class InformasiController extends Controller
{
    // MENAMPILKAN INFORMASI DI DASHBOARD ADMIN
    public function index()
    {
        $informasis = Informasi::latest()->get();

        return view('admin.informasi.index', compact('informasis'));
    }

    // FORM TAMBAH INFORMASI
    public function create()
    {
        return view('admin.informasi.create');
    }

    // MENYIMPAN INFORMASI BARU
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('informasi', 'public');
        }

        Informasi::create($data);

        return redirect()->route('admin.informasi.index')
            ->with('success', 'Informasi berhasil ditambahkan!');
    }

    // FORM EDIT INFORMASI
    public function edit($id)
    {
        $informasi = Informasi::findOrFail($id);

        return view('admin.informasi.edit', compact('informasi'));
    }

    // MEMPERBARUI INFORMASI
    public function update(Request $request, $id)
    {
        $informasi = Informasi::findOrFail($id);

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($informasi->gambar) {
                Storage::disk('public')->delete($informasi->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('informasi', 'public');
        }

        $informasi->update($data);

        return redirect()->route('admin.informasi.index')
            ->with('success', 'Informasi berhasil diperbarui!');
    }

    // MENGHAPUS INFORMASI
    public function destroy($id)
    {
        $informasi = Informasi::findOrFail($id);

        if ($informasi->gambar) {
            Storage::disk('public')->delete($informasi->gambar);
        }

        $informasi->delete();

        return redirect()->route('admin.informasi.index')
            ->with('success', 'Informasi berhasil dihapus!');
    }

    // MENAMPILKAN INFORMASI DI HALAMAN PUBLIK
    public function publik()
    {
        $informasis = Informasi::latest()->get();

        return view('informasi', compact('informasis'));
    }
}
