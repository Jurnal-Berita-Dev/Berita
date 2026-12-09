@php
    $siteName = $siteSettings?->site_name ?? config('app.name', 'Warta Nusantara');
    $siteTagline = $siteSettings?->tagline ?? 'Berita Terkini dan Informasi Daerah Terpercaya';
    $metaDescription = trim($__env->yieldContent('meta_description')) ?: ($siteSettings?->default_meta_description ?? $siteTagline);
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle ? "{$pageTitle} — {$siteName}" : "{$siteName} | {$siteTagline}";
    $ogImage = trim($__env->yieldContent('og_image')) ?: asset('images/news/default-news.svg');
    $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
    $socials = $siteSettings?->social_links ?? [];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph -->
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Font stack referencing CNN Indonesia (Roboto / Helvetica Neue / Arial clean sans-serif) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-white text-[#111111] font-sans">
    <!-- Top Utility Bar -->
    <div class="bg-[#111111] text-neutral-300 text-xs border-b border-neutral-800">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-2">
            <div class="flex items-center gap-3">
                <span class="font-medium text-white">{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="hidden sm:inline text-neutral-600">|</span>
                <div class="hidden md:flex items-center gap-4">
                    @foreach($headerPages ?? [] as $hPage)
                        <a href="{{ route('pages.show', $hPage->slug) }}" class="hover:text-white transition-colors">
                            {{ $hPage->title }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-3 text-[11px] font-medium">
                @if(!empty($socials['facebook']))
                    <a href="{{ $socials['facebook'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-white">Facebook</a>
                @endif
                @if(!empty($socials['instagram']))
                    <a href="{{ $socials['instagram'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-white">Instagram</a>
                @endif
                @if(!empty($socials['youtube']))
                    <a href="{{ $socials['youtube'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-white">YouTube</a>
                @endif
                @if(!empty($socials['x']))
                    <a href="{{ $socials['x'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-white">X</a>
                @endif
            </div>
        </div>
    </div>

    <!-- Masthead & Header Ad -->
    <header class="bg-white border-b border-neutral-200">
        <div class="mx-auto flex max-w-6xl flex-col lg:flex-row lg:items-center lg:justify-between gap-4 px-4 py-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 shrink-0">
                <span class="inline-flex h-10 w-10 items-center justify-center bg-[#cc0000] text-white font-black text-xl tracking-tighter">
                    WN
                </span>
                <div>
                    <div class="text-2xl font-black tracking-tight text-[#111111] leading-none uppercase">
                        {{ $siteName }}
                    </div>
                    <p class="mt-1 text-[11px] font-medium tracking-wide text-neutral-500 uppercase">{{ $siteTagline }}</p>
                </div>
            </a>

            <div class="w-full lg:max-w-[728px]">
                <x-ad-slot position="header" />
            </div>
        </div>
    </header>

    <!-- Primary Newsroom Navbar -->
    <nav class="sticky top-0 z-40 bg-[#18181b] text-white border-b-[3px] border-[#cc0000]">
        <div class="mx-auto max-w-6xl px-4">
            <div class="flex h-12 items-center justify-between gap-3">
                <button
                    id="mobile-menu-toggle"
                    type="button"
                    class="inline-flex items-center justify-center p-1.5 text-neutral-200 hover:text-white lg:hidden"
                    aria-label="Buka menu navigasi"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="hidden lg:flex items-center gap-0.5 overflow-x-auto">
                    <a
                        href="{{ route('home') }}"
                        class="px-3.5 py-3 text-[13px] font-bold uppercase tracking-wide whitespace-nowrap transition-colors {{ request()->routeIs('home') ? 'bg-[#cc0000] text-white' : 'text-neutral-200 hover:bg-neutral-800 hover:text-white' }}"
                    >
                        Home
                    </a>
                    @foreach($navCategories ?? [] as $cat)
                        <a
                            href="{{ route('categories.show', $cat->slug) }}"
                            class="px-3.5 py-3 text-[13px] font-bold uppercase tracking-wide whitespace-nowrap transition-colors {{ request()->is('kategori/' . $cat->slug) ? 'bg-[#cc0000] text-white' : 'text-neutral-200 hover:bg-neutral-800 hover:text-white' }}"
                        >
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>

                <!-- Compact Inline Search -->
                <div class="relative flex items-center ml-auto">
                    <button
                        id="search-toggle"
                        type="button"
                        class="inline-flex items-center gap-1.5 bg-neutral-800 hover:bg-neutral-700 px-3 py-1.5 text-xs font-medium text-neutral-200 transition-colors"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span>Cari</span>
                    </button>
                </div>
            </div>

            <!-- Live Search Bar -->
            <div id="header-search-panel" class="hidden border-t border-neutral-800 py-3">
                <form action="{{ route('search.index') }}" method="GET" class="relative mx-auto max-w-2xl">
                    <div class="flex">
                        <input
                            id="live-search-input"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari berita, tokoh, atau peristiwa..."
                            autocomplete="off"
                            class="w-full bg-white px-3.5 py-2 text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none"
                        >
                        <button
                            type="submit"
                            class="bg-[#cc0000] px-5 py-2 text-xs font-bold uppercase tracking-wider text-white hover:bg-red-800 transition-colors shrink-0"
                        >
                            Cari
                        </button>
                    </div>
                    <div
                        id="live-search-results"
                        class="hidden absolute left-0 right-0 top-full z-50 border border-neutral-200 bg-white text-neutral-900 shadow-lg"
                    ></div>
                </form>
            </div>

            <!-- Mobile Drawer -->
            <div id="mobile-menu-drawer" class="hidden border-t border-neutral-800 py-2 lg:hidden">
                <div class="flex flex-col">
                    <a href="{{ route('home') }}" class="px-3 py-2 text-xs font-bold uppercase tracking-wide {{ request()->routeIs('home') ? 'bg-[#cc0000] text-white' : 'text-neutral-200 hover:bg-neutral-800' }}">
                        Home
                    </a>
                    @foreach($navCategories ?? [] as $cat)
                        <a href="{{ route('categories.show', $cat->slug) }}" class="px-3 py-2 text-xs font-bold uppercase tracking-wide {{ request()->is('kategori/' . $cat->slug) ? 'bg-[#cc0000] text-white' : 'text-neutral-200 hover:bg-neutral-800' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                    <div class="mt-2 border-t border-neutral-800 pt-2">
                        @foreach($headerPages ?? [] as $hPage)
                            <a href="{{ route('pages.show', $hPage->slug) }}" class="block px-3 py-1.5 text-xs text-neutral-400 hover:text-white">
                                {{ $hPage->title }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Breaking News Strip -->
    @if(($breakingPosts ?? collect())->isNotEmpty())
        <div class="border-b border-neutral-200 bg-[#f7f7f7]">
            <div class="mx-auto flex max-w-6xl items-center gap-3 px-4 py-2">
                <span class="shrink-0 bg-[#cc0000] px-2 py-0.5 text-[10px] font-black tracking-wider text-white uppercase">
                    Terkini
                </span>
                <div class="relative flex-1 overflow-hidden">
                    <div class="ticker-track items-center gap-6 text-xs font-medium text-neutral-800">
                        @foreach($breakingPosts as $bPost)
                            <a href="{{ route('posts.show', $bPost->slug) }}" class="whitespace-nowrap hover:text-[#cc0000] transition-colors">
                                {{ $bPost->title }}
                            </a>
                            <span class="text-neutral-400">/</span>
                        @endforeach
                        @foreach($breakingPosts as $bPost)
                            <a href="{{ route('posts.show', $bPost->slug) }}" class="whitespace-nowrap hover:text-[#cc0000] transition-colors" aria-hidden="true">
                                {{ $bPost->title }}
                            </a>
                            <span class="text-neutral-400" aria-hidden="true">/</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="mx-auto max-w-6xl px-4 py-6">
        @yield('content')
    </main>

    <!-- Footer Ad -->
    <div class="mx-auto max-w-6xl px-4 pb-6">
        <x-ad-slot position="footer" />
    </div>

    <!-- Footer -->
    <footer class="bg-[#111111] text-neutral-300 border-t-4 border-[#cc0000]">
        <div class="mx-auto max-w-6xl px-4 py-10">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-12">
                <div class="md:col-span-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center bg-[#cc0000] text-white font-black text-sm">
                            WN
                        </span>
                        <span class="text-xl font-black tracking-tight text-white uppercase">{{ $siteName }}</span>
                    </a>
                    <p class="mt-3 text-xs leading-relaxed text-neutral-400">
                        {{ $siteSettings?->footer_about ?? $siteTagline }}
                    </p>
                    @if($siteSettings?->address || $siteSettings?->contact_email || $siteSettings?->phone)
                        <div class="mt-4 space-y-1 text-xs text-neutral-400">
                            @if($siteSettings?->address)
                                <p>{{ $siteSettings->address }}</p>
                            @endif
                            @if($siteSettings?->contact_email || $siteSettings?->phone)
                                <p>
                                    {{ $siteSettings?->contact_email }}
                                    @if($siteSettings?->phone) &bull; {{ $siteSettings->phone }} @endif
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="md:col-span-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white border-b border-neutral-800 pb-2">Kategori</h3>
                    <ul class="mt-3 grid grid-cols-2 gap-y-2 gap-x-4 text-xs">
                        @foreach($navCategories ?? [] as $cat)
                            <li>
                                <a href="{{ route('categories.show', $cat->slug) }}" class="text-neutral-400 hover:text-white transition-colors">
                                    {{ $cat->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white border-b border-neutral-800 pb-2">Informasi</h3>
                    <ul class="mt-3 space-y-2 text-xs">
                        @foreach($footerPages ?? [] as $fPage)
                            <li>
                                <a href="{{ route('pages.show', $fPage->slug) }}" class="text-neutral-400 hover:text-white transition-colors">
                                    {{ $fPage->title }}
                                </a>
                            </li>
                        @endforeach
                        <li>
                            <a href="{{ route('sitemap') }}" class="text-neutral-400 hover:text-white transition-colors">
                                Sitemap
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-neutral-800 pt-5 text-[11px] text-neutral-500">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. Hak cipta dilindungi.</p>
                <p>Berpedoman pada UU Pers No. 40 Tahun 1999 &amp; Pedoman Media Siber Dewan Pers.</p>
            </div>
        </div>
    </footer>
</body>
</html>
