@extends('layouts.app')

@section('title', $query !== '' ? 'Hasil Pencarian: ' . $query : 'Indeks & Pencarian Berita')

@section('content')
    <div class="mb-6 border-b border-neutral-200 pb-5">
        <h1 class="text-2xl font-black tracking-tight text-[#111111] uppercase">Indeks &amp; Pencarian</h1>
        <form action="{{ route('search.index') }}" method="GET" class="mt-4 grid grid-cols-1 gap-2.5 sm:grid-cols-12">
            <div class="sm:col-span-6">
                <input
                    type="search"
                    name="q"
                    value="{{ $query }}"
                    placeholder="Masukkan kata kunci berita..."
                    class="w-full border border-neutral-300 px-3.5 py-2 text-sm text-neutral-900 focus:border-[#cc0000] focus:outline-none"
                >
            </div>
            <div class="sm:col-span-4">
                <select
                    name="kategori"
                    class="w-full border border-neutral-300 bg-white px-3.5 py-2 text-sm text-neutral-900 focus:border-[#cc0000] focus:outline-none"
                >
                    <option value="">Semua Kategori</option>
                    @foreach($navCategories ?? [] as $cat)
                        <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <button
                    type="submit"
                    class="w-full bg-[#cc0000] px-4 py-2 text-sm font-bold uppercase tracking-wide text-white hover:bg-red-800 transition-colors"
                >
                    Cari
                </button>
            </div>
        </form>

        @if($query !== '' || $categorySlug !== '')
            <p class="mt-3 text-xs text-neutral-500">
                Menampilkan <strong>{{ $posts->total() }}</strong> berita
                @if($query !== '') untuk kata kunci "<strong>{{ $query }}</strong>"@endif.
            </p>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="space-y-4">
                @forelse($posts as $post)
                    <x-post-card :post="$post" variant="horizontal" />
                @empty
                    <div class="py-12 text-center">
                        <p class="text-sm font-bold text-neutral-700">Tidak ada berita yang ditemukan.</p>
                        <p class="mt-1 text-xs text-neutral-500">Coba kata kunci lain atau pilih semua kategori.</p>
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
