<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Armada;
use App\Models\Lintasan;

class ArmadaController extends Controller
{
    public function index()
    {
        $armadas = Armada::with('lintasans')->latest()->get();

        return view('admin.armada.index', compact('armadas'));
    }

    public function create()
    {
        $lintasans = Lintasan::orderBy('nama_lintasan')->get();
        return view('admin.armada.create', compact('lintasans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kapal' => 'required|string|max:255',
            'jenis_kapal' => 'required|string|max:255',
            'operator_pemilik' => 'nullable|string|max:255',
            'kapasitas_penumpang' => 'required|integer|min:0',
            'kapasitas_kendaraan' => 'required|integer|min:0',
            'status' => 'required|in:Beroperasi,Tidak Beroperasi,Dalam Perbaikan,Jadwal Berubah',
            'keterangan' => 'nullable|string',
            'lintasan_ids' => 'nullable|array',
            'lintasan_ids.*' => 'exists:lintasans,id',
        ]);

        $armada = Armada::create($data);

        if ($request->has('lintasan_ids')) {
            $armada->lintasans()->sync($request->lintasan_ids);
        }

        return redirect()->route('admin.armada.index')
            ->with('success', 'Data armada kapal berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $armada = Armada::with('lintasans')->findOrFail($id);
        $lintasans = Lintasan::orderBy('nama_lintasan')->get();

        return view('admin.armada.edit', compact('armada', 'lintasans'));
    }

    public function update(Request $request, $id)
    {
        $armada = Armada::findOrFail($id);

        $data = $request->validate([
            'nama_kapal' => 'required|string|max:255',
            'jenis_kapal' => 'required|string|max:255',
            'operator_pemilik' => 'nullable|string|max:255',
            'kapasitas_penumpang' => 'required|integer|min:0',
            'kapasitas_kendaraan' => 'required|integer|min:0',
            'status' => 'required|in:Beroperasi,Tidak Beroperasi,Dalam Perbaikan,Jadwal Berubah',
            'keterangan' => 'nullable|string',
            'lintasan_ids' => 'nullable|array',
            'lintasan_ids.*' => 'exists:lintasans,id',
        ]);

        $armada->update($data);

        $armada->lintasans()->sync($request->lintasan_ids ?? []);

        return redirect()->route('admin.armada.index')
            ->with('success', 'Data armada kapal berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $armada = Armada::findOrFail($id);

        if ($armada->jadwals()->count() > 0) {
            return redirect()->route('admin.armada.index')
                ->with('error', 'Armada tidak dapat dihapus karena masih tercatat dalam jadwal pelayaran.');
        }

        $armada->lintasans()->detach();
        $armada->delete();

        return redirect()->route('admin.armada.index')
            ->with('success', 'Data armada berhasil dihapus!');
    }
}
