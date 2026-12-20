<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PesanMasuk;

class PesanMasukController extends Controller
{
    // Menampilkan semua pesan untuk admin
    public function index()
    {
        $pesanMasuks = PesanMasuk::latest()->get();

        return view('admin.pesan-masuk.index', compact('pesanMasuks'));
    }

    // Menyimpan pesan dari pengunjung
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        $data['status'] = 'Belum Dibaca';

        PesanMasuk::create($data);

        return redirect()->back()->with(
            'success',
            'Pesan berhasil dikirim. Terima kasih telah menghubungi LINTAS RAAS!'
        );
    }

    // Menampilkan detail pesan
    public function show($id)
    {
        $pesanMasuk = PesanMasuk::findOrFail($id);

        $pesanMasuk->update([
            'status' => 'Sudah Dibaca'
        ]);

        return view('admin.pesan-masuk.show', compact('pesanMasuk'));
    }

    // Membalas pesan/komentar pengunjung
    public function reply(Request $request, $id)
    {
        $pesanMasuk = PesanMasuk::findOrFail($id);

        $data = $request->validate([
            'balasan' => 'required|string',
        ]);

        $pesanMasuk->update([
            'balasan' => $data['balasan'],
            'balasan_at' => now(),
            'status' => 'Sudah Dibaca',
        ]);

        return redirect()->route('admin.pesan-masuk.show', $pesanMasuk->id)
            ->with('success', 'Balasan berhasil dikirim dan akan tampil pada halaman kontak.');
    }

    // Menghapus pesan
    public function destroy($id)
    {
        $pesanMasuk = PesanMasuk::findOrFail($id);

        $pesanMasuk->delete();

        return redirect()->route('admin.pesan-masuk.index')
            ->with('success', 'Pesan berhasil dihapus!');
    }

    // Mengubah komentar dari halaman kontak publik
    public function updatePublic(Request $request, $id)
    {
        $pesanMasuk = PesanMasuk::findOrFail($id);

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        $pesanMasuk->update($data);

        return redirect()->back()->with('success', 'Komentar berhasil diperbarui.');
    }

    // Menghapus komentar dari halaman kontak publik
    public function destroyPublic($id)
    {
        $pesanMasuk = PesanMasuk::findOrFail($id);
        $pesanMasuk->delete();

        return redirect()->back()->with('success', 'Komentar berhasil dihapus.');
    }
}
