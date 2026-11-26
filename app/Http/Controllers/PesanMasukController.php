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

    // Menghapus pesan
    public function destroy($id)
    {
        $pesanMasuk = PesanMasuk::findOrFail($id);

        $pesanMasuk->delete();

        return redirect()->route('admin.pesan-masuk.index')
            ->with('success', 'Pesan berhasil dihapus!');
    }
}
