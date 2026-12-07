@forelse($products as $product)
    @php($productImage = $product->imageGallery()[0] ?? null)
    <article data-product-card
        {{-- class="group relative flex flex-col overflow-hidden rounded-3xl border border-rose-100/70 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-rose-100/70"> --}}
        class="group relative flex flex-col overflow-hidden rounded-[1.25rem] border border-[#e3e7e1] bg-[#fffefa] shadow-[0_8px_28px_rgba(38,49,45,0.04)] transition duration-300 hover:-translate-y-1 hover:border-[#cbd7cf] hover:shadow-[0_16px_36px_rgba(38,49,45,0.10)]">
        <div class="relative aspect-[5/4] overflow-hidden bg-[#f2f3ed]">
            <a href="{{ route('products.show', $product) }}" aria-label="View {{ $product->name }} details"
                class="block h-full w-full">
                @if ($productImage)
                    <img class="h-full w-full object-contain p-2 transition duration-500 group-hover:scale-105"
                        src="{{ filter_var($productImage, FILTER_VALIDATE_URL) ? $productImage : asset('storage/' . $productImage) }}"
                        alt="{{ $product->name }}" loading="lazy">
                @else
                    <div class="grid h-full w-full place-items-center text-6xl text-rose-300"
                        aria-label="No product image">
                        ✦
                    </div>
                @endif
            </a>

            {{-- @if ($product->stock <= 0)
                <span class="absolute left-3 top-3 rounded-full bg-red-600 px-3 py-1.5 text-xs font-bold text-white">
                    Out of stock
                </span>
                @elseif ($product->stock <= 5)
    <span class="absolute left-3 top-3 rounded-full bg-yellow-600 px-3 py-1.5 text-xs font-bold text-white">
         Only {{ $product->stock }} left
    </span>
            @elseif (session('is_admin'))
                <span class="absolute left-3 top-3 rounded-full bg-slate-800 px-3 py-1.5 text-xs font-bold text-white">
                    Stock: {{ $product->stock }}
                </span>
            @endif --}}

            {{-- STOCK + DISCOUNT BADGES --}}
<div class="absolute left-3 top-3 z-10 flex flex-wrap items-center gap-2">

    {{-- STOCK BADGE --}}
    @if (session('is_admin'))
        @if ($product->stock <= 0)
            <span class="rounded-full bg-red-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm">
                Out of stock
            </span>
        @elseif ($product->stock <= 5)
            <span class="rounded-full bg-yellow-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm">
                Only {{ $product->stock }} left
            </span>
        @else
            <span class="rounded-full bg-slate-800 px-3 py-1.5 text-xs font-bold text-white shadow-sm">
                Stock: {{ $product->stock }}
            </span>
        @endif
    @elseif ($product->stock <= 0)
        <span class="rounded-full bg-red-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm">
            Out of stock
        </span>
    @endif

    {{-- DISCOUNT BADGE --}}
    @if ($product->has_discount)
        <span class="rounded-full bg-[#b85c45] px-3 py-1.5 text-xs font-extrabold text-white shadow-sm">
            {{ $product->discount_percentage }}% OFF
        </span>
    @endif

</div>

            {{-- @if (session('is_admin'))
                @if ($product->stock <= 0)
                    <span
                        class="absolute left-3 top-3 rounded-full bg-red-600 px-3 py-1.5 text-xs font-bold text-white">
                        Out of stock
                    </span>
                @elseif ($product->stock <= 5)
                    <span
                        class="absolute left-3 top-3 rounded-full bg-yellow-600 px-3 py-1.5 text-xs font-bold text-white">
                        Only {{ $product->stock }} left
                    </span>
                @else
                    <span
                        class="absolute left-3 top-3 rounded-full bg-slate-800 px-3 py-1.5 text-xs font-bold text-white">
                        Stock: {{ $product->stock }}
                    </span>
                @endif
            @elseif ($product->stock <= 0)
                <span class="absolute left-3 top-3 rounded-full bg-red-600 px-3 py-1.5 text-xs font-bold text-white">
                    Out of stock
                </span>
            @endif

       @if ($product->has_discount)
    <span class="absolute left-3 top-3 z-10 rounded-full bg-rose-500 px-3 py-1.5 text-xs font-extrabold text-white shadow-md">
        {{ $product->discount_percentage }}% OFF
    </span>
@endif --}}
        </div>

        {{-- <div class="flex flex-1 flex-col p-4"> --}}
            <div class="flex flex-1 flex-col p-3 sm:p-3.5">
            <h3
             class="line-clamp-1 text-[15px] font-extrabold text-[#26312d] transition group-hover:text-[#2f5d50] sm:text-lg">
                <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
            </h3>

            <p class="my-2 min-h-10 text-sm leading-relaxed text-[#69756f] line-clamp-2">
                {{ $product->short_description ?: \Illuminate\Support\Str::limit($product->description, 140) }}
            </p>

            <div class="mt-auto pt-2">
                {{-- <strong class="mb-3 block text-lg font-extrabold text-slate-800">
                    {{ number_format($product->price, 2) }}৳
                </strong> --}}

                {{-- Product Pricing --}}
<div class="mb-3 flex flex-wrap items-center gap-2">

    @if ($product->has_discount)

        {{-- Sale Price --}}
        <strong class="text-lg font-extrabold text-[#b85c45]">
            {{ number_format($product->current_price, 2) }}৳
        </strong>

        {{-- Original Price --}}
        <span class="text-sm font-semibold text-slate-400 line-through">
            {{ number_format($product->price, 2) }}৳
        </span>

    @else

        {{-- Regular Price --}}
        <strong class="text-lg font-extrabold text-slate-800">
            {{ number_format($product->price, 2) }}৳
        </strong>

    @endif

</div>

             
<div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

    {{-- ADD TO CART: Visible on all devices --}}
    <form method="post"
        action="{{ route('cart.add', $product) }}"
        class="ajax-add-to-cart">
        @csrf

        <button type="submit"
            @disabled($product->stock === 0)
            class="flex h-11 w-full items-center justify-center rounded-full border border-[#ccd8ce] bg-white px-3 text-sm font-bold text-[#2f5d50] transition hover:border-[#2f5d50] hover:bg-[#eef2ed] active:scale-[0.98] disabled:cursor-not-allowed disabled:border-slate-200 disabled:bg-slate-100 disabled:text-slate-400">

            <span class="inline-flex items-center justify-center gap-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 2-1.6L21 7H6" />
                    <circle cx="10" cy="20" r="1" />
                    <circle cx="18" cy="20" r="1" />
                </svg>

                Add to Cart
            </span>
        </button>

        <p class="cart-message mt-2 text-xs font-semibold text-emerald-600"></p>
    </form>

    {{-- BUY NOW: Hidden on mobile, visible on desktop --}}
    <form method="post"
        action="{{ route('buy.now', $product) }}"
        class="hidden sm:block">
        @csrf

        <button type="submit"
            @disabled($product->stock === 0)
         class="flex h-11 w-full items-center justify-center rounded-full bg-[#26312d] px-3 text-sm font-bold text-white transition hover:bg-[#3d4b45] active:scale-[0.98] disabled:cursor-not-allowed disabled:bg-slate-300">
            Buy Now
        </button>
    </form>

</div>

            </div>
        </div>
    </article>
@empty
    <div class="col-span-full rounded-2xl border border-dashed border-rose-200 bg-rose-50/50 p-12 text-center">
        <p class="text-lg font-semibold text-slate-600">
            No products yet. Check back soon 🌸
        </p>
        <p class="mt-2 text-sm text-slate-400">
            We're curating beautiful new arrivals just for you.
        </p>
    </div>
@endforelse
