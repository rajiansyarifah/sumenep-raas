<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wilayah;
use App\Models\Pelabuhan;
use App\Models\Lintasan;
use App\Models\Armada;
use App\Models\JadwalKapal;
use App\Models\Informasi;
use App\Models\Pengumuman;

class PublicController extends Controller
{
    // Halaman Beranda Publik
    public function beranda()
    {
        $wilayahs = Wilayah::where('status', 'Aktif')
            ->withCount('pelabahans')
            ->get();

        $pelabahans = Pelabuhan::where('status', 'Aktif')
            ->orderBy('nama_pelabuhan')
            ->get();

        $lintasans = Lintasan::where('status', 'Aktif')
            ->with(['pelabuhanAsal', 'pelabuhanTujuan', 'armadas'])
            ->get();

        $jadwals = JadwalKapal::with(['armada', 'lintasan.pelabuhanAsal', 'lintasan.pelabuhanTujuan'])
            ->latest()
            ->take(8)
            ->get();

        $armadas = Armada::latest()->take(6)->get();
        $pengumumans = Pengumuman::latest()->take(3)->get();
        $informasis = Informasi::latest()->take(4)->get();

        $stats = [
            'totalWilayah' => Wilayah::where('status', 'Aktif')->count(),
            'totalPelabuhan' => Pelabuhan::where('status', 'Aktif')->count(),
            'totalLintasan' => Lintasan::where('status', 'Aktif')->count(),
            'totalArmada' => Armada::count(),
            'armadaAktif' => Armada::where('status', 'Beroperasi')->count(),
            'armadaDocking' => Armada::where('status', 'Dalam Perbaikan')->count(),
        ];

        return view('beranda', compact('wilayahs', 'pelabahans', 'lintasans', 'jadwals', 'armadas', 'pengumumans', 'informasis', 'stats'));
    }

    // Halaman Daftar Wilayah / Pulau
    public function wilayah(Request $request)
    {
        $query = Wilayah::with(['pelabahans' => function ($q) {
            $q->where('status', '!=', 'Nonaktif');
        }])->where('status', 'Aktif');

        if ($request->filled('q')) {
            $query->where('nama_wilayah', 'like', '%' . $request->q . '%');
        }

        $wilayahs = $query->orderBy('nama_wilayah')->get();

        return view('wilayah.index', compact('wilayahs'));
    }

    // Halaman Detail Wilayah
    public function detailWilayah($slug)
    {
        $wilayah = Wilayah::where('slug', $slug)
            ->with(['pelabahans.lintasanAsal.pelabuhanTujuan.wilayah', 'pelabahans.lintasanAsal.armadas', 'pelabahans.lintasanTujuan.pelabuhanAsal.wilayah'])
            ->firstOrFail();

        $pelabuhanIds = $wilayah->pelabahans->pluck('id');

        $lintasans = Lintasan::whereIn('pelabuhan_asal_id', $pelabuhanIds)
            ->orWhereIn('pelabuhan_tujuan_id', $pelabuhanIds)
            ->with(['pelabuhanAsal.wilayah', 'pelabuhanTujuan.wilayah', 'armadas'])
            ->get();

        $lintasanIds = $lintasans->pluck('id');

        $jadwals = JadwalKapal::whereIn('lintasan_id', $lintasanIds)
            ->with(['armada', 'lintasan.pelabuhanAsal', 'lintasan.pelabuhanTujuan'])
            ->get();

        $armadaIds = [];
        foreach ($lintasans as $lintasan) {
            foreach ($lintasan->armadas as $armada) {
                $armadaIds[$armada->id] = true;
            }
        }
        $armadas = Armada::whereIn('id', array_keys($armadaIds))->get();

        return view('wilayah.show', compact('wilayah', 'lintasans', 'jadwals', 'armadas'));
    }

    // Halaman Informasi Pelabuhan Publik
    public function pelabuhan(Request $request)
    {
        $query = Pelabuhan::with(['wilayah', 'lintasanAsal.pelabuhanTujuan', 'lintasanTujuan.pelabuhanAsal']);

        if ($request->filled('wilayah_id')) {
            $query->where('wilayah_id', $request->wilayah_id);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_pelabuhan', 'like', "%{$keyword}%")
                  ->orWhere('lokasi', 'like', "%{$keyword}%");
            });
        }

        $pelabahans = $query->latest()->get();
        $wilayahs = Wilayah::where('status', 'Aktif')->orderBy('nama_wilayah')->get();

        return view('pelabuhan.index', compact('pelabahans', 'wilayahs'));
    }

    // Halaman Informasi Lintasan Publik
    public function lintasan(Request $request)
    {
        $query = Lintasan::with(['pelabuhanAsal.wilayah', 'pelabuhanTujuan.wilayah', 'armadas']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where('nama_lintasan', 'like', "%{$keyword}%");
        }

        $lintasans = $query->latest()->get();

        return view('lintasan.index', compact('lintasans'));
    }

    // Halaman Jadwal Kapal dengan Filter
    public function jadwal(Request $request)
    {
        $query = JadwalKapal::with(['armada', 'lintasan.pelabuhanAsal.wilayah', 'lintasan.pelabuhanTujuan.wilayah']);

        if ($request->filled('asal_id') && $request->filled('tujuan_id')) {
            $asalId = $request->asal_id;
            $tujuanId = $request->tujuan_id;
            $query->whereHas('lintasan', function ($q) use ($asalId, $tujuanId) {
                $q->where('pelabuhan_asal_id', $asalId)
                  ->where('pelabuhan_tujuan_id', $tujuanId);
            });
        } elseif ($request->filled('asal_id')) {
            $asalId = $request->asal_id;
            $query->whereHas('lintasan', function ($q) use ($asalId) {
                $q->where('pelabuhan_asal_id', $asalId);
            });
        } elseif ($request->filled('tujuan_id')) {
            $tujuanId = $request->tujuan_id;
            $query->whereHas('lintasan', function ($q) use ($tujuanId) {
                $q->where('pelabuhan_tujuan_id', $tujuanId);
            });
        }

        if ($request->filled('wilayah_id')) {
            $wilayahId = $request->wilayah_id;
            $pelabuhanIds = Pelabuhan::where('wilayah_id', $wilayahId)->pluck('id');
            $query->whereHas('lintasan', function ($q) use ($pelabuhanIds) {
                $q->whereIn('pelabuhan_asal_id', $pelabuhanIds)
                  ->orWhereIn('pelabuhan_tujuan_id', $pelabuhanIds);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_kapal', 'like', "%{$keyword}%")
                  ->orWhere('rute', 'like', "%{$keyword}%");
            });
        }

        $jadwals = $query->latest()->get();
        $wilayahs = Wilayah::where('status', 'Aktif')->orderBy('nama_wilayah')->get();
        $pelabahans = Pelabuhan::where('status', 'Aktif')->orderBy('nama_pelabuhan')->get();

        return view('jadwal', compact('jadwals', 'wilayahs', 'pelabahans'));
    }

    // Halaman Armada Kapal dengan Filter
    public function armada(Request $request)
    {
        $query = Armada::with(['lintasans.pelabuhanAsal', 'lintasans.pelabuhanTujuan']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis_kapal')) {
            $query->where('jenis_kapal', $request->jenis_kapal);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_kapal', 'like', "%{$keyword}%")
                  ->orWhere('operator_pemilik', 'like', "%{$keyword}%")
                  ->orWhere('jenis_kapal', 'like', "%{$keyword}%");
            });
        }

        $armadas = $query->latest()->get();

        return view('armada', compact('armadas'));
    }

    // Halaman Informasi
    public function informasi()
    {
        $informasis = Informasi::latest()->get();
        return view('informasi', compact('informasis'));
    }

    // Halaman Pengumuman
    public function pengumuman()
    {
        $pengumumans = Pengumuman::latest()->get();
        return view('pengumuman', compact('pengumumans'));
    }

    // Halaman Kontak
    public function kontak()
    {
        $komentars = \App\Models\PesanMasuk::whereNull('parent_id')
            ->with('replies')
            ->latest()
            ->get();
        return view('kontak', compact('komentars'));
    }
}
