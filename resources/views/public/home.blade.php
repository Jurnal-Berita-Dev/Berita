@extends('layouts.app')

@section('content')
    <!-- Headline Grid (CNN Indonesia Editorial Layout) -->
    @if($mainHeadline)
        <section class="mb-7 border-b border-neutral-200 pb-7">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <!-- Utama (8 cols) -->
                <article class="group lg:col-span-8">
                    <a href="{{ route('posts.show', $mainHeadline->slug) }}" class="block overflow-hidden bg-neutral-100 aspect-video rounded-xs">
                        <img
                            src="{{ $mainHeadline->thumbnail_url }}"
                            alt="{{ $mainHeadline->title }}"
                            class="h-full w-full object-cover transition-opacity duration-200 group-hover:opacity-95"
                        >
                    </a>
                    <div class="pt-3.5">
                        <div class="flex items-center gap-2 text-xs">
                            <a href="{{ route('categories.show', $mainHeadline->category->slug) }}" class="font-bold uppercase tracking-wide text-[#cc0000] hover:underline">
                                {{ $mainHeadline->category->name }}
                            </a>
                            <span class="text-neutral-300">&bull;</span>
                            <span class="text-neutral-500">{{ $mainHeadline->published_at?->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        <h1 class="mt-1.5 text-2xl sm:text-[32px] font-black leading-[1.18] tracking-[-0.02em] text-[#111111] group-hover:text-[#cc0000] transition-colors">
                            <a href="{{ route('posts.show', $mainHeadline->slug) }}">{{ $mainHeadline->title }}</a>
                        </h1>
                        @if($mainHeadline->excerpt)
                            <p class="mt-2 text-sm sm:text-[15px] leading-relaxed text-neutral-600 line-clamp-2">
                                {{ $mainHeadline->excerpt }}
                            </p>
                        @endif
                    </div>
                </article>

                <!-- Berita Utama Lainnya (4 cols) -->
                <div class="lg:col-span-4 border-t-2 border-neutral-900 pt-2.5 lg:border-t-0 lg:pt-0 lg:border-l lg:border-neutral-200 lg:pl-6">
                    <div class="mb-3 flex items-center justify-between border-b border-neutral-200 pb-2">
                        <h2 class="text-sm font-black uppercase tracking-wide text-[#111111]">Berita Utama</h2>
                    </div>

                    <div class="divide-y divide-neutral-200">
                        @foreach($subHeadlines as $sub)
                            <article class="group py-3.5 first:pt-0 last:pb-0">
                                <div class="flex gap-3 items-start">
                                    <a href="{{ route('posts.show', $sub->slug) }}" class="w-28 shrink-0 overflow-hidden bg-neutral-100 aspect-video rounded-xs">
                                        <img
                                            src="{{ $sub->thumbnail_url }}"
                                            alt="{{ $sub->title }}"
                                            class="h-full w-full object-cover"
                                        >
                                    </a>
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('categories.show', $sub->category->slug) }}" class="block text-[10px] font-bold uppercase tracking-wide text-[#cc0000]">
                                            {{ $sub->category->name }}
                                        </a>
                                        <h3 class="mt-0.5 text-sm font-bold leading-snug text-[#111111] group-hover:text-[#cc0000] transition-colors line-clamp-3">
                                            <a href="{{ route('posts.show', $sub->slug) }}">{{ $sub->title }}</a>
                                        </h3>
                                        <span class="mt-1 block text-[11px] text-neutral-500">{{ $sub->published_at?->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Below Headline Ad -->
    <div class="mb-8">
        <x-ad-slot position="below_headline" />
    </div>

    <!-- Main Two-Column Newsroom Body -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        <!-- Main Column (8 cols) -->
        <div class="space-y-10 lg:col-span-8">
            <!-- Berita Terbaru -->
            <section>
                <div class="mb-5 flex items-center justify-between border-t-2 border-[#cc0000] pt-2">
                    <h2 class="text-base font-black tracking-tight text-[#111111] uppercase">
                        Berita Terbaru
                    </h2>
                    <a href="{{ route('search.index') }}" class="text-xs font-bold text-[#cc0000] hover:underline uppercase">
                        Indeks +
                    </a>
                </div>

                <div class="space-y-4">
                    @forelse($latestPosts as $post)
                        <x-post-card :post="$post" variant="horizontal" />
                    @empty
                        <p class="text-sm text-neutral-500">Belum ada berita terbaru.</p>
                    @endforelse
                </div>

                @if($latestPosts->hasPages())
                    <div class="mt-6 border-t border-neutral-200 pt-4">
                        {{ $latestPosts->links() }}
                    </div>
                @endif
            </section>

            <!-- Category Blocks -->
            @foreach($categoryBlocks as $categoryBlock)
                <section>
                    <div class="mb-4 flex items-center justify-between border-t-2 border-neutral-900 pt-2">
                        <h2 class="text-base font-black tracking-tight text-[#111111] uppercase">
                            {{ $categoryBlock->name }}
                        </h2>
                        <a
                            href="{{ route('categories.show', $categoryBlock->slug) }}"
                            class="text-xs font-bold text-[#cc0000] hover:underline uppercase"
                        >
                            Lihat Semua +
                        </a>
                    </div>

                    <div class="grid grid-cols-1 gap-x-5 gap-y-6 sm:grid-cols-2">
                        @foreach($categoryBlock->posts as $catPost)
                            <x-post-card :post="$catPost" variant="grid" />
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        <!-- Sidebar (4 cols) -->
        <div class="lg:col-span-4 lg:border-l lg:border-neutral-200 lg:pl-7">
            <x-sidebar />
        </div>
    </div>
@endsection
