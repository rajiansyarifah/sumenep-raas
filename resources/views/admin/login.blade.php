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

            @if($errors->any())
                <div class="p-3 rounded bg-danger-container text-on-danger-container text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.prosesLogin') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-xs font-semibold text-on-surface">Username / Email</span>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus
                           class="h-10 px-3 rounded border border-outline bg-surface text-on-surface text-sm focus:border-secondary focus:ring-1 focus:ring-secondary">
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-xs font-semibold text-on-surface">Kata Sandi</span>
                    <input type="password" name="password" placeholder="Masukkan kata sandi" required
                           class="h-10 px-3 rounded border border-outline bg-surface text-on-surface text-sm focus:border-secondary focus:ring-1 focus:ring-secondary">
                </label>

                <button type="submit" class="mt-2 h-10 inline-flex items-center justify-center gap-2 px-5 rounded bg-primary text-on-primary font-label text-sm font-semibold hover:bg-secondary transition-colors">
                    <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Masuk Dasbor</span>
                </button>
            </form>
        </div>
    </div>

</body>
</html>
