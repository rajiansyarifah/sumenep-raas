@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
    'icon' => 'compass',
    'breadcrumbs' => [],
    'statLabel' => null,
    'statValue' => null,
    'actionLabel' => null,
    'actionUrl' => null,
])

<section class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-br from-white via-sky-50/60 to-slate-100/90">
    <!-- Subtle Maritime Decorative Accent -->
    <div class="pointer-events-none select-none absolute -right-12 -top-12 w-64 h-64 rounded-full border border-ocean/10 bg-sky-100/30" aria-hidden="true"></div>
    <div class="pointer-events-none select-none absolute right-10 -bottom-16 w-40 h-40 rounded-full border border-navy/5 bg-sky-50/50" aria-hidden="true"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 lg:py-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="flex flex-col gap-2 max-w-3xl animate-hero">
            <!-- Breadcrumb -->
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs text-slate-500">
                <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1 hover:text-ocean transition-colors">
                    <i data-lucide="home" class="w-3.5 h-3.5" aria-hidden="true"></i>
                    <span>Beranda</span>
                </a>
                @foreach($breadcrumbs as $crumb)
                    <span aria-hidden="true" class="text-slate-300">/</span>
                    @if(!empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}" class="hover:text-ocean transition-colors">{{ $crumb['label'] }}</a>
                    @else
                        <span class="text-slate-900 font-semibold">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>

            <!-- Title Row with Icon Badge -->
            <div class="flex items-start sm:items-center gap-3.5 pt-1">
                <div class="w-11 h-11 rounded-xl bg-navy text-white flex items-center justify-center shrink-0 shadow-sm">
                    <i data-lucide="{{ $icon }}" class="w-5 h-5 text-sky-300" aria-hidden="true"></i>
                </div>
                <div class="flex flex-col gap-0.5">
                    @if($eyebrow)
                        <span class="text-xs font-bold uppercase tracking-wider text-ocean">{{ $eyebrow }}</span>
                    @endif
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight leading-snug">{{ $title }}</h1>
                </div>
            </div>

            @if($subtitle)
                <p class="text-sm text-slate-600 leading-relaxed sm:pl-[58px]">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        <!-- Right Side Meta / Quick Action -->
        @if($statValue || $actionUrl)
            <div class="animate-hero animate-hero-delay-1 flex flex-wrap items-center gap-3 lg:shrink-0 sm:pl-[58px] lg:pl-0">
                @if($statValue)
                    <div class="bg-white/90 border border-slate-200/90 rounded-xl px-4 py-2.5 shadow-sm flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-ocean animate-pulse" aria-hidden="true"></span>
                        <div class="flex flex-col">
                            @if($statLabel)
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 leading-none">{{ $statLabel }}</span>
                            @endif
                            <span class="text-sm font-bold text-slate-900 tabular-nums mt-0.5">{{ $statValue }}</span>
                        </div>
                    </div>
                @endif

                @if($actionUrl && $actionLabel)
                    <a href="{{ $actionUrl }}" class="group inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-navy text-white text-xs font-semibold hover:bg-ocean transition-colors shadow-sm">
                        <span>{{ $actionLabel }}</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>
