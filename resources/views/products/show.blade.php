
@extends('layouts.app')

@section('content')
    @php
        $productImages = $product->imageGallery();
        $firstImage = $productImages[0] ?? null;

        $firstImageUrl = $firstImage
            ? (filter_var($firstImage, FILTER_VALIDATE_URL)
                ? $firstImage
                : asset('storage/' . $firstImage))
            : null;
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:py-12">

        {{-- Breadcrumb --}}
        <nav class="mb-8 text-sm text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="transition hover:text-rose-500">
                Shop
            </a>
            <span class="mx-2 text-slate-300">/</span>
            <span class="font-medium text-slate-800">
                {{ $product->name }}
            </span>
        </nav>

        {{-- Product overview --}}
        <section class="grid gap-10 lg:grid-cols-2 lg:gap-16">

            {{-- LEFT: Product images --}}
            <div>
                <div class="relative overflow-hidden rounded-[2rem] border border-[#e1e5df] bg-[#f2f3ed]">
                    <div class="aspect-square">
                        @if ($firstImageUrl)
                            <img
                                id="product-main-image"
                                src="{{ $firstImageUrl }}"
                                alt="{{ $product->name }}"
                                class="h-full w-full object-contain p-6 sm:p-10"
                            >
                        @else
                            <div class="grid h-full place-items-center text-4xl font-extrabold text-[#b6c2b8]">
                                Little Nest
                            </div>
                        @endif
                    </div>

                    @if ($product->stock === 0)
                        <span class="absolute left-5 top-5 rounded-full bg-slate-800 px-4 py-2 text-xs font-bold text-white">
                            Out of stock
                        </span>
                    @endif
                </div>

                {{-- Image thumbnails --}}
                @if (count($productImages) > 1)
                    <div class="mt-5 grid grid-cols-4 gap-3 sm:grid-cols-5">
                        @foreach ($productImages as $image)
                            @php
                                $imageUrl = filter_var($image, FILTER_VALIDATE_URL)
                                    ? $image
                                    : asset('storage/' . $image);
                            @endphp

                            <button
                                type="button"
                                data-gallery-image="{{ $imageUrl }}"
                                data-gallery-alt="{{ $product->name }} photo {{ $loop->iteration }}"
                                aria-label="Show product image {{ $loop->iteration }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                class="overflow-hidden rounded-xl border-2 {{ $loop->first ? 'border-rose-400' : 'border-transparent' }} bg-rose-50 transition hover:border-rose-300"
                            >
                                <img
                                    src="{{ $imageUrl }}"
                                    alt=""
                                    class="aspect-square w-full object-cover"
                                    loading="lazy"
                                >
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- RIGHT: Product information --}}
            <div class="flex flex-col py-2 lg:py-5">

                {{-- <p class="text-xs font-extrabold uppercase tracking-[.18em] text-[#a75d43]">
                    Little Nest Baby Shop
                </p> --}}

                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    {{ $product->name }}
                </h1>

                {{-- Price --}}
                {{-- <p class="mt-6 text-3xl font-extrabold text-slate-900">
                    {{ number_format($product->price, 2) }}৳
                </p> --}}
                {{-- Price --}}
<div class="mt-6 flex flex-wrap items-center gap-3">

    @if ($product->has_discount)

        {{-- Current discounted price --}}
        <span class="text-3xl font-extrabold text-[#b85c45]">
            {{ number_format($product->current_price, 2) }}৳
        </span>

        {{-- Previous regular price --}}
        <span class="text-lg font-semibold text-slate-400 line-through">
            {{ number_format($product->price, 2) }}৳
        </span>

        {{-- Discount badge --}}
        <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-bold text-rose-600">
            {{ $product->discount_percentage }}% OFF
        </span>

    @else

        {{-- Regular price when no discount --}}
        <span class="text-3xl font-extrabold text-slate-900">
            {{ number_format($product->current_price, 2) }}৳
        </span>

    @endif

</div>

                {{-- Stock status --}}
                <div class="mt-5 flex items-center gap-2 text-sm font-semibold
                    {{ $product->stock > 0 ? 'text-emerald-700' : 'text-rose-600' }}">

                    @if (session('is_admin'))
                        <span class="text-slate-500">Stock: {{ $product->stock }} units</span>
                    @elseif ($product->stock <= 0)
                        <span class="text-rose-600">Out of stock</span>
                    @else
                        <span class="text-emerald-700">In stock</span>
                    @endif
                </div>

                {{-- Short product information --}}
                <div class="mt-7 border-y border-slate-100 py-6">
                    <p class="text-sm leading-7 text-slate-600">
                        {{ $product->short_description ?: \Illuminate\Support\Str::limit($product->description, 180) }}
                    </p>
                </div>

                {{-- Purchase form --}}
                <form method="post" action="{{ route('cart.add', $product) }}" class="mt-7">
                    @csrf

                    @if ($product->stock > 0)
                        <label for="product-quantity"
                            class="block text-sm font-bold text-slate-700">
                            Quantity
                        </label>

                        <input
                            id="product-quantity"
                            name="quantity"
                            type="number"
                            min="1"
                            max="{{ min(99, $product->stock) }}"
                            value="{{ old('quantity', 1) }}"
                            required
                            class="mt-2 w-24 rounded-xl border border-rose-200 bg-white px-3 py-3 text-center text-sm font-semibold text-slate-800 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100"
                        >

                        @error('quantity')
                            <p class="mt-2 text-sm font-semibold text-rose-600">
                                {{ $message }}
                            </p>
                        @enderror
                    @else
                        <label class="block text-sm font-bold text-slate-700">
                            Quantity
                        </label>

                        <input
                            type="number"
                            value="0"
                            disabled
                            class="mt-2 w-24 rounded-xl border border-slate-200 bg-slate-100 px-3 py-3 text-center text-sm text-slate-400"
                        >
                    @endif

                    {{-- Action buttons --}}
                    <div class="mt-7 grid gap-3 sm:grid-cols-2">

                        <button
                            type="submit"
                            @disabled($product->stock === 0)
                            class="rounded-full bg-[#b85c45] px-6 py-4 text-sm font-bold text-white shadow-sm transition hover:bg-[#9c4a37] focus:outline-none focus:ring-2 focus:ring-[#b85c45]/30 focus:ring-offset-2 disabled:cursor-not-allowed disabled:bg-slate-300"
                        >
                            Add to Cart
                        </button>

                        <button
                            type="submit"
                            formaction="{{ route('buy.now', $product) }}"
                            @disabled($product->stock === 0)
                            class="rounded-full bg-slate-900 px-6 py-4 text-sm font-bold text-white transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2 disabled:cursor-not-allowed disabled:bg-slate-300"
                        >
                            Buy Now
                        </button>

                    </div>
                </form>

                {{-- Shopping information --}}
                <div class="mt-8 space-y-3 border-t border-slate-100 pt-6">
                    <p class="flex items-center gap-3 text-sm text-slate-600">
                        <span class="text-emerald-600">✓</span>
                        Carefully packed for your little one
                    </p>

                    <p class="flex items-center gap-3 text-sm text-slate-600">
                        <span class="text-emerald-600">✓</span>
                        Delivery details confirmed after checkout
                    </p>
                </div>

            </div>
        </section>

        {{-- FULL-WIDTH PRODUCT DESCRIPTION --}}
        <section class="mt-16 border-t border-slate-200 pt-10 sm:mt-20">

            <div class="max-w-4xl">
                <p class="text-xs font-extrabold uppercase tracking-[.18em] text-rose-500">
                    Know more about this product
                </p>

                <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Product Description
                </h2>

                <div class="mt-6 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 sm:p-8">
                    <p class="whitespace-pre-line text-sm leading-8 text-slate-600 sm:text-base">
                        {{ $product->description }}
                    </p>
                </div>

            </div>
        </section>

        @if ($relatedProducts->isNotEmpty())
            <section class="mt-14 border-t border-slate-200 pt-10 sm:mt-16 sm:pt-12">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[.18em] text-[#a75d43]">Picked for you</p>
                        <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-[#26312d] sm:text-3xl">
                            Related products
                        </h2>
                        <p class="mt-2 text-sm text-[#69756f]">More lovely finds from the same collection.</p>
                    </div>
                    @if ($product->category)
                        <a href="{{ route('categories.show', ['category' => $product->category->slug]) }}"
                            class="text-sm font-bold text-[#2f5d50] hover:text-[#a75d43]">
                            View collection <span aria-hidden="true">→</span>
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-4">
                    @include('partials.product-items', ['products' => $relatedProducts])
                </div>
            </section>
        @endif

        {{-- Continue shopping --}}
        <div class="mt-12 text-center">
            <a href="{{ route('home') }}"
                class="inline-flex items-center justify-center rounded-full border border-rose-200 px-6 py-3 text-sm font-bold text-slate-700 transition hover:border-rose-400 hover:text-rose-500">
                ← Continue Shopping
            </a>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-gallery-image]').forEach((thumbnail) => {
            thumbnail.addEventListener('click', () => {
                const mainImage = document.getElementById('product-main-image');
                if (!mainImage) return;

                mainImage.src = thumbnail.dataset.galleryImage;
                mainImage.alt = thumbnail.dataset.galleryAlt;

                document.querySelectorAll('[data-gallery-image]').forEach((image) => {
                    image.setAttribute(
                        'aria-pressed',
                        image === thumbnail ? 'true' : 'false'
                    );

                    image.classList.toggle('border-rose-400', image === thumbnail);
                    image.classList.toggle('border-transparent', image !== thumbnail);
                });
            });
        });
    </script>
@endpush
