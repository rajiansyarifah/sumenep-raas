<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lintasan;
use App\Models\Pelabuhan;
use App\Models\Armada;

class LintasanController extends Controller
{
    public function index()
    {
        $lintasans = Lintasan::with(['pelabuhanAsal.wilayah', 'pelabuhanTujuan.wilayah', 'armadas'])->latest()->get();
        return view('admin.lintasan.index', compact('lintasans'));
    }

    public function create()
    {
        $pelabahans = Pelabuhan::with('wilayah')->where('status', '!=', 'Nonaktif')->orderBy('nama_pelabuhan')->get();
        $armadas = Armada::orderBy('nama_kapal')->get();

        return view('admin.lintasan.create', compact('pelabahans', 'armadas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelabuhan_asal_id' => 'required|exists:pelabahans,id|different:pelabuhan_tujuan_id',
            'pelabuhan_tujuan_id' => 'required|exists:pelabahans,id',
            'nama_lintasan' => 'nullable|string|max:255',
            'estimasi_waktu' => 'nullable|string|max:100',
            'jarak' => 'nullable|string|max:100',
            'status' => 'required|in:Aktif,Ditutup Sementara,Beroperasi Terbatas',
            'keterangan' => 'nullable|string',
            'armada_ids' => 'nullable|array',
            'armada_ids.*' => 'exists:armadas,id',
        ]);

        if (empty($data['nama_lintasan'])) {
            $asal = Pelabuhan::find($data['pelabuhan_asal_id']);
            $tujuan = Pelabuhan::find($data['pelabuhan_tujuan_id']);
            $data['nama_lintasan'] = "{$asal->nama_pelabuhan} - {$tujuan->nama_pelabuhan}";
        }

        $lintasan = Lintasan::create($data);

        if ($request->has('armada_ids')) {
            $lintasan->armadas()->sync($request->armada_ids);
        }

        return redirect()->route('admin.lintasan.index')
            ->with('success', 'Data lintasan rute berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $lintasan = Lintasan::with('armadas')->findOrFail($id);
        $pelabahans = Pelabuhan::with('wilayah')->orderBy('nama_pelabuhan')->get();
        $armadas = Armada::orderBy('nama_kapal')->get();

        return view('admin.lintasan.edit', compact('lintasan', 'pelabahans', 'armadas'));
    }

    public function update(Request $request, $id)
    {
        $lintasan = Lintasan::findOrFail($id);

        $data = $request->validate([
            'pelabuhan_asal_id' => 'required|exists:pelabahans,id|different:pelabuhan_tujuan_id',
            'pelabuhan_tujuan_id' => 'required|exists:pelabahans,id',
            'nama_lintasan' => 'nullable|string|max:255',
            'estimasi_waktu' => 'nullable|string|max:100',
            'jarak' => 'nullable|string|max:100',
            'status' => 'required|in:Aktif,Ditutup Sementara,Beroperasi Terbatas',
            'keterangan' => 'nullable|string',
            'armada_ids' => 'nullable|array',
            'armada_ids.*' => 'exists:armadas,id',
        ]);

        if (empty($data['nama_lintasan'])) {
            $asal = Pelabuhan::find($data['pelabuhan_asal_id']);
            $tujuan = Pelabuhan::find($data['pelabuhan_tujuan_id']);
            $data['nama_lintasan'] = "{$asal->nama_pelabuhan} - {$tujuan->nama_pelabuhan}";
        }

        $lintasan->update($data);

        $lintasan->armadas()->sync($request->armada_ids ?? []);

        return redirect()->route('admin.lintasan.index')
            ->with('success', 'Data lintasan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $lintasan = Lintasan::findOrFail($id);

        if ($lintasan->jadwals()->count() > 0) {
            return redirect()->route('admin.lintasan.index')
                ->with('error', 'Lintasan tidak dapat dihapus karena memiliki jadwal keberangkatan aktif.');
        }

        $lintasan->armadas()->detach();
        $lintasan->delete();

        return redirect()->route('admin.lintasan.index')
            ->with('success', 'Data lintasan berhasil dihapus!');
    }
}
