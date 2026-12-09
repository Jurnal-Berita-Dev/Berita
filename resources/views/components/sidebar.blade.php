<aside class="space-y-8">
    <x-ad-slot position="sidebar_top" />

    <section>
        <div class="mb-4 flex items-center justify-between border-t-2 border-[#cc0000] pt-2">
            <h2 class="text-base font-black tracking-tight text-[#111111] uppercase">Terpopuler</h2>
        </div>

        <ol class="divide-y divide-neutral-200">
            @forelse($popularPosts ?? [] as $popular)
                <li class="group flex items-start gap-3 py-3 first:pt-0 last:pb-0">
                    <span class="text-xl font-black leading-none tabular-nums {{ $loop->first ? 'text-[#cc0000]' : 'text-neutral-300' }} w-6 shrink-0">
                        {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('posts.show', $popular->slug) }}" class="text-sm font-bold leading-snug text-[#111111] group-hover:text-[#cc0000] transition-colors line-clamp-2">
                            {{ $popular->title }}
                        </a>
                        <div class="mt-1 flex items-center gap-1.5 text-[11px] text-neutral-500">
                            <span class="font-bold uppercase text-[#cc0000]">{{ $popular->category->name }}</span>
                            <span>&bull;</span>
                            <span>{{ $popular->published_at?->diffForHumans() }}</span>
                        </div>
                    </div>
                </li>
            @empty
                <li class="py-2 text-xs text-neutral-500">Belum ada berita populer.</li>
            @endforelse
        </ol>
    </section>

    <x-ad-slot position="sidebar_bottom" />

    @if(($popularTags ?? collect())->isNotEmpty())
        <section>
            <div class="mb-3 border-t-2 border-neutral-900 pt-2">
                <h2 class="text-base font-black tracking-tight text-[#111111] uppercase">Topik Terkait</h2>
            </div>
            <div class="flex flex-wrap gap-1.5">
                @foreach($popularTags as $tag)
                    <a
                        href="{{ route('tags.show', $tag->slug) }}"
                        class="border border-neutral-300 bg-white px-2.5 py-1 text-xs font-medium text-neutral-700 hover:border-[#cc0000] hover:text-[#cc0000] transition-colors"
                    >
                        #{{ $tag->name }}
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</aside>
