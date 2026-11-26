<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Armada;

class ArmadaController extends Controller
{
    public function index()
    {
        $armadas = Armada::latest()->get();

        return view('admin.armada.index', compact('armadas'));
    }

    public function create()
    {
        return view('admin.armada.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kapal' => 'required|string|max:255',
            'jenis_kapal' => 'required|string|max:255',
            'kapasitas_penumpang' => 'required|integer|min:0',
            'kapasitas_kendaraan' => 'required|integer|min:0',
            'status' => 'required',
            'keterangan' => 'nullable|string',
        ]);

        Armada::create($data);

        return redirect()->route('admin.armada.index')
            ->with('success', 'Data armada berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $armada = Armada::findOrFail($id);

        return view('admin.armada.edit', compact('armada'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nama_kapal' => 'required|string|max:255',
            'jenis_kapal' => 'required|string|max:255',
            'kapasitas_penumpang' => 'required|integer|min:0',
            'kapasitas_kendaraan' => 'required|integer|min:0',
            'status' => 'required',
            'keterangan' => 'nullable|string',
        ]);

        $armada = Armada::findOrFail($id);
        $armada->update($data);

        return redirect()->route('admin.armada.index')
            ->with('success', 'Data armada berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $armada = Armada::findOrFail($id);
        $armada->delete();

        return redirect()->route('admin.armada.index')
            ->with('success', 'Data armada berhasil dihapus!');
    }
}
