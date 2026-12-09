@extends('layouts.app')

@section('title', 'Rubrik ' . $category->name)
@section('meta_description', $category->description ?: 'Kumpulan berita terbaru kategori ' . $category->name)

@section('content')
    <div class="mb-6 border-b-2 border-[#cc0000] pb-4">
        <span class="text-[11px] font-bold uppercase tracking-wider text-[#cc0000]">Kanal Berita</span>
        <h1 class="mt-0.5 text-2xl sm:text-3xl font-black tracking-tight text-[#111111] uppercase">{{ $category->name }}</h1>
        @if($category->description)
            <p class="mt-2 text-sm text-neutral-600 max-w-3xl">{{ $category->description }}</p>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="space-y-4">
                @forelse($posts as $post)
                    <x-post-card :post="$post" variant="horizontal" />
                @empty
                    <div class="py-10 text-center text-sm text-neutral-500">
                        Belum ada berita pada kategori ini.
                    </div>
                @endforelse

                @if($posts->hasPages())
                    <div class="mt-6 border-t border-neutral-200 pt-4">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-4 lg:border-l lg:border-neutral-200 lg:pl-7">
            <x-sidebar />
        </div>
    </div>
@endsection
