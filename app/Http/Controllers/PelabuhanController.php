<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelabuhan;
use App\Models\Wilayah;

class PelabuhanController extends Controller
{
    public function index()
    {
        $pelabahans = Pelabuhan::with('wilayah')->latest()->get();
        return view('admin.pelabuhan.index', compact('pelabahans'));
    }

    public function create()
    {
        $wilayahs = Wilayah::where('status', 'Aktif')->orderBy('nama_wilayah')->get();
        return view('admin.pelabuhan.create', compact('wilayahs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'wilayah_id' => 'required|exists:wilayahs,id',
            'nama_pelabuhan' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Aktif,Perbaikan,Nonaktif',
        ]);

        Pelabuhan::create($data);

        return redirect()->route('admin.pelabuhan.index')
            ->with('success', 'Data pelabuhan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pelabuhan = Pelabuhan::findOrFail($id);
        $wilayahs = Wilayah::where('status', 'Aktif')->orderBy('nama_wilayah')->get();

        return view('admin.pelabuhan.edit', compact('pelabuhan', 'wilayahs'));
    }

    public function update(Request $request, $id)
    {
        $pelabuhan = Pelabuhan::findOrFail($id);

        $data = $request->validate([
            'wilayah_id' => 'required|exists:wilayahs,id',
            'nama_pelabuhan' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Aktif,Perbaikan,Nonaktif',
        ]);

        $pelabuhan->update($data);

        return redirect()->route('admin.pelabuhan.index')
            ->with('success', 'Data pelabuhan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pelabuhan = Pelabuhan::findOrFail($id);

        $terkaitLintasan = $pelabuhan->lintasanAsal()->count() + $pelabuhan->lintasanTujuan()->count();

        if ($terkaitLintasan > 0) {
            return redirect()->route('admin.pelabuhan.index')
                ->with('error', 'Pelabuhan tidak dapat dihapus karena masih terhubung dengan ' . $terkaitLintasan . ' lintasan aktif.');
        }

        $pelabuhan->delete();

        return redirect()->route('admin.pelabuhan.index')
            ->with('success', 'Data pelabuhan berhasil dihapus!');
    }
}
