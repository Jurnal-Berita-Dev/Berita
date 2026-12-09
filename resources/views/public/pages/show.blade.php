@extends('layouts.app')

@section('title', $page->title)
@section('meta_description', $page->meta_description ?: $page->title)

@section('content')
    <nav aria-label="Breadcrumb" class="mb-4 flex items-center gap-2 text-xs text-neutral-500">
        <a href="{{ route('home') }}" class="hover:text-[#cc0000]">Home</a>
        <span>/</span>
        <span class="text-neutral-800 font-medium">{{ $page->title }}</span>
    </nav>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <article>
                <header class="border-b-2 border-[#cc0000] pb-3 mb-6">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#cc0000]">Informasi Resmi</span>
                    <h1 class="mt-1 text-2xl sm:text-3xl font-black tracking-tight text-[#111111]">{{ $page->title }}</h1>
                </header>

                <div class="prose prose-neutral max-w-none text-[15px] leading-[1.75] prose-headings:font-bold prose-a:text-[#cc0000]">
                    {!! $page->content !!}
                </div>
            </article>
        </div>

        <div class="lg:col-span-4 lg:border-l lg:border-neutral-200 lg:pl-7">
            <x-sidebar />
        </div>
    </div>
@endsection
