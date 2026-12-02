<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wilayah;
use Illuminate\Support\Str;

class WilayahController extends Controller
{
    public function index()
    {
        $wilayahs = Wilayah::withCount('pelabahans')->latest()->get();
        return view('admin.wilayah.index', compact('wilayahs'));
    }

    public function create()
    {
        return view('admin.wilayah.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_wilayah' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $data['slug'] = Str::slug($data['nama_wilayah']);

        // Pastikan slug unik
        $baseSlug = $data['slug'];
        $count = 1;
        while (Wilayah::where('slug', $data['slug'])->exists()) {
            $data['slug'] = "{$baseSlug}-{$count}";
            $count++;
        }

        Wilayah::create($data);

        return redirect()->route('admin.wilayah.index')
            ->with('success', 'Data wilayah/pulau berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $wilayah = Wilayah::findOrFail($id);
        return view('admin.wilayah.edit', compact('wilayah'));
    }

    public function update(Request $request, $id)
    {
        $wilayah = Wilayah::findOrFail($id);

        $data = $request->validate([
            'nama_wilayah' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        if ($data['nama_wilayah'] !== $wilayah->nama_wilayah) {
            $data['slug'] = Str::slug($data['nama_wilayah']);
        }

        $wilayah->update($data);

        return redirect()->route('admin.wilayah.index')
            ->with('success', 'Data wilayah/pulau berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $wilayah = Wilayah::withCount('pelabahans')->findOrFail($id);

        if ($wilayah->pelabahans_count > 0) {
            return redirect()->route('admin.wilayah.index')
                ->with('error', 'Wilayah "' . $wilayah->nama_wilayah . '" tidak dapat dihapus karena masih memiliki ' . $wilayah->pelabahans_count . ' pelabuhan aktif.');
        }

        $wilayah->delete();

        return redirect()->route('admin.wilayah.index')
            ->with('success', 'Data wilayah/pulau berhasil dihapus!');
    }
}
