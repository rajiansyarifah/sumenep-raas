<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalKapal;
use App\Models\Armada;
use App\Models\Lintasan;

class JadwalKapalController extends Controller
{
    public function index()
    {
        $jadwals = JadwalKapal::with(['armada', 'lintasan'])->latest()->get();

        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $armadas = Armada::orderBy('nama_kapal')->get();
        $lintasans = Lintasan::orderBy('nama_lintasan')->get();

        return view('admin.jadwal.create', compact('armadas', 'lintasans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'armada_id' => 'nullable|exists:armadas,id',
            'lintasan_id' => 'nullable|exists:lintasans,id',
            'nama_kapal' => 'nullable|string|max:255',
            'rute' => 'nullable|string|max:255',
            'hari_operasional' => 'nullable|string|max:255',
            'tanggal_keberangkatan' => 'nullable|date',
            'jam_keberangkatan' => 'required',
            'jam_kedatangan' => 'nullable',
            'status' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        // Lengkapi otomatis nama_kapal dan rute dari relasi bila dipilih
        if (!empty($data['armada_id'])) {
            $armada = Armada::find($data['armada_id']);
            if ($armada && empty($data['nama_kapal'])) {
                $data['nama_kapal'] = $armada->nama_kapal;
            }
        }

        if (!empty($data['lintasan_id'])) {
            $lintasan = Lintasan::find($data['lintasan_id']);
            if ($lintasan && empty($data['rute'])) {
                $data['rute'] = $lintasan->nama_lintasan;
            }
        }

        if (empty($data['nama_kapal'])) {
            $data['nama_kapal'] = 'Kapal Ferry';
        }
        if (empty($data['rute'])) {
            $data['rute'] = 'Rute Kepulauan';
        }

        JadwalKapal::create($data);

        return redirect()
            ->route('admin.jadwal-kapal.index')
            ->with('success', 'Jadwal kapal berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $jadwal = JadwalKapal::findOrFail($id);
        $armadas = Armada::orderBy('nama_kapal')->get();
        $lintasans = Lintasan::orderBy('nama_lintasan')->get();

        return view('admin.jadwal.edit', compact('jadwal', 'armadas', 'lintasans'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'armada_id' => 'nullable|exists:armadas,id',
            'lintasan_id' => 'nullable|exists:lintasans,id',
            'nama_kapal' => 'nullable|string|max:255',
            'rute' => 'nullable|string|max:255',
            'hari_operasional' => 'nullable|string|max:255',
            'tanggal_keberangkatan' => 'nullable|date',
            'jam_keberangkatan' => 'required',
            'jam_kedatangan' => 'nullable',
            'status' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        if (!empty($data['armada_id'])) {
            $armada = Armada::find($data['armada_id']);
            if ($armada && empty($data['nama_kapal'])) {
                $data['nama_kapal'] = $armada->nama_kapal;
            }
        }

        if (!empty($data['lintasan_id'])) {
            $lintasan = Lintasan::find($data['lintasan_id']);
            if ($lintasan && empty($data['rute'])) {
                $data['rute'] = $lintasan->nama_lintasan;
            }
        }

        $jadwal = JadwalKapal::findOrFail($id);
        $jadwal->update($data);

        return redirect()
            ->route('admin.jadwal-kapal.index')
            ->with('success', 'Jadwal kapal berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $jadwal = JadwalKapal::findOrFail($id);
        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal-kapal.index')
            ->with('success', 'Jadwal kapal berhasil dihapus!');
    }
}
