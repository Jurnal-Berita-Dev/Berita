<div class="ad-slot {{ $wrapperClass ?? '' }}">
    <div class="relative overflow-hidden border border-neutral-200 bg-neutral-50">
        <span class="block bg-neutral-100 px-2 py-0.5 text-[10px] font-medium tracking-wider text-neutral-400 uppercase text-right border-b border-neutral-200">
            Advertisement
        </span>

        @if($ad->type === \App\Models\Ad::TYPE_SCRIPT && $ad->script_code)
            <div class="p-2 text-center">
                {!! $ad->script_code !!}
            </div>
        @elseif($ad->image_url)
            <a
                href="{{ route('ads.click', $ad) }}"
                @if($ad->open_new_tab) target="_blank" rel="noopener noreferrer sponsored" @endif
                class="block"
            >
                <img
                    src="{{ $ad->image_url }}"
                    alt="{{ $ad->alt_text ?: $ad->name }}"
                    class="w-full h-auto object-cover"
                    loading="lazy"
                >
            </a>
        @endif
    </div>
</div>
