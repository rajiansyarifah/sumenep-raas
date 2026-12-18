@extends('layouts.public')

@section('title', 'Kontak & Pengaduan')

@section('content')
<!-- Page Header -->
<x-page-header
    eyebrow="Layanan Pengaduan"
    icon="mail"
    title="Hubungi Disperkimhub Kabupaten Sumenep"
    subtitle="Sampaikan pertanyaan, masukan, atau pengaduan terkait layanan transportasi laut dan jadwal kapal di Kabupaten Sumenep."
    :breadcrumbs="[['label' => 'Kontak']]"
    stat-label="Jam Layanan"
    stat-value="Senin–Jumat • 08:00–15:30 WIB"
/>

<div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Contact Info -->
        <aside class="lg:col-span-5 bg-white border border-slate-200/90 rounded-xl p-6 shadow-sm flex flex-col gap-5">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Informasi Kontak Instansi</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Dinas Perumahan Rakyat, Kawasan Permukiman dan Perhubungan Kabupaten Sumenep.
                </p>
            </div>

            <div class="flex flex-col gap-4 pt-3 border-t border-slate-100">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-sky-50 text-ocean flex items-center justify-center shrink-0">
                        <i data-lucide="map-pin" class="w-4 h-4" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold text-slate-900">Alamat Kantor</h3>
                        <p class="text-sm text-slate-600 mt-0.5">
                            Jl. Urip Sumoharjo No. 5, Kabupaten Sumenep, Jawa Timur
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-sky-50 text-ocean flex items-center justify-center shrink-0">
                        <i data-lucide="phone" class="w-4 h-4" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold text-slate-900">Telepon Layanan</h3>
                        <p class="text-sm text-slate-600 tabular-nums mt-0.5">(0328) 662123</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-sky-50 text-ocean flex items-center justify-center shrink-0">
                        <i data-lucide="clock" class="w-4 h-4" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold text-slate-900">Jam Operasional Kantor</h3>
                        <p class="text-sm text-slate-600 mt-0.5">Senin – Jumat, 08:00 – 15:30 WIB</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Contact Form -->
        <section class="lg:col-span-7 bg-white border border-slate-200/90 rounded-xl p-6 shadow-sm flex flex-col gap-5">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Kirim Pesan</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Isi formulir di bawah ini untuk mengirimkan pesan kepada pengelola portal transportasi laut.
                </p>
            </div>

            @if(session('success'))
                <div class="p-4 rounded-lg bg-success-container text-on-success-container text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('pesan-masuk.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <div class="px-3 py-2 rounded-lg bg-amber-50 border border-amber-200 text-xs text-amber-800">
                    <span class="text-danger font-bold">*</span> Kolom bertanda bintang merah wajib dilengkapi.
                </div>

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold text-slate-700">Nama Lengkap <span class="text-danger">*</span></span>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required
                           class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    @error('nama')
                        <span class="text-xs text-danger">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold text-slate-700">Alamat Email <span class="text-danger">*</span></span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan alamat email" required
                           class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    @error('email')
                        <span class="text-xs text-danger">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold text-slate-700">Subjek <span class="text-danger">*</span></span>
                    <input type="text" name="subjek" value="{{ old('subjek') }}" placeholder="Masukkan subjek pesan" required
                           class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    @error('subjek')
                        <span class="text-xs text-danger">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold text-slate-700">Isi Pesan <span class="text-danger">*</span></span>
                    <textarea name="pesan" rows="4" placeholder="Tuliskan pesan atau pertanyaan Anda..." required
                              class="p-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">{{ old('pesan') }}</textarea>
                    @error('pesan')
                        <span class="text-xs text-danger">{{ $message }}</span>
                    @enderror
                </label>

                <div class="pt-1 flex flex-wrap items-center gap-2">
                    <button type="submit" class="h-10 inline-flex items-center justify-center gap-2 px-6 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-ocean transition-colors">
                        <i data-lucide="send" class="w-4 h-4" aria-hidden="true"></i>
                        <span>Kirim Komentar / Pesan</span>
                    </button>
                    <button type="reset" class="h-10 inline-flex items-center justify-center gap-2 px-5 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-colors">
                        <i data-lucide="rotate-ccw" class="w-4 h-4" aria-hidden="true"></i>
                        <span>Reset</span>
                    </button>
                </div>
            </form>
        </section>
    </div>

    <!-- Komentar Publik (Dapat Dilihat Semua Orang, Edit & Hapus) -->
    <section class="mt-8 bg-white border border-slate-200/90 rounded-xl p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-200">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Komentar &amp; Masukan Pengunjung</h2>
                <p class="text-sm text-slate-600 mt-0.5">
                    Semua komentar dan balasan dapat dilihat serta ditanggapi oleh publik maupun admin.
                </p>
            </div>
            <span class="px-3 py-1 rounded-full bg-sky-50 text-ocean text-xs font-semibold">
                {{ isset($komentars) ? $komentars->count() : 0 }} Komentar
            </span>
        </div>

        <div class="divide-y divide-slate-200/80 mt-2">
            @forelse($komentars ?? [] as $komentar)
                <article class="py-5 flex flex-col gap-3" id="komentar-{{ $komentar->id }}">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-navy text-white flex items-center justify-center font-bold text-sm shrink-0">
                                {{ strtoupper(substr($komentar->nama, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">{{ $komentar->nama }}</h3>
                                <p class="text-xs text-slate-500">
                                    {{ $komentar->subjek }} &bull;
                                    {{ \Carbon\Carbon::parse($komentar->created_at)->translatedFormat('d F Y, H:i') }} WIB
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button"
                                    onclick="toggleBalasKomentar({{ $komentar->id }})"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-sky-200 bg-sky-50 text-xs font-semibold text-ocean hover:bg-sky-100 transition-colors">
                                <i data-lucide="message-square-reply" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                <span>Balas</span>
                            </button>

                            <button type="button"
                                    onclick="toggleEditKomentar({{ $komentar->id }})"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
                                <i data-lucide="pencil" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                <span>Edit</span>
                            </button>

                            <form action="{{ route('pesan-masuk.destroy', $komentar->id) }}" method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus komentar ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-red-200 text-xs font-semibold text-red-600 hover:bg-red-50 transition-colors">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <p class="text-sm text-slate-700 leading-relaxed pl-12" id="komentar-text-{{ $komentar->id }}">
                        {{ $komentar->pesan }}
                    </p>

                    @if($komentar->balasan)
                        <div class="ml-12 mt-1 rounded-lg border border-sky-200 bg-sky-50 p-3">
                            <div class="flex items-center gap-2 text-xs font-bold text-ocean">
                                <i data-lucide="corner-down-right" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                <span>Balasan Admin Disperkimhub</span>
                                @if($komentar->balasan_at)
                                    <span class="font-normal text-slate-500">&bull; {{ $komentar->balasan_at->translatedFormat('d F Y, H:i') }} WIB</span>
                                @endif
                            </div>
                            <p class="mt-1.5 text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $komentar->balasan }}</p>
                        </div>
                    @endif

                    @if($komentar->replies->isNotEmpty())
                        <div class="ml-12 mt-1 flex flex-col gap-2.5 border-l-2 border-slate-200 pl-4">
                            @foreach($komentar->replies as $reply)
                                <div class="rounded-lg border {{ $reply->is_admin ? 'border-sky-200 bg-sky-50' : 'border-slate-200 bg-slate-50' }} p-3 flex flex-col gap-2" id="komentar-{{ $reply->id }}">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-7 h-7 rounded-full {{ $reply->is_admin ? 'bg-ocean' : 'bg-slate-700' }} text-white flex items-center justify-center font-bold text-xs shrink-0">
                                                {{ strtoupper(substr($reply->nama, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-1.5">
                                                    <span class="text-xs font-bold text-slate-900">{{ $reply->nama }}</span>
                                                    @if($reply->is_admin)
                                                        <span class="px-1.5 py-0.5 rounded bg-sky-100 text-ocean text-[10px] font-semibold">Admin</span>
                                                    @endif
                                                </div>
                                                <p class="text-[11px] text-slate-500">
                                                    {{ \Carbon\Carbon::parse($reply->created_at)->translatedFormat('d F Y, H:i') }} WIB
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-1.5">
                                            <button type="button"
                                                    onclick="toggleEditKomentar({{ $reply->id }})"
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-slate-200 bg-white text-[11px] font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
                                                <i data-lucide="pencil" class="w-3 h-3" aria-hidden="true"></i>
                                                <span>Edit</span>
                                            </button>

                                            <form action="{{ route('pesan-masuk.destroy', $reply->id) }}" method="POST"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus balasan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-red-200 bg-white text-[11px] font-semibold text-red-600 hover:bg-red-50 transition-colors">
                                                    <i data-lucide="trash-2" class="w-3 h-3" aria-hidden="true"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line" id="komentar-text-{{ $reply->id }}">{{ $reply->pesan }}</p>

                                    <form id="komentar-edit-form-{{ $reply->id }}"
                                          action="{{ route('pesan-masuk.update', $reply->id) }}"
                                          method="POST"
                                          class="hidden flex-col gap-2.5 bg-white p-3 rounded-lg border border-slate-200">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="nama" value="{{ $reply->nama }}" required
                                               class="h-9 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-900"
                                               placeholder="Nama">
                                        <textarea name="pesan" rows="2" required
                                                  class="p-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-900">{{ $reply->pesan }}</textarea>
                                        <div class="flex items-center gap-2">
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-navy text-white text-xs font-semibold hover:bg-ocean transition-colors">
                                                Simpan Perubahan
                                            </button>
                                            <button type="button" onclick="toggleEditKomentar({{ $reply->id }})"
                                                    class="px-3 py-1 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-100 transition-colors">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Inline Reply Form (Publik & Admin) -->
                    <form id="komentar-reply-form-{{ $komentar->id }}"
                          action="{{ route('pesan-masuk.reply-public', $komentar->id) }}"
                          method="POST"
                          class="hidden ml-12 flex-col gap-3 bg-slate-50 p-4 rounded-lg border border-slate-200">
                        @csrf
                        <p class="text-xs font-semibold text-slate-700">Balas komentar {{ $komentar->nama }}</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="nama" required
                                   class="h-9 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-900"
                                   placeholder="Nama Anda *">
                            <input type="email" name="email"
                                   class="h-9 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-900"
                                   placeholder="Email (opsional)">
                        </div>
                        <textarea name="pesan" rows="3" required
                                  class="p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-900"
                                  placeholder="Tulis balasan atau tanggapan Anda..."></textarea>
                        <div class="flex items-center gap-2">
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-navy text-white text-xs font-semibold hover:bg-ocean transition-colors">
                                Kirim Balasan
                            </button>
                            <button type="button" onclick="toggleBalasKomentar({{ $komentar->id }})"
                                    class="px-4 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-100 transition-colors">
                                Batal
                            </button>
                        </div>
                    </form>

                    <!-- Inline Edit Form -->
                    <form id="komentar-edit-form-{{ $komentar->id }}"
                          action="{{ route('pesan-masuk.update', $komentar->id) }}"
                          method="POST"
                          class="hidden pl-12 flex-col gap-3 bg-slate-50 p-4 rounded-lg border border-slate-200">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="nama" value="{{ $komentar->nama }}" required
                                   class="h-9 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-900"
                                   placeholder="Nama">
                            <input type="text" name="subjek" value="{{ $komentar->subjek }}" required
                                   class="h-9 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-900"
                                   placeholder="Subjek">
                        </div>
                        <textarea name="pesan" rows="3" required
                                  class="p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-900">{{ $komentar->pesan }}</textarea>
                        <div class="flex items-center gap-2">
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-navy text-white text-xs font-semibold hover:bg-ocean transition-colors">
                                Simpan Perubahan
                            </button>
                            <button type="button" onclick="toggleEditKomentar({{ $komentar->id }})"
                                    class="px-4 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-100 transition-colors">
                                Batal
                            </button>
                        </div>
                    </form>
                </article>
            @empty
                <div class="py-8 text-center text-sm text-slate-500">
                    Belum ada komentar. Jadilah yang pertama memberikan komentar atau masukan!
                </div>
            @endforelse
        </div>
    </section>

</div>

<script>
    function toggleBalasKomentar(id) {
        const form = document.getElementById('komentar-reply-form-' + id);
        if (!form) return;
        const isHidden = form.classList.contains('hidden');
        if (isHidden) {
            form.classList.remove('hidden');
            form.classList.add('flex');
        } else {
            form.classList.add('hidden');
            form.classList.remove('flex');
        }
    }

    function toggleEditKomentar(id) {
        const form = document.getElementById('komentar-edit-form-' + id);
        const text = document.getElementById('komentar-text-' + id);
        if (!form) return;
        const isHidden = form.classList.contains('hidden');
        if (isHidden) {
            form.classList.remove('hidden');
            form.classList.add('flex');
            if (text) text.classList.add('hidden');
        } else {
            form.classList.add('hidden');
            form.classList.remove('flex');
            if (text) text.classList.remove('hidden');
        }
    }
</script>
@endsection
