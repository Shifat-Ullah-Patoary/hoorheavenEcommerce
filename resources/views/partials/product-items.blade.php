
@forelse($products as $product)
    <article
        data-product-card
        class="group relative flex flex-col overflow-hidden rounded-3xl border border-rose-100/70 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-rose-100/70"
    >
        {{-- Product image --}}
      
<div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-rose-50 to-amber-50">
    @if($product->image_url)
        <img
            class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
            src="{{ filter_var($product->image_url, FILTER_VALIDATE_URL) ? $product->image_url : asset('storage/' . $product->image_url) }}"
            alt="{{ $product->name }}"
            loading="lazy"
        >
    @else
        <div class="grid h-full w-full place-items-center text-6xl text-rose-300">
            ✦
        </div>
    @endif
</div>

       {{-- Product details: p-5 becomes p-4 --}}
<div class="flex flex-1 flex-col p-4">
    <h3 class="line-clamp-1 text-base font-bold text-slate-800 transition group-hover:text-rose-500 sm:text-lg">
        {{ $product->name }}
    </h3>

    {{-- 3 lines becomes 2, and min-h-12 becomes min-h-10 --}}
    <p class="my-2 min-h-10 text-sm leading-relaxed text-slate-500 line-clamp-2">
        {{ $product->description }}
    </p>

    <div class="mt-auto pt-2">
        <strong class="mb-3 block text-lg font-extrabold text-slate-800">
            {{ number_format($product->price, 2) }}৳
        </strong>

                <div class="grid grid-cols-2 gap-2">
                    {{-- Add to Cart --}}
                    <form
                        method="post"
                        action="{{ route('cart.add', $product) }}"
                        class="ajax-add-to-cart"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="w-full rounded-full border border-rose-200 bg-rose-50 px-3 py-2.5 text-sm font-bold text-rose-500 transition hover:border-rose-300 hover:bg-rose-100"
                        >
                            Add to Cart
                        </button>

                        <p class="cart-message mt-2 text-xs font-semibold text-emerald-600"></p>
                    </form>

                    {{-- Buy Now --}}
                    <form method="post" action="{{ route('buy.now', $product) }}">
                        @csrf

                        <button
                            type="submit"
                            class="w-full rounded-full bg-slate-800 px-3 py-2.5 text-sm font-bold text-white transition hover:bg-slate-700"
                        >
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
