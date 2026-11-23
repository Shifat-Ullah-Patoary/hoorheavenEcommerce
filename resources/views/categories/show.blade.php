@extends('layouts.app')

@section('content')
    <section class="mx-auto max-w-7xl py-10 sm:py-14">
        <div class="mb-8 flex flex-col gap-5 border-b border-rose-100 pb-7 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('home') }}" class="text-sm font-semibold text-rose-600 hover:text-rose-700">Home</a>
                @if ($category->parent)
                    <span class="px-1 text-slate-400">/</span>
                    <a href="{{ route('categories.show', ['category' => $category->parent->slug]) }}"
                        class="text-sm font-semibold text-rose-600 hover:text-rose-700">{{ $category->parent->name }}</a>
                @endif
                <p class="mt-4 text-xs font-extrabold uppercase tracking-[.18em] text-rose-500">Shop by category</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-800 sm:text-4xl">{{ $category->name }}</h1>
                @if ($category->description)
                    <p class="mt-3 max-w-2xl whitespace-pre-line text-slate-600">{{ $category->description }}</p>
                @endif
            </div>
            <span class="shrink-0 rounded-full bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-600">
                {{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @include('partials.product-items', ['products' => $products])
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </section>
@endsection
