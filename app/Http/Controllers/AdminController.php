<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wilayah;
use App\Models\Pelabuhan;
use App\Models\Lintasan;
use App\Models\Armada;
use App\Models\JadwalKapal;
use App\Models\Informasi;
use App\Models\Pengumuman;
use App\Models\PesanMasuk;

class AdminController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    // Memproses login admin
    public function prosesLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah!');
    }

    // Menampilkan dashboard admin bergaya Tabler Modern
    public function dashboard()
    {
        $adminLogin = auth('admin')->user();

        $stats = [
            'totalWilayah' => Wilayah::count(),
            'totalPelabuhan' => Pelabuhan::count(),
            'totalLintasan' => Lintasan::count(),
            'totalArmada' => Armada::count(),
            'totalJadwal' => JadwalKapal::count(),
            'totalInformasi' => Informasi::count(),
            'totalPengumuman' => Pengumuman::count(),
            'totalPesan' => PesanMasuk::count(),
            'armadaBeroperasi' => Armada::where('status', 'Beroperasi')->count(),
            'armadaPerbaikan' => Armada::where('status', 'Dalam Perbaikan')->count(),
            'armadaBerubah' => Armada::where('status', 'Jadwal Berubah')->count(),
            'armadaTidakAktif' => Armada::where('status', 'Tidak Beroperasi')->count(),
        ];

        // Data untuk Grafik Distribusi Status Armada
        $chartData = [
            'statusLabels' => ['Beroperasi', 'Dalam Perbaikan', 'Jadwal Berubah', 'Tidak Beroperasi'],
            'statusValues' => [
                $stats['armadaBeroperasi'],
                $stats['armadaPerbaikan'],
                $stats['armadaBerubah'],
                $stats['armadaTidakAktif']
            ],
            'jenisKapal' => Armada::selectRaw('jenis_kapal, count(*) as total')
                ->groupBy('jenis_kapal')
                ->pluck('total', 'jenis_kapal')
                ->toArray(),
        ];

        $pesanTerbaru = PesanMasuk::latest()->take(5)->get();
        $jadwalTerbaru = JadwalKapal::with(['armada', 'lintasan'])->latest()->take(6)->get();
        $armadaList = Armada::with('lintasans')->latest()->take(6)->get();
        $wilayahList = Wilayah::withCount('pelabahans')->take(6)->get();

        return view('admin.dashboard', compact('adminLogin', 'stats', 'chartData', 'pesanTerbaru', 'jadwalTerbaru', 'armadaList', 'wilayahList'));
    }

    // Manajemen Status Operasional Khusus (Quick Matrix Control)
    public function statusOperasional()
    {
        $armadas = Armada::with('lintasans')->orderBy('nama_kapal')->get();
        $jadwals = JadwalKapal::with(['armada', 'lintasan'])->latest()->get();

        $summary = [
            'beroperasi' => Armada::where('status', 'Beroperasi')->count(),
            'perbaikan' => Armada::where('status', 'Dalam Perbaikan')->count(),
            'berubah' => Armada::where('status', 'Jadwal Berubah')->count(),
            'tidak_beroperasi' => Armada::where('status', 'Tidak Beroperasi')->count(),
        ];

        return view('admin.status-operasional.index', compact('armadas', 'jadwals', 'summary'));
    }

    // Update Status Armada Cepat
    public function updateStatusArmada(Request $request, $id)
    {
        $armada = Armada::findOrFail($id);
        $request->validate([
            'status' => 'required|in:Beroperasi,Tidak Beroperasi,Dalam Perbaikan,Jadwal Berubah',
            'keterangan' => 'nullable|string',
        ]);

        $armada->update([
            'status' => $request->status,
            'keterangan' => $request->keterangan ?? $armada->keterangan,
        ]);

        return redirect()->back()
            ->with('success', "Status armada {$armada->nama_kapal} berhasil diubah menjadi: {$request->status}!");
    }

    // Update Status Jadwal Cepat
    public function updateStatusJadwal(Request $request, $id)
    {
        $jadwal = JadwalKapal::findOrFail($id);
        $request->validate([
            'status' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $jadwal->update([
            'status' => $request->status,
            'keterangan' => $request->keterangan ?? $jadwal->keterangan,
        ]);

        return redirect()->back()
            ->with('success', "Status jadwal pelayaran berhasil diperbarui!");
    }

    // Logout admin
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->flush();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}
