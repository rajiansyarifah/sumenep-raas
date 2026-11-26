<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalKapal;

class JadwalKapalController extends Controller
{
    // MENAMPILKAN DAFTAR JADWAL
    public function index()
    {
        $jadwals = JadwalKapal::latest()->get();

        return view('admin.jadwal.index', compact('jadwals'));
    }

    // FORM TAMBAH JADWAL
    public function create()
    {
        return view('admin.jadwal.create');
    }

    // MENYIMPAN JADWAL
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kapal' => 'required|string|max:255',
            'rute' => 'required|string|max:255',
            'tanggal_keberangkatan' => 'required|date',
            'jam_keberangkatan' => 'required',
            'status' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        JadwalKapal::create($data);

        return redirect()
            ->route('admin.jadwal-kapal.index')
            ->with('success', 'Jadwal kapal berhasil ditambahkan!');
    }

    // FORM EDIT JADWAL
    public function edit($id)
    {
        $jadwal = JadwalKapal::findOrFail($id);

        return view('admin.jadwal.edit', compact('jadwal'));
    }

    // MEMPERBARUI JADWAL
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nama_kapal' => 'required|string|max:255',
            'rute' => 'required|string|max:255',
            'tanggal_keberangkatan' => 'required|date',
            'jam_keberangkatan' => 'required',
            'status' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $jadwal = JadwalKapal::findOrFail($id);
        $jadwal->update($data);

        return redirect()
            ->route('admin.jadwal-kapal.index')
            ->with('success', 'Jadwal kapal berhasil diperbarui!');
    }

    // MENGHAPUS JADWAL
    public function destroy($id)
    {
        $jadwal = JadwalKapal::findOrFail($id);
        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal-kapal.index')
            ->with('success', 'Jadwal kapal berhasil dihapus!');
    }
}
