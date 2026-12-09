@props([
    'post',
    'variant' => 'grid', // grid | horizontal | compact
])

@if($variant === 'horizontal')
    <article class="group flex flex-col sm:flex-row gap-4 border-b border-neutral-200 pb-4 last:border-b-0 last:pb-0">
        <a href="{{ route('posts.show', $post->slug) }}" class="sm:w-52 shrink-0 overflow-hidden bg-neutral-100 aspect-video rounded-xs">
            <img
                src="{{ $post->thumbnail_url }}"
                alt="{{ $post->title }}"
                class="h-full w-full object-cover transition-opacity duration-200 group-hover:opacity-90"
                loading="lazy"
            >
        </a>
        <div class="flex flex-1 flex-col justify-center min-w-0">
            <div class="mb-1 flex items-center gap-2 text-[11px]">
                <a
                    href="{{ route('categories.show', $post->category->slug) }}"
                    class="font-bold uppercase tracking-wide text-[#cc0000] hover:underline"
                >
                    {{ $post->category->name }}
                </a>
                <span class="text-neutral-300">&bull;</span>
                <span class="text-neutral-500">{{ $post->published_at?->diffForHumans() }}</span>
            </div>
            <h3 class="text-[17px] font-bold leading-snug tracking-[-0.01em] text-[#111111] group-hover:text-[#cc0000] transition-colors">
                <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
            </h3>
            @if($post->excerpt)
                <p class="mt-1.5 text-[13px] leading-relaxed text-neutral-600 line-clamp-2">{{ $post->excerpt }}</p>
            @endif
        </div>
    </article>
@elseif($variant === 'compact')
    <article class="group flex gap-3 items-start border-b border-neutral-200 pb-3 last:border-b-0 last:pb-0">
        <a href="{{ route('posts.show', $post->slug) }}" class="w-24 shrink-0 overflow-hidden bg-neutral-100 aspect-video rounded-xs">
            <img
                src="{{ $post->thumbnail_url }}"
                alt="{{ $post->title }}"
                class="h-full w-full object-cover"
                loading="lazy"
            >
        </a>
        <div class="min-w-0 flex-1">
            <span class="block text-[10px] font-bold uppercase tracking-wide text-[#cc0000]">
                {{ $post->category->name }}
            </span>
            <h4 class="mt-0.5 text-sm font-bold leading-snug text-[#111111] group-hover:text-[#cc0000] line-clamp-2">
                <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
            </h4>
            <span class="mt-1 block text-[11px] text-neutral-500">{{ $post->published_at?->diffForHumans() }}</span>
        </div>
    </article>
@else
    <article class="group flex flex-col">
        <a href="{{ route('posts.show', $post->slug) }}" class="overflow-hidden bg-neutral-100 aspect-video rounded-xs">
            <img
                src="{{ $post->thumbnail_url }}"
                alt="{{ $post->title }}"
                class="h-full w-full object-cover transition-opacity duration-200 group-hover:opacity-90"
                loading="lazy"
            >
        </a>
        <div class="pt-2.5">
            <div class="flex items-center gap-2 text-[11px]">
                <a href="{{ route('categories.show', $post->category->slug) }}" class="font-bold uppercase tracking-wide text-[#cc0000]">
                    {{ $post->category->name }}
                </a>
                <span class="text-neutral-300">&bull;</span>
                <span class="text-neutral-500">{{ $post->published_at?->diffForHumans() }}</span>
            </div>
            <h3 class="mt-1 text-[15px] font-bold leading-snug tracking-[-0.01em] text-[#111111] group-hover:text-[#cc0000] transition-colors line-clamp-2">
                <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
            </h3>
        </div>
    </article>
@endif
