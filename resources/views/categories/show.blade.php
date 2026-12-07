@extends('layouts.app')

@section('content')
    <div class="min-h-[65vh] bg-[#f8f7f2]">
        <section class="border-b border-[#dde4dd] bg-[#fbfbf7]">
            <div class="mx-auto max-w-[1600px] px-4 py-5 sm:px-6 lg:px-8 lg:py-7">
                <nav class="mb-3 flex items-center gap-2 text-xs font-medium text-slate-400" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-[#2f5d50]">Home</a>
                    <span aria-hidden="true">/</span>
                    @if ($category->parent)
                        <a href="{{ route('categories.show', ['category' => $category->parent->slug]) }}" class="hover:text-[#2f5d50]">
                            {{ $category->parent->name }}
                        </a>
                        <span aria-hidden="true">/</span>
                    @endif
                    <span class="font-bold text-[#a75d43]">{{ $category->name }}</span>
                </nav>

                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div class="min-w-0">
                        {{-- <p class="text-xs font-extrabold uppercase tracking-[.18em] text-[#a75d43]"> ig discoveries</p> --}}
                        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#26312d] sm:text-3xl lg:text-4xl">
                            {{ $category->name }}
                        </h1>
                        @if ($category->description)
                            <p class="mt-2 max-w-2xl text-sm leading-6 text-[#69756f] sm:text-base">
                                {{ $category->description }}
                            </p>
                        @endif
                    </div>
                    <span class="rounded-full border border-[#dde5dc] bg-[#eef2ed] px-4 py-2 text-sm font-bold text-[#2f5d50]">
                        {{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}
                    </span>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-[1600px] px-4 py-5 sm:px-6 lg:px-8 lg:py-8">
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-[240px_minmax(0,1fr)]">
                <aside class="hidden lg:block">
                    <div class="sticky top-36 rounded-2xl border border-[#e1e5df] bg-[#fffefa] p-4 shadow-[0_8px_24px_rgba(38,49,45,0.04)]">
                        <h2 class="mb-4 border-b border-slate-100 pb-3 text-base font-extrabold text-slate-800">
                            Shop categories
                        </h2>
                        <nav class="space-y-1" aria-label="Shop categories">
                            @foreach ($categories as $sidebarCategory)
                                <div>
                                    <a href="{{ route('categories.show', ['category' => $sidebarCategory->slug]) }}"
                                        class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-semibold transition
                                        {{ $category->id === $sidebarCategory->id || $category->parent_id === $sidebarCategory->id
                                            ? 'bg-[#eef2ed] text-[#2f5d50]'
                                            : 'text-slate-600 hover:bg-slate-50 hover:text-[#a75d43]' }}">
                                        <span>{{ $sidebarCategory->name }}</span>
                                        @if ($sidebarCategory->children->isNotEmpty())
                                            <span class="text-slate-400">+</span>
                                        @endif
                                    </a>
                                    @if ($sidebarCategory->children->isNotEmpty())
                                        <div class="ml-3 mt-1 space-y-1 border-l-2 border-rose-100 pl-3">
                                            @foreach ($sidebarCategory->children as $child)
                                                <a href="{{ route('categories.show', ['category' => $child->slug]) }}"
                                                    class="block rounded-md px-3 py-2 text-xs font-medium transition
                                                    {{ $category->id === $child->id
                                                        ? 'bg-rose-50 text-rose-600'
                                                        : 'text-slate-500 hover:bg-slate-50 hover:text-rose-600' }}">
                                                    {{ $child->name }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </nav>
                    </div>
                </aside>

                <div class="min-w-0 rounded-2xl border border-[#e1e5df] bg-[#fffefa] p-4 shadow-[0_8px_24px_rgba(38,49,45,0.04)] sm:p-5">
                    <div class="mb-5 flex flex-wrap items-end justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h2 class="text-lg font-extrabold text-slate-800">{{ $category->name }} collection</h2>
                            <p class="mt-1 text-xs font-medium text-slate-500">
                                Showing {{ $products->count() }} of {{ $products->total() }} products
                            </p>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('categories.show', ['category' => $category->slug]) }}"
                        class="mb-6 rounded-2xl border border-[#e1e5df] bg-[#f8f9f5] p-4 sm:p-5">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-extrabold text-[#26312d]">Find your perfect pick</h3>
                                <p class="mt-1 text-xs text-[#69756f]">Refine this collection to match your needs.</p>
                            </div>
                            @if (request()->query())
                                <a href="{{ route('categories.show', ['category' => $category->slug]) }}"
                                    class="text-xs font-bold text-[#a75d43] hover:text-[#8f4c38]">Clear filters</a>
                            @endif
                        </div>

                        <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
                            <div class="grid gap-3 sm:grid-cols-[minmax(180px,1fr)_auto_auto] sm:items-end">
                                <label class="block">
                                    <span class="mb-1.5 block text-xs font-bold text-slate-600">Sort by</span>
                                    <select name="sort"
                                        class="h-11 w-full rounded-xl border border-[#dce3db] bg-white px-3 text-sm font-semibold text-[#26312d]">
                                        <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Newest arrivals</option>
                                        <option value="price_low" @selected(($filters['sort'] ?? '') === 'price_low')>Price: low to high</option>
                                        <option value="price_high" @selected(($filters['sort'] ?? '') === 'price_high')>Price: high to low</option>
                                    </select>
                                </label>

                                <label class="flex min-h-11 items-center gap-2 rounded-xl border border-[#dce3db] bg-white px-3 text-sm font-semibold text-[#45524b]">
                                    <input type="checkbox" name="available" value="1" @checked((bool) ($filters['available'] ?? false))
                                        class="h-4 w-4 rounded border-slate-300 text-[#2f5d50] focus:ring-[#2f5d50]/20">
                                    In stock
                                </label>

                                <label class="flex min-h-11 items-center gap-2 rounded-xl border border-[#dce3db] bg-white px-3 text-sm font-semibold text-[#45524b]">
                                    <input type="checkbox" name="on_sale" value="1" @checked((bool) ($filters['on_sale'] ?? false))
                                        class="h-4 w-4 rounded border-slate-300 text-[#2f5d50] focus:ring-[#2f5d50]/20">
                                    On sale
                                </label>
                            </div>

                            <button type="submit"
                                class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-[#2f5d50] px-5 text-sm font-extrabold text-white transition hover:bg-[#244b40]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M7 12h10m-7 6h4"/>
                                </svg>
                                Apply filters
                            </button>
                        </div>
                    </form>

                    @if ($products->isNotEmpty())
                        <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-3 2xl:grid-cols-4">
                            @include('partials.product-items', ['products' => $products])
                        </div>
                        @if ($products->hasPages())
                            <div class="mt-8 border-t border-slate-100 pt-6">
                                {{ $products->links() }}
                            </div>
                        @endif
                    @else
                        <div class="rounded-xl border border-dashed border-rose-200 bg-rose-50/30 px-5 py-16 text-center">
                            <h3 class="text-lg font-bold text-slate-800">No products found</h3>
                            <p class="mt-2 text-sm text-slate-500">Try removing a filter or explore our full collection.</p>
                            <a href="{{ route('home') }}"
                                class="mt-5 inline-flex rounded-full bg-[#2f5d50] px-6 py-3 text-sm font-bold text-white hover:bg-[#244b40]">
                                Explore all products
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('submit', async function (event) {
            const form = event.target.closest('.ajax-add-to-cart');

            if (!form) {
                return;
            }

            event.preventDefault();

            const button = form.querySelector('button[type="submit"]');
            const message = form.querySelector('.cart-message');
            const originalText = button.textContent;

            button.disabled = true;
            button.textContent = 'Adding...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Could not add product.');
                }

                message.textContent = data.message;
                button.textContent = 'Added ✓';

                document.querySelectorAll('[data-cart-count]').forEach(cartCount => {
                    cartCount.textContent = data.cartCount;
                    cartCount.classList.toggle('hidden', data.cartCount === 0);
                });
            } catch (error) {
                message.textContent = error.message;
                message.classList.remove('text-emerald-600');
                message.classList.add('text-rose-600');
                button.textContent = originalText;
            } finally {
                button.disabled = false;

                if (button.textContent === 'Added ✓') {
                    setTimeout(() => {
                        button.textContent = originalText;
                        message.textContent = '';
                    }, 2000);
                }
            }
        });
    </script>
@endpush
