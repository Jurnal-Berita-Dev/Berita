@extends('layouts.app')

@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description ?: $post->excerpt)
@section('og_type', 'article')
@section('og_image', $post->thumbnail_url)

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'NewsArticle',
    'headline' => $post->title,
    'description' => $post->excerpt,
    'image' => [$post->thumbnail_url],
    'datePublished' => $post->published_at?->toIso8601String(),
    'dateModified' => $post->updated_at?->toIso8601String(),
    'author' => [
        '@type' => 'Person',
        'name' => $post->author?->name ?? 'Redaksi',
    ],
    'publisher' => [
        '@type' => 'Organization',
        'name' => $siteSettings?->site_name ?? config('app.name'),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-xs text-neutral-500">
        <a href="{{ route('home') }}" class="hover:text-[#cc0000]">Home</a>
        <span>/</span>
        <a href="{{ route('categories.show', $post->category->slug) }}" class="font-bold text-[#cc0000] hover:underline">
            {{ $post->category->name }}
        </a>
        <span>/</span>
        <span class="text-neutral-700 line-clamp-1">{{ $post->title }}</span>
    </nav>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        <article class="lg:col-span-8">
            <header>
                <div class="mb-2 flex items-center gap-2 text-xs">
                    <a
                        href="{{ route('categories.show', $post->category->slug) }}"
                        class="font-bold uppercase tracking-wide text-[#cc0000] hover:underline"
                    >
                        {{ $post->category->name }}
                    </a>
                    @if($post->is_breaking)
                        <span class="bg-[#cc0000] px-1.5 py-0.5 text-[10px] font-bold uppercase text-white">Terkini</span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-[34px] font-black leading-[1.18] tracking-[-0.02em] text-[#111111]">
                    {{ $post->title }}
                </h1>

                @if($post->excerpt)
                    <p class="mt-3 text-base leading-relaxed text-neutral-600">
                        {{ $post->excerpt }}
                    </p>
                @endif

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-y border-neutral-200 py-3 text-xs text-neutral-600">
                    <div>
                        <span class="font-bold text-[#111111]">{{ $post->author?->name ?? 'Tim Redaksi' }}</span>
                        @if($post->editor)
                            <span class="text-neutral-400"> | Editor: {{ $post->editor->name }}</span>
                        @endif
                        <div class="mt-0.5 text-neutral-500">
                            {{ $post->published_at?->translatedFormat('l, d F Y H:i') }} WIB
                        </div>
                    </div>

                    <div class="flex items-center gap-3 text-neutral-500">
                        <span>{{ $post->reading_time }} menit baca</span>
                        <span>&bull;</span>
                        <span>{{ number_format($post->views_count, 0, ',', '.') }} dibaca</span>
                    </div>
                </div>
            </header>

            <!-- Featured Image -->
            <figure class="my-5">
                <div class="overflow-hidden bg-neutral-100 aspect-video rounded-xs">
                    <img
                        src="{{ $post->thumbnail_url }}"
                        alt="{{ $post->title }}"
                        class="h-full w-full object-cover"
                    >
                </div>
                @if($post->thumbnail_caption)
                    <figcaption class="mt-2 text-xs text-neutral-500 border-l-2 border-[#cc0000] pl-2.5">
                        {{ $post->thumbnail_caption }}
                    </figcaption>
                @endif
            </figure>

            <!-- Article Content (with automatic In-Article Ad after paragraph 3) -->
            <div class="prose prose-neutral max-w-none text-[16px] leading-[1.75] text-[#1a1a1a] prose-headings:font-bold prose-a:text-[#cc0000]">
                {!! $renderedContent !!}
            </div>

            <!-- Tags -->
            @if($post->tags->isNotEmpty())
                <div class="mt-8 border-t border-neutral-200 pt-4">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="text-xs font-bold uppercase tracking-wide text-neutral-500 mr-1">Topik:</span>
                        @foreach($post->tags as $tag)
                            <a
                                href="{{ route('tags.show', $tag->slug) }}"
                                class="border border-neutral-300 bg-white px-2.5 py-1 text-xs font-medium text-neutral-700 hover:border-[#cc0000] hover:text-[#cc0000] transition-colors"
                            >
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Share Bar -->
            @php
                $shareUrl = urlencode(url()->current());
                $shareText = urlencode($post->title);
            @endphp
            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-y border-neutral-200 bg-neutral-50 px-4 py-3">
                <span class="text-xs font-bold uppercase tracking-wide text-neutral-700">Bagikan:</span>
                <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                    <a
                        href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="bg-[#25D366] px-3 py-1.5 text-white hover:opacity-90"
                    >
                        WhatsApp
                    </a>
                    <a
                        href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="bg-[#1877F2] px-3 py-1.5 text-white hover:opacity-90"
                    >
                        Facebook
                    </a>
                    <a
                        href="https://twitter.com/intent/tweet?text={{ $shareText }}&url={{ $shareUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="bg-[#111111] px-3 py-1.5 text-white hover:opacity-90"
                    >
                        X
                    </a>
                    <button
                        type="button"
                        data-copy-url="{{ url()->current() }}"
                        class="border border-neutral-300 bg-white px-3 py-1.5 text-neutral-700 hover:bg-neutral-100"
                    >
                        <span data-copy-label>Salin Link</span>
                    </button>
                </div>
            </div>

            <!-- Author Box -->
            @if($post->author)
                <div class="mt-6 flex items-start gap-3.5 border border-neutral-200 bg-white p-4">
                    <img
                        src="{{ $post->author->avatar_url }}"
                        alt="{{ $post->author->name }}"
                        class="h-11 w-11 shrink-0 rounded-full object-cover"
                    >
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wide text-neutral-500">Pewarta</div>
                        <div class="text-sm font-bold text-[#111111]">{{ $post->author->name }}</div>
                        @if($post->author->bio)
                            <p class="mt-1 text-xs leading-relaxed text-neutral-600">{{ $post->author->bio }}</p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Berita Terkait -->
            @if($relatedPosts->isNotEmpty())
                <section class="mt-8">
                    <div class="mb-4 border-t-2 border-[#cc0000] pt-2">
                        <h2 class="text-base font-black tracking-tight text-[#111111] uppercase">Berita Terkait</h2>
                    </div>
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        @foreach($relatedPosts as $related)
                            <x-post-card :post="$related" variant="grid" />
                        @endforeach
                    </div>
                </section>
            @endif
        </article>

        <div class="lg:col-span-4 lg:border-l lg:border-neutral-200 lg:pl-7">
            <x-sidebar />
        </div>
    </div>
@endsection
