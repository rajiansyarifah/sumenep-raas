<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin;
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

    // Mengirim kode verifikasi email untuk reset password
    public function kirimKodeReset(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
        ]);

        $admin = Admin::where('email', $data['email'])->first();

        if (! $admin) {
            return back()
                ->withInput()
                ->with('reset_open', true)
                ->with('reset_error', 'Email tidak terdaftar pada akun administrator.');
        }

        $kode = (string) random_int(100000, 999999);

        Cache::put('admin_reset_' . strtolower($admin->email), [
            'code' => $kode,
            'id' => $admin->id,
        ], now()->addMinutes(15));

        $isLogMailer = config('mail.default') === 'log';

        try {
            Mail::raw(
                "Kode verifikasi reset password akun Administrator Disperkimhub Sumenep:\n\n"
                . $kode . "\n\nKode ini berlaku selama 15 menit. Jangan bagikan kode ini kepada siapa pun.",
                function ($message) use ($admin) {
                    $message->to($admin->email)
                        ->subject('Kode Verifikasi Reset Password Admin');
                }
            );
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email reset password admin: ' . $e->getMessage());

            if (! app()->environment('local')) {
                return back()
                    ->withInput()
                    ->with('reset_open', true)
                    ->with('reset_error', 'Gagal mengirim email verifikasi. Pastikan konfigurasi SMTP sudah benar.');
            }

            return back()
                ->withInput()
                ->with('reset_open', true)
                ->with('reset_error', 'Gagal mengirim email verifikasi (' . $e->getMessage() . '). Periksa konfigurasi MAIL_* di file .env.');
        }

        $response = back()
            ->with('success', 'Kode verifikasi telah dikirim ke email ' . $admin->email . '. Periksa kotak masuk Anda.')
            ->with('reset_email', $admin->email)
            ->with('reset_step', 'verify')
            ->with('reset_open', true);

        if ($isLogMailer && app()->environment('local')) {
            $response->with('reset_dev_code', $kode);
        }

        return $response;
    }

    // Verifikasi kode & simpan password baru
    public function verifikasiReset(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'kode' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $email = strtolower($data['email']);
        $cached = Cache::get('admin_reset_' . $email);

        if (! $cached || (string) $cached['code'] !== (string) $data['kode']) {
            return back()
                ->withInput()
                ->with('reset_error', 'Kode verifikasi tidak valid atau sudah kedaluwarsa.')
                ->with('reset_email', $data['email'])
                ->with('reset_step', 'verify')
                ->with('reset_open', true);
        }

        $admin = Admin::find($cached['id']);

        if (! $admin) {
            return back()
                ->with('reset_open', true)
                ->with('reset_error', 'Akun administrator tidak ditemukan.');
        }

        $admin->update(['password' => Hash::make($data['password'])]);
        Cache::forget('admin_reset_' . $email);

        return redirect()->route('admin.login')
            ->with('success', 'Password berhasil diperbarui. Silakan masuk dengan password baru Anda.');
    }

    // Mengubah password admin yang sedang login
    public function ubahPassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ], [
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password_baru.min' => 'Password baru minimal 6 karakter.',
        ]);

        $admin = Auth::guard('admin')->user();

        if (! Hash::check($data['password_lama'], $admin->password)) {
            return back()->with('error', 'Password lama yang Anda masukkan salah.');
        }

        $admin->update(['password' => Hash::make($data['password_baru'])]);

        return back()->with('success', 'Password berhasil diperbarui. Gunakan password baru pada login berikutnya.');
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

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login')
            ->with('success', 'Anda telah keluar dari sesi. Silakan masuk kembali.');
    }
}
