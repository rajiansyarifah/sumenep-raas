<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Portal Admin — Disperkimhub Kabupaten Sumenep</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#12304A',
                        'on-primary': '#FFFFFF',
                        'primary-container': '#E9F1FF',
                        'on-primary-container': '#12304A',
                        'secondary': '#256D9B',
                        'background': '#F5F7FA',
                        'surface': '#FFFFFF',
                        'on-surface': '#1E293B',
                        'on-surface-variant': '#475569',
                        'outline': '#CBD5E1',
                        'outline-variant': '#E2E8F0',
                        'danger': '#DC2626',
                        'danger-container': '#FEE2E2',
                        'on-danger-container': '#7F1D1D',
                    },
                    fontFamily: {
                        'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'body': ['"Open Sans"', 'sans-serif'],
                        'label': ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</head>
<body class="bg-background text-on-surface font-body antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-4xl bg-surface border border-outline-variant rounded-md overflow-hidden grid grid-cols-1 md:grid-cols-2">
        <!-- Left Institutional Panel -->
        <div class="bg-primary text-on-primary p-8 lg:p-10 flex flex-col justify-between gap-8">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded bg-secondary flex items-center justify-center shrink-0">
                    <i data-lucide="anchor" class="w-5 h-5" aria-hidden="true"></i>
                </div>
                <div>
                    <p class="font-headline text-base font-bold leading-tight">DISPERKIMHUB</p>
                    <p class="text-xs text-primary-container">Kabupaten Sumenep</p>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                <span class="text-xs font-label uppercase tracking-wider text-primary-container">Portal Administrator</span>
                <h1 class="font-headline text-2xl font-bold leading-snug">
                    Sistem Informasi Armada &amp; Jadwal Transportasi Laut
                </h1>
                <p class="text-sm text-primary-container leading-relaxed">
                    Masuk untuk mengelola data wilayah kepulauan, pelabuhan, lintasan penyeberangan, armada kapal, jadwal keberangkatan, dan pengumuman resmi.
                </p>
            </div>

            <a href="{{ route('beranda') }}" class="inline-flex items-center gap-2 text-sm font-label text-primary-container hover:text-on-primary hover:underline">
                <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
                <span>Kembali ke Portal Publik</span>
            </a>
        </div>

        <!-- Right Login Form -->
        <div class="p-8 lg:p-10 flex flex-col justify-center gap-6">
            <div>
                <h2 class="font-headline text-xl font-bold text-on-surface">Masuk ke Dasbor Admin</h2>
                <p class="text-sm text-on-surface-variant mt-1">Gunakan akun operator resmi Disperkimhub Sumenep.</p>
            </div>

            @if(session('error'))
                <div class="p-3 rounded bg-danger-container text-on-danger-container text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="p-3 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-3 rounded bg-danger-container text-on-danger-container text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.prosesLogin') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-xs font-semibold text-on-surface">Login (Username / Email) <span class="text-danger">*</span></span>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username atau email" required autofocus
                           class="h-10 px-3 rounded border border-outline bg-surface text-on-surface text-sm focus:border-secondary focus:ring-1 focus:ring-secondary">
                    <span class="text-[11px] font-normal text-danger">(wajib diisi)</span>
                </label>

                <div class="flex flex-col gap-1.5">
                    <span class="font-label text-xs font-semibold text-on-surface">Password <span class="text-danger">*</span></span>
                    <div class="relative">
                        <input id="admin-login-password" type="password" name="password" placeholder="Masukkan password" required
                               class="w-full h-10 pl-3 pr-10 rounded border border-outline bg-surface text-on-surface text-sm focus:border-secondary focus:ring-1 focus:ring-secondary">
                        <button type="button" id="toggle-login-password" aria-label="Tampilkan atau sembunyikan password"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-on-surface-variant hover:text-on-surface">
                            <i data-lucide="eye" class="w-4 h-4" id="eye-icon-open"></i>
                            <i data-lucide="eye-off" class="w-4 h-4 hidden" id="eye-icon-closed"></i>
                        </button>
                    </div>
                    <span class="text-[11px] font-normal text-danger">(wajib diisi)</span>
                </div>

                <div class="flex items-center justify-end gap-2 text-xs">
                    <button type="button" onclick="document.getElementById('forgot-password-modal').classList.remove('hidden')"
                            class="font-semibold text-secondary hover:underline">
                        Lupa Password?
                    </button>
                </div>

                <div class="mt-2 grid grid-cols-2 gap-3">
                    <button type="submit" class="h-10 inline-flex items-center justify-center gap-2 px-5 rounded bg-primary text-on-primary font-label text-sm font-semibold hover:bg-secondary transition-colors">
                        <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i>
                        <span>Masuk Dasbor</span>
                    </button>
                    <button type="reset" class="h-10 inline-flex items-center justify-center gap-2 px-5 rounded border border-outline bg-surface text-on-surface font-label text-sm font-semibold hover:bg-background transition-colors">
                        <i data-lucide="rotate-ccw" class="w-4 h-4" aria-hidden="true"></i>
                        <span>Reset</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Lupa Password dengan Verifikasi Email -->
    @php
        $resetStep = session('reset_step', 'email');
        $resetEmail = session('reset_email', old('email'));
        $resetOpen = session('reset_open', false) || $resetStep === 'verify' || $errors->has('kode') || $errors->has('password');
    @endphp
    <div id="forgot-password-modal" class="{{ $resetOpen ? '' : 'hidden' }} fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div class="bg-surface border border-outline-variant rounded-md max-w-md w-full p-6 shadow-lg flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h3 class="font-headline text-lg font-bold text-on-surface">Lupa Password</h3>
                <button type="button" onclick="document.getElementById('forgot-password-modal').classList.add('hidden')" class="text-on-surface-variant hover:text-on-surface">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            @if(session('reset_error'))
                <div class="p-3 rounded border border-red-200 bg-red-50 text-xs text-red-700 font-medium">
                    {{ session('reset_error') }}
                </div>
            @endif

            @if($errors->any() && $resetOpen)
                <div class="p-3 rounded border border-red-200 bg-red-50 text-xs text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            @if($resetStep === 'verify')
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Kode verifikasi telah dikirim ke email <strong>{{ $resetEmail }}</strong>. Masukkan kode tersebut beserta password baru Anda.
                </p>

                @if(session('reset_dev_code'))
                    <div class="p-3 rounded border border-amber-200 bg-amber-50 text-xs text-amber-800 leading-relaxed">
                        <strong>Mode Lokal (MAIL_MAILER=log):</strong> Email tidak dikirim ke inbox Gmail, melainkan dicatat di <code>storage/logs/laravel.log</code>. Kode verifikasi Anda: <strong class="tracking-widest text-sm">{{ session('reset_dev_code') }}</strong>
                    </div>
                @endif

                <form action="{{ route('admin.forgot.verify') }}" method="POST" class="flex flex-col gap-3">
                    @csrf
                    <input type="hidden" name="email" value="{{ $resetEmail }}">

                    <label class="flex flex-col gap-1">
                        <span class="font-label text-xs font-semibold text-on-surface">Kode Verifikasi Email <span class="text-danger">*</span></span>
                        <input type="text" name="kode" inputmode="numeric" maxlength="6" required placeholder="6 digit kode"
                               class="h-10 px-3 rounded border border-outline bg-surface text-on-surface text-sm tracking-widest focus:border-secondary focus:ring-1 focus:ring-secondary">
                        <span class="text-[11px] font-normal text-danger">(wajib diisi)</span>
                    </label>

                    <label class="flex flex-col gap-1">
                        <span class="font-label text-xs font-semibold text-on-surface">Password Baru <span class="text-danger">*</span></span>
                        <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                               class="h-10 px-3 rounded border border-outline bg-surface text-on-surface text-sm focus:border-secondary focus:ring-1 focus:ring-secondary">
                        <span class="text-[11px] font-normal text-danger">(wajib diisi)</span>
                    </label>

                    <label class="flex flex-col gap-1">
                        <span class="font-label text-xs font-semibold text-on-surface">Konfirmasi Password Baru <span class="text-danger">*</span></span>
                        <input type="password" name="password_confirmation" required minlength="6" placeholder="Ulangi password baru"
                               class="h-10 px-3 rounded border border-outline bg-surface text-on-surface text-sm focus:border-secondary focus:ring-1 focus:ring-secondary">
                        <span class="text-[11px] font-normal text-danger">(wajib diisi)</span>
                    </label>

                    <div class="flex items-center justify-end gap-2 pt-1">
                        <button type="reset" class="px-4 py-2 rounded border border-outline bg-surface text-on-surface text-xs font-semibold hover:bg-background">
                            Reset
                        </button>
                        <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary text-xs font-semibold hover:bg-secondary">
                            Verifikasi &amp; Simpan
                        </button>
                    </div>
                </form>
            @else
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Masukkan email administrator yang terdaftar. Sistem akan mengirimkan kode verifikasi ke email tersebut sebelum password dapat diubah.
                </p>

                <form action="{{ route('admin.forgot.send') }}" method="POST" class="flex flex-col gap-3">
                    @csrf

                    <label class="flex flex-col gap-1">
                        <span class="font-label text-xs font-semibold text-on-surface">Email Administrator <span class="text-danger">*</span></span>
                        <input type="email" name="email" value="{{ $resetEmail }}" required placeholder="nama@disperkimhub.sumenep.go.id"
                               class="h-10 px-3 rounded border border-outline bg-surface text-on-surface text-sm focus:border-secondary focus:ring-1 focus:ring-secondary">
                        <span class="text-[11px] font-normal text-danger">(wajib diisi)</span>
                    </label>

                    <div class="flex items-center justify-end gap-2 pt-1">
                        <button type="reset" class="px-4 py-2 rounded border border-outline bg-surface text-on-surface text-xs font-semibold hover:bg-background">
                            Reset
                        </button>
                        <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary text-xs font-semibold hover:bg-secondary">
                            Kirim Kode Verifikasi
                        </button>
                    </div>
                </form>
            @endif

            <div class="flex justify-end border-t border-outline-variant pt-3">
                <button type="button" onclick="document.getElementById('forgot-password-modal').classList.add('hidden')"
                        class="px-4 py-2 rounded border border-outline bg-surface text-on-surface text-xs font-semibold hover:bg-background">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('toggle-login-password')?.addEventListener('click', function () {
            const input = document.getElementById('admin-login-password');
            const openIcon = document.getElementById('eye-icon-open');
            const closedIcon = document.getElementById('eye-icon-closed');
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            openIcon?.classList.toggle('hidden', isPassword);
            closedIcon?.classList.toggle('hidden', !isPassword);
        });
    </script>

</body>
</html>
