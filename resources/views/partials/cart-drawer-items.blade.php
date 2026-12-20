@if (count($cart) === 0)
    <div class="grid min-h-64 place-items-center px-6 text-center">
        <div>
            {{-- <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-[#eef2ed] text-2xl font-extrabold text-[#2f5d50]">
                LN
            </div> --}}
            <h3 class="mt-5 text-lg font-extrabold text-[#26312d]">Your cart is empty</h3>
            <p class="mt-2 text-sm leading-6 text-[#69756f]">Explore our collection and add something lovely.</p>
        </div>
    </div>
@else
    <div class="space-y-3">
        @foreach ($cart as $productId => $quantity)
            @php($product = $products->get($productId))
            @if ($product)
                @php($image = $product->imageGallery()[0] ?? null)
                <article class="flex gap-3 rounded-2xl border border-[#e1e5df] bg-[#fffefa] p-3">
                    <a href="{{ route('products.show', $product) }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-[#f2f3ed]">
                        @if ($image)
                            <img src="{{ filter_var($image, FILTER_VALIDATE_URL) ? $image : asset('storage/'.$image) }}"
                                alt="{{ $product->name }}" class="h-full w-full object-contain p-1">
                        @else
                            <div class="grid h-full place-items-center text-xs font-bold text-[#9aa69f]">LN</div>
                        @endif
                    </a>
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('products.show', $product) }}" class="line-clamp-2 text-sm font-extrabold text-[#26312d]">
                            {{ $product->name }}
                        </a>
                        <div class="mt-2 flex items-center justify-between gap-2">
                            <div>
                                <div class="inline-flex h-9 items-center overflow-hidden rounded-full border border-[#dde4dd] bg-white"
                                    data-cart-quantity-control
                                    data-update-url="{{ route('cart.item.update', $product) }}"
                                    data-original-quantity="{{ $quantity }}">
                                    <button type="button" data-quantity-decrease
                                        class="grid h-9 w-9 place-items-center text-[#2f5d50] transition hover:bg-[#eef2ed] disabled:cursor-not-allowed disabled:text-slate-300"
                                        aria-label="Decrease quantity for {{ $product->name }}"
                                        @disabled($quantity <= 1)>−</button>
                                    <input type="number" min="1" max="{{ min(99, max($quantity, $product->stock)) }}"
                                        value="{{ $quantity }}" inputmode="numeric" pattern="[0-9]*"
                                        class="h-9 w-10 border-0 bg-transparent p-0 text-center text-sm font-bold text-[#26312d] focus:ring-0"
                                        aria-label="Quantity for {{ $product->name }}"
                                        data-cart-quantity>
                                    <button type="button" data-quantity-increase
                                        class="grid h-9 w-9 place-items-center text-[#2f5d50] transition hover:bg-[#eef2ed] disabled:cursor-not-allowed disabled:text-slate-300"
                                        aria-label="Increase quantity for {{ $product->name }}"
                                        @disabled($quantity >= min(99, $product->stock))>+</button>
                                </div>
                                <p class="mt-1 hidden text-xs font-semibold text-rose-600" data-quantity-error role="status"></p>
                                <p class="mt-1 text-sm font-extrabold text-[#b85c45]">
                                    {{ number_format($product->current_price * $quantity, 2) }}৳
                                </p>
                            </div>
                            <button type="button"
                                data-remove-cart-product="{{ route('cart.remove', $product) }}"
                                data-product-name="{{ $product->name }}"
                                class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-rose-200 bg-white text-rose-500 transition hover:border-rose-300 hover:bg-rose-50"
                                aria-label="Remove {{ $product->name }} from cart">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>
            @endif
        @endforeach
    </div>
@endif
