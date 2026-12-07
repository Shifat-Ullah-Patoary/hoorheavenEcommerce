@extends('layouts.app')

@section('content')

   
@if (isset($placedOrder) && $placedOrder)

    <div class="mx-auto max-w-2xl px-4 py-10 sm:px-6 sm:py-12">

        {{-- SUCCESS MESSAGE --}}
        <div class="mb-8 text-center">

            <div class="mx-auto mb-5 grid h-20 w-20 place-items-center rounded-full bg-emerald-100 text-4xl text-emerald-600">
                ✓
            </div>

            <h1 class="text-3xl font-extrabold text-slate-800">
                Order placed successfully!
            </h1>

            <p class="mt-3 text-slate-500">
                Thank you, {{ $placedOrder->customer_name }}!
                Your order has been received.
            </p>

            <p class="mt-2 text-sm text-slate-500">
                {{-- Order #<span class="font-bold text-rose-500">{{ $placedOrder->id }}</span> --}}
                <span class="mx-2">|</span>
                {{ $placedOrder->created_at->format('d M Y, h:i A') }}
            </p>

        </div>

        {{-- CUSTOMER INFORMATION --}}
        <div class="mb-5 overflow-hidden rounded-2xl border border-rose-100 bg-white shadow-sm">

            <div class="border-b border-rose-100 bg-rose-50/60 px-5 py-4">
                <h2 class="font-bold text-slate-800">
                    Delivery information
                </h2>
            </div>

            <div class="space-y-3 p-5 text-sm">

                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Customer name</span>
                    <span class="text-right font-semibold text-slate-800">
                        {{ $placedOrder->customer_name }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Mobile number</span>
                    <span class="text-right font-semibold text-slate-800">
                        {{ $placedOrder->mobile }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Delivery address</span>
                    <span class="max-w-xs text-right font-semibold text-slate-800">
                        {{ $placedOrder->address }}
                    </span>
                </div>

                @if ($placedOrder->delivery_option_name)
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Delivery option</span>
                        <span class="text-right font-semibold text-slate-800">
                            {{ $placedOrder->delivery_option_name }}
                        </span>
                    </div>
                @endif

            </div>
        </div>

        {{-- ORDER SUMMARY --}}
        <div class="overflow-hidden rounded-2xl border border-rose-100 bg-white shadow-sm">

            <div class="border-b border-rose-100 bg-rose-50/60 px-5 py-4">
                <h2 class="font-bold text-slate-800">
                    Order summary
                </h2>
            </div>

            <div class="divide-y divide-rose-100">

                @foreach ($placedOrder->items as $item)

                    <div class="flex items-center justify-between gap-4 px-5 py-4">

                        <div class="min-w-0">
                            <p class="font-semibold text-slate-800">
                                {{ $item->product_name }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ number_format($item->price, 2) }} ৳
                                × {{ $item->quantity }}
                            </p>
                        </div>

                        <p class="shrink-0 font-bold text-slate-800">
                            {{ number_format($item->price * $item->quantity, 2) }} ৳
                        </p>

                    </div>

                @endforeach

            </div>

            {{-- TOTALS --}}
            <div class="space-y-3 border-t border-rose-100 bg-slate-50/50 px-5 py-5 text-sm">

                <div class="flex justify-between text-slate-600">
                    <span>Subtotal</span>
                    <span class="font-semibold text-slate-800">
                        {{ number_format($subtotal, 2) }} ৳
                    </span>
                </div>

                <div class="flex justify-between text-slate-600">
                    <span>Delivery charge</span>
                    <span class="font-semibold text-slate-800">
                       {{ number_format($deliveryCharge, 2) }} ৳
                    </span>
                </div>

                <div class="flex justify-between border-t border-rose-100 pt-4 text-base">
                    <span class="font-bold text-slate-800">Grand total</span>
                    <span class="text-xl font-extrabold text-rose-500">
                        {{ number_format($placedOrder->total, 2) }} ৳
                    </span>
                </div>

            </div>

        </div>

        {{-- BACK TO SHOP --}}
        <div class="mt-8 flex flex-wrap justify-center gap-3 text-center">
            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-2 rounded-full bg-rose-400 px-7 py-3.5 font-bold text-white shadow-lg shadow-rose-200 transition hover:-translate-y-0.5 hover:bg-rose-500">
                Continue shopping
                <span aria-hidden="true">→</span>
            </a>
            @if (isset($pdfUrl) && $pdfUrl)
                <a href="{{ $pdfUrl }}" download="order-{{ $placedOrder->id }}.pdf"
                    style="display:inline-flex; align-items:center; justify-content:center; color:#ffffff; background-color:#16a34a;"
                    class="rounded-full px-7 py-3.5 font-bold shadow-lg shadow-green-200 transition hover:-translate-y-0.5 hover:bg-green-700">
                    <span style="color:#ffffff;">Download Order PDF</span>
                </a>
            @endif
        </div>

    </div>

@else

        {{-- =====================================================
         NORMAL CHECKOUT — form + summary
    ===================================================== --}}

        {{-- HEADER --}}
        <div id="checkout-header" class="mx-auto my-7 max-w-6xl px-4 sm:my-10 sm:px-6 lg:px-8">
            <div class="mb-3 flex items-center gap-3">
                <span class="h-1 w-10 rounded-full bg-[#b85c45]"></span>
                    <p class="text-xs font-extrabold uppercase tracking-[.18em] text-[#a75d43]">
                    Almost there
                </p>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-[#26312d] sm:text-4xl">
                Place your order
            </h1>
            <p class="mt-3 max-w-xl leading-7 text-[#69756f]">
                Share your delivery details. We'll confirm your order before dispatch.
            </p>
        </div>

        <div class="mx-auto grid max-w-6xl gap-6 px-4 sm:px-6 lg:grid-cols-[minmax(0,1.45fr)_minmax(320px,.75fr)] lg:px-8">

            {{-- FORM --}}
            <form id="checkout-form" method="post" action="{{ route('checkout.place') }}"
                data-subtotal="{{ $subtotal }}"
                class="rounded-[1.75rem] border border-[#e1e5df] bg-[#fffefa] p-5 shadow-[0_18px_50px_rgba(38,49,45,0.06)] sm:p-8">

                @csrf

                <h2 class="mb-6 flex items-center gap-3 text-lg font-extrabold text-[#26312d]">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-[#eef2ed] text-sm text-[#2f5d50]">1</span>
                    Delivery details
                </h2>

                {{-- Name --}}
                <label class="mb-5 block">
                    <span class="mb-2 block text-sm font-semibold text-slate-700">Your name</span>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                        placeholder="e.g. Enter Your Name"
                        class="h-12 w-full rounded-xl border border-[#dde3dc] bg-[#f8f8f3] px-4 text-sm text-[#26312d] placeholder:text-[#98a29d]">
                    @error('customer_name')
                        <span class="mt-1.5 block text-xs font-semibold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>

                {{-- Mobile --}}

                {{-- Mobile --}}
                <label class="mb-5 block">
                    <span class="mb-2 block text-sm font-semibold text-slate-700">Mobile number</span>
                    <input type="tel" name="mobile" value="{{ old('mobile') }}" required inputmode="numeric"
                        pattern="[0-9]*" maxlength="14" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        placeholder="e.g. 017XXXXXXXX"
                        class="h-12 w-full rounded-xl border border-[#dde3dc] bg-[#f8f8f3] px-4 text-sm text-[#26312d] placeholder:text-[#98a29d]">
                    @error('mobile')
                        <span class="mt-1.5 block text-xs font-semibold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                {{-- <label class="mb-5 block">
                <span class="mb-2 block text-sm font-semibold text-slate-700">Mobile number</span>
                <input
                    type="tel"
                    name="mobile"
                    value="{{ old('mobile') }}"
                    required
                    placeholder="e.g. +880 1XXX XXXXXX"
                    class="w-full rounded-xl border border-rose-100 bg-rose-50/50 px-4 py-3 text-slate-800 placeholder:text-slate-400 transition focus:border-rose-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-100"
                >
                @error('mobile')
                    <span class="mt-1.5 block text-xs font-semibold text-rose-500">{{ $message }}</span>
                @enderror
            </label> --}}

                {{-- Address --}}
                <label class="mb-5 block">
                    <span class="mb-2 block text-sm font-semibold text-slate-700">Delivery address</span>
                    <textarea name="address" rows="4" required placeholder="House, road, area, city..."
                        class="w-full rounded-xl border border-[#dde3dc] bg-[#f8f8f3] px-4 py-3 text-sm text-[#26312d] placeholder:text-[#98a29d]">{{ old('address') }}</textarea>
                    @error('address')
                        <span class="mt-1.5 block text-xs font-semibold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>

             

<fieldset class="mb-6">
    <legend class="mb-3 text-sm font-bold text-slate-700">
        Choose your delivery option
    </legend>

    {{-- SINGLE DELIVERY OPTION MODE --}}
    @if (($deliveryOptionMode ?? 1) === 1)

        @php
            $singleOption = $deliveryOptions['option_1'];
        @endphp

        <input
            type="hidden"
            name="delivery_option"
            value="option_1"
        >

        <div class="delivery-single-card rounded-2xl border-2 border-[#2f5d50] bg-[#eef2ed] p-4 shadow-sm">

            <div class="flex items-center justify-between gap-4">

                <div>
                    <p class="font-bold text-slate-800">
                        {{ $singleOption['name'] }}
                    </p>

                    <p class="mt-1 text-xs text-slate-500">
                        Delivery charge
                    </p>
                </div>

                <span class="text-lg font-extrabold text-[#b85c45]">
                    {{ number_format($singleOption['charge'], 2) }}৳
                </span>

            </div>

        </div>

    {{-- TWO DELIVERY OPTION MODE --}}
    @else

        @php
            $selectedDeliveryOption = old('delivery_option', 'option_1');
        @endphp

        <div class="grid gap-3 sm:grid-cols-2">

            @foreach ($deliveryOptions as $optionKey => $option)

                <label class="block cursor-pointer">

                    <input
                        type="radio"
                        name="delivery_option"
                        value="{{ $optionKey }}"
                        class="delivery-option-radio sr-only"
                        data-delivery-charge="{{ $option['charge'] }}"
                        required
                        @checked($selectedDeliveryOption === $optionKey)
                    >

                    <div class="delivery-option-card h-full rounded-2xl border-2 border-[#dde3dc] bg-white p-4 transition-all duration-200">

                        {{-- OPTION NAME AND CHECKMARK --}}
                        <div class="mb-3 flex items-center justify-between gap-3">

                            <span class="font-bold text-slate-800">
                                {{ $option['name'] }}
                            </span>

                            <span class="delivery-check flex h-7 w-7 shrink-0 items-center justify-center rounded-full border-2 border-slate-300 text-transparent transition-all">
                                ✓
                            </span>

                        </div>

                        {{-- DELIVERY CHARGE --}}
                        <p class="text-xs text-slate-500">
                            Delivery charge
                        </p>

                        <div class="mt-2 flex items-center justify-between gap-2">

                            <span class="text-xl font-extrabold text-[#b85c45]">
                                {{ number_format($option['charge'], 2) }}৳
                            </span>

                            <span class="delivery-status rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-500">
                            </span>

                        </div>

                    </div>

                </label>

            @endforeach

        </div>

        @error('delivery_option')
            <span class="mt-2 block text-xs font-semibold text-rose-500">
                {{ $message }}
            </span>
        @enderror

    @endif

</fieldset>



                {{-- Submit --}}
                {{-- <button type="submit"
                    class="mt-2 inline-flex h-12 w-full items-center justify-center gap-2 rounded-full bg-[#b85c45] px-7 text-sm font-extrabold text-white shadow-lg shadow-[#b85c45]/20 transition hover:-translate-y-0.5 hover:bg-[#9c4a37] sm:w-auto">
                    Place order
                    <span aria-hidden="true">→</span>
                </button> --}}
            </form>

            {{-- SUMMARY --}}
            <aside class="space-y-4 lg:sticky lg:top-28 lg:self-start">

                <div class="overflow-hidden rounded-[1.75rem] border border-[#e1e5df] bg-[#fffefa] shadow-[0_18px_50px_rgba(38,49,45,0.06)]">
                    <div class="border-b border-[#e1e5df] bg-[#eef2ed] px-6 py-5">
                        <h2 class="flex items-center gap-3 text-lg font-extrabold text-[#26312d]">
                            <span
                                class="grid h-8 w-8 place-items-center rounded-full bg-white text-sm text-[#2f5d50] shadow-sm">2</span>
                            Order summary <span class="text-sm font-semibold text-slate-500">({{ count($cart) }} {{ \Illuminate\Support\Str::plural('item', count($cart)) }})</span>
                        </h2>
                    </div>

                    <div class="max-h-64 divide-y divide-[#edf0eb] overflow-y-auto px-5 sm:px-6">
                        @foreach ($cart as $id => $quantity)
                            @if ($products->has($id))
                                @php
                                    $checkoutProduct = $products->get($id);
                                    $checkoutImage = $checkoutProduct->imageGallery()[0] ?? null;
                                @endphp
                                <div class="flex items-center gap-3 py-4">
                                    <div class="grid h-14 w-14 shrink-0 place-items-center overflow-hidden rounded-xl bg-[#f2f3ed]">
                                        @if ($checkoutImage)
                                            <img src="{{ filter_var($checkoutImage, FILTER_VALIDATE_URL) ? $checkoutImage : asset('storage/'.$checkoutImage) }}"
                                                alt="" class="h-full w-full object-contain p-1">
                                        @else
                                            <span class="text-xl text-[#b6c2b8]" aria-hidden="true">✦</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-[#26312d]">{{ $checkoutProduct->name }}</p>
                                        <p class="mt-1 text-xs text-[#69756f]">{{ number_format($checkoutProduct->current_price, 2) }}৳ × {{ $quantity }}</p>
                                    </div>
                                    <strong class="shrink-0 text-sm font-extrabold text-[#26312d]">
                                        {{ number_format($checkoutProduct->current_price * $quantity, 2) }}৳
                                    </strong>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div class="space-y-3 px-6 py-6 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal</span>
                            <span class="font-semibold text-slate-800">
                                {{ number_format($subtotal ?? 0, 2) }}৳
                            </span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Delivery charge</span>
                            <span id="checkout-delivery-charge" class="font-semibold text-slate-800">
                                {{ number_format($deliveryCharge, 2) }}৳
                            </span>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-rose-100 pt-4">
                            <span class="text-base font-semibold text-slate-800">Total</span>
                            <span id="checkout-grand-total" class="text-2xl font-extrabold text-rose-500">
                                {{ number_format($total ?? 0, 2) }}৳
                            </span>
                        </div>
                    </div>

                    {{-- PLACE ORDER BUTTON --}}
<button
    type="submit"
    form="checkout-form"
    class="mx-5 mb-5 inline-flex h-12 w-[calc(100%-2.5rem)] items-center justify-center gap-2 rounded-full bg-[#b85c45] px-7 text-sm font-extrabold text-white shadow-lg shadow-[#b85c45]/20 transition duration-300 hover:-translate-y-0.5 hover:bg-[#9c4a37] active:scale-[0.98] sm:mx-6 sm:w-[calc(100%-3rem)]">

    Place order
    <span aria-hidden="true">→</span>
</button>
             
                </div>
                         {{-- Submit --}}
                {{-- <button type="submit"
                    class="mt-2 inline-flex h-12 w-full items-center justify-center gap-2 rounded-full bg-[#b85c45] px-7 text-sm font-extrabold text-white shadow-lg shadow-[#b85c45]/20 transition hover:-translate-y-0.5 hover:bg-[#9c4a37] sm:w-auto">
                    Place order
                    <span aria-hidden="true">→</span>
                </button> --}}

                {{-- Trust badges --}}
                <div class="rounded-3xl border border-emerald-100 bg-emerald-50/40 p-5">
                    <p class="flex items-center gap-2 text-sm font-semibold text-emerald-800">
                        <span class="grid h-6 w-6 place-items-center rounded-full bg-emerald-200 text-emerald-700">✓</span>
                        I agree to the terms & conditions
                    </p>
                    <p class="mt-2 text-xs leading-relaxed text-emerald-700">
                        Your details are only used to deliver your order. We'll call you before dispatch to confirm.
                    </p>
                </div>

                <a href="{{ route('cart') }}"
                    class="flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
                    <span aria-hidden="true">←</span> Back to cart
                </a>

            </aside>
        </div>

    @endif

@endsection

<style>
    /* Selected delivery card */
    .delivery-option-radio:checked + .delivery-option-card {
        border-color: #2f5d50;
        background-color: #eef2ed;
        box-shadow: 0 0 0 3px rgba(47,93,80,.12);
    }

    /* Selected checkmark */
    .delivery-option-radio:checked + .delivery-option-card .delivery-check {
        border-color: #2f5d50;
        background-color: #2f5d50;
        color: #ffffff;
    }

    /* Selected label */
    .delivery-option-radio:checked + .delivery-option-card .delivery-status {
        background-color: #b85c45;
        color: #ffffff;
    }

    .delivery-option-radio:checked + .delivery-option-card .delivery-status::after {
        content: "Selected";
    }

    .delivery-option-radio:not(:checked) + .delivery-option-card .delivery-status::after {
        content: "Select option";
    }
</style>


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.14.2/dist/gsap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const hasGsap = typeof gsap !== 'undefined';

            /* ============================================================
               DELIVERY OPTION LIVE TOTAL
            ============================================================ */
            const checkoutForm = document.getElementById('checkout-form');
            const deliveryChargeElement = document.getElementById('checkout-delivery-charge');
            const grandTotalElement = document.getElementById('checkout-grand-total');
            const deliveryInputs = checkoutForm
                ? Array.from(checkoutForm.querySelectorAll('input[name="delivery_option"][data-delivery-charge]'))
                : [];
            const subtotal = checkoutForm ? Number(checkoutForm.dataset.subtotal || 0) : 0;
            const formatBdt = value => `${Number(value).toLocaleString('en-BD', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })}৳`;

            function updateCheckoutTotal(deliveryCharge) {
                if (deliveryChargeElement) {
                    deliveryChargeElement.textContent = formatBdt(deliveryCharge);
                }
                if (grandTotalElement) {
                    grandTotalElement.textContent = formatBdt(subtotal + deliveryCharge);
                }
            }

            deliveryInputs.forEach(input => {
                input.addEventListener('change', () => {
                    updateCheckoutTotal(Number(input.dataset.deliveryCharge || 0));
                });
            });

            const initiallySelectedDelivery = deliveryInputs.find(input => input.checked);
            if (initiallySelectedDelivery) {
                updateCheckoutTotal(Number(initiallySelectedDelivery.dataset.deliveryCharge || 0));
            }

            /* ============================================================
               SWEETALERT CONFIRMATION — only on the actual form
            ============================================================ */
            if (checkoutForm && typeof Swal !== 'undefined') {
                checkoutForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    if (!checkoutForm.reportValidity()) {
                        return;
                    }

                    Swal.fire({
                        title: 'Place your order?',
                        html: '<p class="text-slate-500">We\'ll contact you shortly to confirm delivery.</p>',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, place order',
                        cancelButtonText: 'Review again',
                        confirmButtonColor: '#fb7185',
                        cancelButtonColor: '#94a3b8',
                        background: '#ffffff',
                        customClass: {
                            popup: 'rounded-3xl',
                            title: 'text-2xl font-extrabold text-slate-800',
                            html: 'text-sm',
                            confirmButton: 'rounded-full px-6 py-3 font-bold shadow-lg shadow-rose-200',
                            cancelButton: 'rounded-full px-6 py-3 font-semibold',
                        },
                        buttonsStyling: false,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Placing your order...',
                                text: 'Just a moment.',
                                icon: 'info',
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                },
                                customClass: {
                                    popup: 'rounded-3xl',
                                    title: 'text-xl font-bold text-slate-800',
                                },
                            });

                            checkoutForm.submit();
                        }
                    });
                });
            }

            /* ============================================================
               ENTRANCE ANIMATIONS — only on the form page
            ============================================================ */
            if (hasGsap && !reduceMotion) {
                const header = document.getElementById('checkout-header');
                const form = document.getElementById('checkout-form');

                if (header) {
                    gsap.from(header.children, {
                        y: 25,
                        opacity: 0,
                        duration: 0.7,
                        stagger: 0.1,
                        ease: 'power3.out'
                    });
                }
                if (form) {
                    gsap.from(form, {
                        y: 30,
                        opacity: 0,
                        duration: 0.8,
                        delay: 0.2,
                        ease: 'power3.out'
                    });
                    gsap.from(form.querySelectorAll('label'), {
                        y: 20,
                        opacity: 0,
                        duration: 0.6,
                        stagger: 0.08,
                        delay: 0.35,
                        ease: 'power2.out'
                    });
                }

                const summary = document.querySelector('aside');
                if (summary) {
                    gsap.from(summary.children, {
                        y: 30,
                        opacity: 0,
                        duration: 0.7,
                        stagger: 0.1,
                        delay: 0.3,
                        ease: 'power3.out'
                    });
                }
            }
        });
    </script>
@endpush
