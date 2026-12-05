
@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#f8f7f2]">

    {{-- =====================================================
         COMPACT CATEGORY TOOLBAR
    ====================================================== --}}
    {{-- <section class="border-b border-rose-100 bg-white"> --}}
        <section class="top-0 z-40 border-b border-[#dde4dd] bg-[#fbfbf7] shadow-sm lg:static">

    <div class="mx-auto relative flex max-w-[1600px] items-center gap-3 px-4 py-3 sm:px-6 lg:px-8 lg:py-6">

        {{-- BREADCRUMB + MOBILE TITLE --}}
        <div class="min-w-0">

            <nav class="mb-1 hidden items-center gap-2 text-xs text-slate-400 sm:flex">
                <a href="{{ route('home') }}" class="hover:text-rose-600">Home</a>
                <span>/</span>

                @if ($category->parent)
                    <a href="{{ route('categories.show', ['category' => $category->parent->slug]) }}"
                       class="hover:text-rose-600">
                        {{ $category->parent->name }}
                    </a>
                    <span>/</span>
                @endif

                <span class="font-semibold text-rose-500">
                    {{ $category->name }}
                </span>
            </nav>

            {{-- Mobile Category Title --}}
            <div class="lg:hidden">
                <h1 class="truncate text-lg font-extrabold text-slate-800 sm:text-xl">
                    {{ $category->name }}
                </h1>

                <p class="text-xs text-slate-500">
                    {{ $products->total() }}
                    {{ \Illuminate\Support\Str::plural('product', $products->total()) }}
                </p>
            </div>

        </div>

        {{-- DESKTOP CENTER TITLE --}}
        {{-- <div class="absolute left-1/2 hidden -translate-x-1/2 text-center lg:block"> --}}
            <div class="absolute left-1/2 hidden min-w-[300px] -translate-x-1/2 rounded-2xl border border-[#dde5dc] bg-[#eef2ed] px-8 py-3 text-center lg:block">
            <h1 class="text-xl font-extrabold text-slate-800">
                {{ $category->name }}
            </h1>

            <p class="text-xs text-slate-500">
                {{ $products->total() }}
                {{ \Illuminate\Support\Str::plural('product', $products->total()) }}
            </p>
        </div>

        {{-- MOBILE CATEGORY BUTTON --}}
        {{-- <button
            type="button"
            id="open-category-menu"
            class="ml-auto inline-flex shrink-0 items-center gap-2 rounded-xl bg-rose-50 px-3 py-2.5 text-sm font-bold text-rose-600 transition hover:bg-rose-100 lg:hidden"
            aria-controls="mobile-category-drawer"
            aria-expanded="false">

            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>

            Categories
        </button> --}}

    </div>

</section>


    {{-- =====================================================
         DESKTOP SIDEBAR + PRODUCT COLLECTION
    ====================================================== --}}
    {{-- <section class="mx-auto max-w-[1600px] px-4 py-4 sm:px-6 lg:px-8"> --}}

        <section class="mx-auto max-w-[1600px] px-4 pt-4 pb-0 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 gap-5 lg:h-[calc(100dvh-11rem)] lg:min-h-[450px] lg:grid-cols-[240px_minmax(0,1fr)]">

            {{-- DESKTOP SIDEBAR --}}
            <aside class="hidden min-h-0 lg:block">

                <div class="h-full overflow-y-auto overscroll-contain rounded-2xl border border-[#e1e5df] bg-[#fffefa] p-4 shadow-[0_8px_24px_rgba(38,49,45,0.04)]">

                    <h2 class="mb-4 border-b border-slate-100 pb-3 text-base font-extrabold text-slate-800">
                        Shop Categories
                    </h2>

                    <nav class="space-y-1">

                        @foreach ($categories as $sidebarCategory)

                            <div>

                                <a href="{{ route('categories.show', ['category' => $sidebarCategory->slug]) }}"
                                   class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-semibold transition
                                   {{ $category->id === $sidebarCategory->id || $category->parent_id === $sidebarCategory->id
                                        ? 'bg-[#eef2ed] text-[#2f5d50]'
                                        : 'text-slate-600 hover:bg-slate-50 hover:text-rose-600' }}">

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


            {{-- PRODUCT COLLECTION --}}
            <div class="min-w-0 lg:min-h-0">

                <div class="rounded-2xl border border-[#e1e5df] bg-[#fffefa] p-4 shadow-[0_8px_24px_rgba(38,49,45,0.04)] sm:p-5 lg:h-full lg:overflow-y-auto lg:overscroll-contain">

                    {{-- <div class="mb-5 flex items-center justify-between border-b border-slate-100 pb-4">

                        <div>
                            <h2 class="text-lg font-extrabold text-slate-800">
                                {{ $category->name }}
                            </h2>

                            <p class="mt-1 text-xs text-slate-500">
                                Showing {{ $products->count() }} of {{ $products->total() }} products
                            </p>
                        </div>

                    </div> --}}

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

                            <h3 class="text-lg font-bold text-slate-800">
                                No products found
                            </h3>

                            <p class="mt-2 text-sm text-slate-500">
                                There are currently no products in this category.
                            </p>

                            <a href="{{ route('home') }}"
                               class="mt-5 inline-flex rounded-full bg-rose-500 px-6 py-3 text-sm font-bold text-white hover:bg-rose-600">
                                Explore All Products
                            </a>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
         MOBILE CATEGORY DRAWER
    ====================================================== --}}
    <div id="mobile-category-drawer"
         class="fixed inset-0 z-50 hidden lg:hidden"
         aria-hidden="true">

        {{-- Backdrop --}}
        <button type="button"
                id="close-category-backdrop"
                class="absolute inset-0 bg-slate-900/50"
                aria-label="Close categories">
        </button>

        {{-- Drawer --}}
        <div id="mobile-category-panel"
             class="absolute inset-y-0 left-0 flex w-[85%] max-w-sm -translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300">

            {{-- Drawer Header --}}
            <div class="flex items-center justify-between border-b border-rose-100 px-5 py-4">

                <div>
                    <h2 class="text-lg font-extrabold text-slate-800">
                        Shop Categories
                    </h2>
                    <p class="text-xs text-slate-500">
                        Explore our collection
                    </p>
                </div>

                <button type="button"
                        id="close-category-menu"
                        class="grid h-9 w-9 place-items-center rounded-full bg-slate-100 text-slate-600 hover:bg-rose-50 hover:text-rose-600"
                        aria-label="Close category menu">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/>
                    </svg>

                </button>

            </div>

            {{-- Scrollable Mobile Categories --}}
            <nav class="flex-1 overflow-y-auto overscroll-contain p-4">

                @foreach ($categories as $sidebarCategory)

                    <div class="mb-2">

                        <a href="{{ route('categories.show', ['category' => $sidebarCategory->slug]) }}"
                           class="flex items-center justify-between rounded-lg px-3 py-3 text-sm font-semibold transition
                           {{ $category->id === $sidebarCategory->id || $category->parent_id === $sidebarCategory->id
                                ? 'bg-rose-50 text-rose-600'
                                : 'text-slate-600 hover:bg-slate-50 hover:text-rose-600' }}">

                            <span>{{ $sidebarCategory->name }}</span>

                            @if ($sidebarCategory->children->isNotEmpty())
                                <span class="text-slate-400">+</span>
                            @endif

                        </a>

                        @if ($sidebarCategory->children->isNotEmpty())

                            <div class="ml-3 mt-1 space-y-1 border-l-2 border-rose-100 pl-3">

                                @foreach ($sidebarCategory->children as $child)

                                    <a href="{{ route('categories.show', ['category' => $child->slug]) }}"
                                       class="block rounded-md px-3 py-2.5 text-xs font-medium transition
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

    </div>

</div>

@endsection


@push('scripts')
<script>
  
document.addEventListener('DOMContentLoaded', function () {

    const openButton = document.getElementById('open-category-menu');
    const headerCategoryButton = document.getElementById('header-category-toggle');

    const closeButton = document.getElementById('close-category-menu');
    const backdrop = document.getElementById('close-category-backdrop');

    const drawer = document.getElementById('mobile-category-drawer');
    const panel = document.getElementById('mobile-category-panel');

    if (!drawer || !panel || !closeButton || !backdrop) {
        return;
    }

    function openDrawer() {

        drawer.classList.remove('hidden');
        drawer.setAttribute('aria-hidden', 'false');

        openButton?.setAttribute('aria-expanded', 'true');
        headerCategoryButton?.setAttribute('aria-expanded', 'true');

        document.body.classList.add('overflow-hidden');

        requestAnimationFrame(function () {
            panel.classList.remove('-translate-x-full');
        });
    }

    function closeDrawer() {

        panel.classList.add('-translate-x-full');

        drawer.setAttribute('aria-hidden', 'true');

        openButton?.setAttribute('aria-expanded', 'false');
        headerCategoryButton?.setAttribute('aria-expanded', 'false');

        document.body.classList.remove('overflow-hidden');

        setTimeout(function () {
            drawer.classList.add('hidden');
        }, 300);
    }

    // Both buttons open the same drawer
    openButton?.addEventListener('click', openDrawer);
    headerCategoryButton?.addEventListener('click', openDrawer);

    closeButton.addEventListener('click', closeDrawer);
    backdrop.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !drawer.classList.contains('hidden')) {
            closeDrawer();
        }
    });

});




// add item on card without reload

document.addEventListener('submit', async function (event) {

    const form = event.target.closest('.ajax-add-to-cart');

    if (!form) return;

    // Prevent normal page refresh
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

        // Update cart count if an element with this ID exists
      const cartCount = document.getElementById('cart-count');

if (cartCount) {
    cartCount.textContent = data.cartCount;

    // Hide the badge if the cart is empty
    cartCount.classList.toggle('hidden', data.cartCount === 0);
}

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



