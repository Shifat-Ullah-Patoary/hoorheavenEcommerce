
@extends('layouts.admin')

@section('admin-content')

    @php
        $label = 'block text-sm font-semibold text-slate-700';

        $input = 'mt-1.5 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-800 shadow-sm focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100';

        $button = 'inline-flex items-center justify-center rounded-lg bg-rose-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-600';

        $oldString = static fn (string $key): string => is_string(old($key)) ? old($key) : '';

        $oldCustomerName = $oldString('customer_name');
        $oldMobile = $oldString('mobile');
        $oldAddress = $oldString('address');
        $oldSource = $oldString('source') ?: 'whatsapp';
        $oldSourceDetails = $oldString('source_details');
        $oldStatus = $oldString('status') ?: 'new';

        $oldItems = old('items', [
            ['product_id' => '', 'quantity' => 1]
        ]);

        $oldItems = is_array($oldItems)
            ? array_values(array_filter($oldItems, 'is_array'))
            : [];

        $oldItems = $oldItems ?: [
            ['product_id' => '', 'quantity' => 1]
        ];

        $oldItems = array_map(static function (array $item): array {
            $productId = $item['product_id'] ?? '';
            $quantity = $item['quantity'] ?? 1;

            return [
                'product_id' => is_scalar($productId) ? (string) $productId : '',
                'quantity' => is_scalar($quantity) ? (string) $quantity : '1',
            ];
        }, $oldItems);

        $selectedDeliveryOption = old('delivery_option', 'option_1');
    @endphp

    <div class="mx-auto w-full max-w-4xl space-y-6 pb-8">

        {{-- =========================
             PAGE HEADER
        ========================== --}}
        <header>
            <a href="{{ route('admin.dashboard') }}"
                class="text-sm font-semibold text-rose-600 hover:text-rose-700">
                ← Overview
            </a>

            <p class="mt-5 text-xs font-bold uppercase tracking-[.15em] text-rose-500">
                Order management
            </p>

            <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">
                Add an outside order
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Record a WhatsApp, messenger, or other order alongside website orders.
            </p>
        </header>


        {{-- =========================
             VALIDATION ERRORS
        ========================== --}}
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700"
                role="alert">

                <p class="font-semibold">
                    Please fix the following:
                </p>

                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif


        {{-- =========================
             ORDER FORM
        ========================== --}}
        <form
            method="POST"
            action="{{ route('admin.orders.store') }}"
            class="w-full rounded-2xl border border-slate-200 bg-white shadow-sm"
        >

            @csrf

            <div class="space-y-6 p-4 sm:p-7">

                {{-- =========================
                     CUSTOMER INFORMATION
                ========================== --}}
                <section class="grid gap-5 md:grid-cols-2">

                    {{-- Customer name --}}
                    <div>
                        <label for="customer_name" class="{{ $label }}">
                            Customer name
                        </label>

                        <input
                            id="customer_name"
                            name="customer_name"
                            value="{{ $oldCustomerName }}"
                            maxlength="120"
                            required
                            class="{{ $input }}"
                            autocomplete="name"
                        >
                    </div>


                    {{-- Phone number --}}
                    <div>
                        <label for="mobile" class="{{ $label }}">
                            Phone number
                        </label>

                        <input
                            id="mobile"
                            name="mobile"
                            value="{{ $oldMobile }}"
                            maxlength="30"
                            required
                            class="{{ $input }}"
                            autocomplete="tel"
                        >
                    </div>


                    {{-- Delivery address --}}
                    <div class="md:col-span-2">
                        <label for="address" class="{{ $label }}">
                            Delivery address
                        </label>

                        <textarea
                            id="address"
                            name="address"
                            rows="2"
                            maxlength="500"
                            required
                            class="{{ $input }}"
                        >{{ $oldAddress }}</textarea>
                    </div>


                    {{-- Order source --}}
                    <div>
                        <label for="source" class="{{ $label }}">
                            Order source
                        </label>

                        <select
                            id="source"
                            name="source"
                            required
                            class="{{ $input }}"
                        >
                            <option value="whatsapp" @selected($oldSource === 'whatsapp')>
                                WhatsApp
                            </option>

                            <option value="messenger" @selected($oldSource === 'messenger')>
                                Messenger
                            </option>

                            <option value="other" @selected($oldSource === 'other')>
                                Other
                            </option>
                        </select>
                    </div>


                    {{-- Source details --}}
                    <div>
                        <label for="source_details" class="{{ $label }}">
                            Source details
                        </label>

                        <input
                            id="source_details"
                            name="source_details"
                            value="{{ $oldSourceDetails }}"
                            maxlength="120"
                            class="{{ $input }}"
                            placeholder="Required for Other"
                        >
                    </div>


                    {{-- Order status --}}
                    <div>
                        <label for="status" class="{{ $label }}">
                            Order status
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                            class="{{ $input }}"
                        >
                            @foreach (['new', 'confirmed', 'shipped', 'complete', 'cancelled'] as $status)
                                <option
                                    value="{{ $status }}"
                                    @selected($oldStatus === $status)
                                >
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </section>


                {{-- =========================
                     PRODUCTS SECTION
                ========================== --}}
                <section class="border-t border-slate-100 pt-5">

                    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <h2 class="text-lg font-bold text-slate-900">
                                Products
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Stock is reduced when an order is saved, except for cancelled orders.
                            </p>
                        </div>

                        <button
                            id="add-order-item"
                            type="button"
                            @disabled($products->isEmpty() || count($oldItems) >= 20)
                            class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-white px-4 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-50 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            + Add product
                        </button>

                    </div>


                    @if ($products->isEmpty())
                        <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                            There are no active products in stock to add to this order.
                        </p>
                    @endif


                    {{-- Product rows --}}
                    <div id="order-items" class="space-y-3">

                        @foreach ($oldItems as $index => $item)

                            <div
                                data-order-item
                                class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 sm:grid-cols-[minmax(0,1fr)_8rem_auto] sm:items-end"
                            >

                                {{-- Product search and selection --}}
                                <div class="min-w-0">

                                    <label
                                        for="product-search-{{ $index }}"
                                        class="{{ $label }}"
                                    >
                                        Search product
                                    </label>

                                    <input
                                        type="search"
                                        id="product-search-{{ $index }}"
                                        data-product-search
                                        placeholder="Type product name..."
                                        autocomplete="off"
                                        class="{{ $input }}"
                                    >


                                    <label
                                        for="product-{{ $index }}"
                                        class="{{ $label }} mt-3"
                                    >
                                        Product
                                    </label>

                                    <select
                                        id="product-{{ $index }}"
                                        name="items[{{ $index }}][product_id]"
                                        data-product-select
                                        required
                                        class="{{ $input }}"
                                    >

                                        <option value="">
                                            Select a product
                                        </option>

                                        @foreach ($products as $product)
                                            <option
                                                value="{{ $product->id }}"
                                                data-price="{{ $product->current_price }}"
                                                @selected((string) ($item['product_id'] ?? '') === (string) $product->id)
                                            >
                                                {{ $product->name }}
                                                · {{ number_format($product->current_price, 2) }}৳
                                                · {{ $product->stock }} in stock
                                            </option>
                                        @endforeach

                                    </select>

                                </div>


                                {{-- Quantity --}}
                                <div>
                                    <label
                                        for="quantity-{{ $index }}"
                                        class="{{ $label }}"
                                    >
                                        Quantity
                                    </label>

                                    <input
                                        id="quantity-{{ $index }}"
                                        name="items[{{ $index }}][quantity]"
                                        type="number"
                                        min="1"
                                        max="99"
                                        required
                                        value="{{ $item['quantity'] ?? 1 }}"
                                        class="{{ $input }}"
                                    >
                                </div>


                                {{-- Remove product --}}
                                <button
                                    type="button"
                                    data-remove-order-item
                                    class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100"
                                >
                                    Remove
                                </button>

                            </div>

                        @endforeach

                    </div>


                    {{-- =========================
                         NEW PRODUCT ROW TEMPLATE
                    ========================== --}}
                    <template id="order-item-template">

                        <div
                            data-order-item
                            class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 sm:grid-cols-[minmax(0,1fr)_8rem_auto] sm:items-end"
                        >

                            <div class="min-w-0">

                                <label
                                    for="product-search-__INDEX__"
                                    class="{{ $label }}"
                                >
                                    Search product
                                </label>

                                <input
                                    type="search"
                                    id="product-search-__INDEX__"
                                    data-product-search
                                    placeholder="Type product name..."
                                    autocomplete="off"
                                    class="{{ $input }}"
                                >


                                <label
                                    for="product-__INDEX__"
                                    class="{{ $label }} mt-3"
                                >
                                    Product
                                </label>

                                <select
                                    id="product-__INDEX__"
                                    name="items[__INDEX__][product_id]"
                                    data-product-select
                                    required
                                    class="{{ $input }}"
                                >

                                    <option value="">
                                        Select a product
                                    </option>

                                    @foreach ($products as $product)
                                        <option
                                            value="{{ $product->id }}"
                                            data-price="{{ $product->current_price }}"
                                        >
                                            {{ $product->name }}
                                            · {{ number_format($product->current_price, 2) }}৳
                                            · {{ $product->stock }} in stock
                                        </option>
                                    @endforeach

                                </select>

                            </div>


                            {{-- Quantity --}}
                            <div>
                                <label
                                    for="quantity-__INDEX__"
                                    class="{{ $label }}"
                                >
                                    Quantity
                                </label>

                                <input
                                    id="quantity-__INDEX__"
                                    name="items[__INDEX__][quantity]"
                                    type="number"
                                    min="1"
                                    max="99"
                                    required
                                    value="1"
                                    class="{{ $input }}"
                                >
                            </div>


                            {{-- Remove --}}
                            <button
                                type="button"
                                data-remove-order-item
                                class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100"
                            >
                                Remove
                            </button>

                        </div>

                    </template>

                </section>


                {{-- =========================
                     DELIVERY OPTIONS
                ========================== --}}
                <section class="border-t border-slate-100 pt-5">

                    <fieldset class="min-w-0">

                        <legend class="mb-3 text-sm font-semibold text-slate-700">
                            Delivery option
                        </legend>


                        {{-- ONE OPTION MODE --}}
                        @if ($deliveryOptionMode === 1)

                            @php($singleOption = $deliveryOptions['option_1'])

                            <input
                                type="hidden"
                                name="delivery_option"
                                value="option_1"
                            >

                            <div class="flex min-w-0 items-center justify-between gap-4 rounded-xl border-2 border-rose-500 bg-rose-50 p-4">

                                <div class="min-w-0">
                                    <p class="break-words font-bold text-slate-800">
                                        {{ $singleOption['name'] }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Automatically applied
                                    </p>
                                </div>

                                <strong class="shrink-0 whitespace-nowrap text-rose-600">
                                    {{ number_format($singleOption['charge'], 2) }}৳
                                </strong>

                            </div>


                        {{-- TWO OPTIONS MODE --}}
                        @else

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                                @foreach ($deliveryOptions as $optionKey => $option)

                                    <label class="block min-w-0 cursor-pointer">

                                    <input
    type="radio"
    name="delivery_option"
    value="{{ $optionKey }}"
    class="delivery-option-radio h-4 w-4 shrink-0 accent-rose-500"
    required
    data-manual-delivery-charge="{{ $option['charge'] }}"
    @checked($selectedDeliveryOption === $optionKey)
>


                                     <div class="delivery-option-card flex min-h-[110px] w-full min-w-0 items-center justify-between gap-3 rounded-xl border-2 border-slate-200 bg-white p-4 transition-colors duration-200">

    <div class="flex min-w-0 flex-1 items-start gap-3">

        <div class="min-w-0 flex-1">

            <p class="break-words font-bold text-slate-800">
                {{ $option['name'] }}
            </p>

            <p class="mt-1 text-xs text-slate-500">
                Delivery charge
            </p>

            <span class="delivery-option-status mt-2 inline-block rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-500">
                Select option
            </span>

        </div>

    </div>

    <strong class="shrink-0 whitespace-nowrap text-rose-600">
        {{ number_format($option['charge'], 2) }}৳
    </strong>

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

                </section>


                {{-- =========================
                     ORDER TOTAL
                ========================== --}}
                <section class="space-y-2 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm">

                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal</span>

                        <strong
                            id="manual-order-subtotal"
                            class="text-slate-800"
                        >
                            0.00৳
                        </strong>
                    </div>


                    <div class="flex justify-between text-slate-600">
                        <span>Delivery charge</span>

                        <strong
                            id="manual-order-delivery"
                            class="text-slate-800"
                        >
                            {{ number_format($deliveryCharge, 2) }}৳
                        </strong>
                    </div>


                    <div class="flex justify-between border-t border-slate-200 pt-2 text-base">

                        <span class="font-bold text-slate-800">
                            Grand total
                        </span>

                        <strong
                            id="manual-order-total"
                            class="text-rose-600"
                        >
                            {{ number_format($deliveryCharge, 2) }}৳
                        </strong>

                    </div>

                </section>

            </div>


            {{-- =========================
                 FORM FOOTER
            ========================== --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 px-4 py-4 sm:flex-row sm:justify-end sm:px-7">

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="{{ $button }}"
                >
                    Save order
                </button>

            </div>

        </form>

    </div>


    {{-- =========================
         DELIVERY OPTION CSS
    ========================== --}}
    <style>
        .delivery-option-card {
    box-sizing: border-box;
}

/* Selected option */
.delivery-option-radio:checked ~ .delivery-option-card {
    border-color: #f43f5e;
    background-color: #fff1f2;
    box-shadow: inset 0 0 0 1px #f43f5e;
}

/* Hover */
.delivery-option-radio:not(:checked) ~ .delivery-option-card:hover {
    border-color: #fda4af;
}

/* Selected badge */
.delivery-option-radio:checked ~ .delivery-option-card .delivery-option-status {
    background-color: #f43f5e;
    color: white;
    font-size: 0;
}

.delivery-option-radio:checked ~ .delivery-option-card .delivery-option-status::after {
    content: "Selected";
    font-size: 12px;
}
    </style>


    {{-- =========================
         JAVASCRIPT
    ========================== --}}
    <script>
        (() => {

            const orderItems = document.getElementById('order-items');
            const itemTemplate = document.getElementById('order-item-template');
            const addItemButton = document.getElementById('add-order-item');

            const manualSubtotalElement = document.getElementById('manual-order-subtotal');
            const manualDeliveryElement = document.getElementById('manual-order-delivery');
            const manualTotalElement = document.getElementById('manual-order-total');

            const manualDeliveryInputs = Array.from(
                document.querySelectorAll('[data-manual-delivery-charge]')
            );

            const modeOneDeliveryCharge = {{ $deliveryOptionMode === 1 ? (float) $deliveryOptions['option_1']['charge'] : 0 }};


            // Format currency
            const formatBdt = value => {
                return `${Number(value).toLocaleString('en-BD', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                })}৳`;
            };


            // =========================
            // UPDATE ORDER TOTAL
            // =========================
            function updateManualOrderTotal() {

                let subtotal = 0;

                orderItems.querySelectorAll('[data-order-item]').forEach(item => {

                    const productSelect = item.querySelector('[data-product-select]');
                    const quantityInput = item.querySelector('[name$="[quantity]"]');

                    const selectedOption = productSelect?.selectedOptions[0];

                    const price = Number(selectedOption?.dataset.price || 0);
                    const quantity = Number(quantityInput?.value || 0);

                    subtotal += price * quantity;

                });


                // Find selected delivery option
                const selectedDelivery = manualDeliveryInputs.find(input => input.checked);

                const deliveryCharge = selectedDelivery
                    ? Number(selectedDelivery.dataset.manualDeliveryCharge || 0)
                    : modeOneDeliveryCharge;


                // Update subtotal
                if (manualSubtotalElement) {
                    manualSubtotalElement.textContent = formatBdt(subtotal);
                }


                // Update delivery charge
                if (manualDeliveryElement) {
                    manualDeliveryElement.textContent = formatBdt(deliveryCharge);
                }


                // Update grand total
                if (manualTotalElement) {
                    manualTotalElement.textContent = formatBdt(subtotal + deliveryCharge);
                }

            }


            // Listen for product changes
            orderItems.addEventListener('change', updateManualOrderTotal);

            orderItems.addEventListener('input', updateManualOrderTotal);


            // Listen for delivery option changes
            manualDeliveryInputs.forEach(input => {
                input.addEventListener('change', updateManualOrderTotal);
            });


            // Initial calculation
            updateManualOrderTotal();


            // =========================
            // PRODUCT ROW INDEX
            // =========================
            let nextIndex = {{ count($oldItems) }};


            // =========================
            // PRODUCT SEARCH
            // =========================
            function setupProductSearch(item) {

                const searchInput = item.querySelector('[data-product-search]');
                const productSelect = item.querySelector('[data-product-select]');

                if (!searchInput || !productSelect) {
                    return;
                }


                // Filter products while typing
                searchInput.addEventListener('input', () => {

                    const searchTerm = searchInput.value.toLowerCase().trim();

                    Array.from(productSelect.options).forEach((option, index) => {

                        // Keep placeholder visible
                        if (index === 0) {
                            option.hidden = false;
                            return;
                        }

                        const matches = option.text.toLowerCase().includes(searchTerm);

                        option.hidden = !matches;

                    });

                });


                // Reset search after selecting a product
                productSelect.addEventListener('change', () => {

                    searchInput.value = '';

                    Array.from(productSelect.options).forEach(option => {
                        option.hidden = false;
                    });

                });

            }


            // Setup search for existing product rows
            orderItems.querySelectorAll('[data-order-item]').forEach(item => {
                setupProductSearch(item);
            });


            // =========================
            // ADD PRODUCT ROW
            // =========================
            addItemButton.addEventListener('click', () => {

                const currentRows = orderItems.querySelectorAll('[data-order-item]').length;

                // Maximum 20 product rows
                if (currentRows >= 20) {
                    addItemButton.disabled = true;
                    return;
                }


                // Clone template
                const item = itemTemplate.content.cloneNode(true);


                // Replace template index
                item.querySelectorAll('[name], [id], [for]').forEach(field => {

                    ['name', 'id', 'for'].forEach(attribute => {

                        const value = field.getAttribute(attribute);

                        if (value) {
                            field.setAttribute(
                                attribute,
                                value.replaceAll('__INDEX__', String(nextIndex))
                            );
                        }

                    });

                });


                const newItem = item.querySelector('[data-order-item]');


                // Append new row
                orderItems.appendChild(item);


                // Setup product search
                setupProductSearch(newItem);


                nextIndex++;


                // Update total
                updateManualOrderTotal();


                // Disable add button at 20 rows
                addItemButton.disabled =
                    orderItems.querySelectorAll('[data-order-item]').length >= 20;

            });


            // =========================
            // REMOVE PRODUCT ROW
            // =========================
            orderItems.addEventListener('click', event => {

                const removeButton = event.target.closest('[data-remove-order-item]');

                if (!removeButton) {
                    return;
                }


                const rows = orderItems.querySelectorAll('[data-order-item]');


                // Keep at least one product row
                if (rows.length === 1) {

                    const row = rows[0];

                    row.querySelector('select').value = '';

                    row.querySelector('input[type="number"]').value = '1';

                    row.querySelector('input[type="search"]').value = '';


                    // Show all product options again
                    Array.from(row.querySelector('select').options).forEach(option => {
                        option.hidden = false;
                    });


                    updateManualOrderTotal();

                    return;
                }


                // Remove selected row
                removeButton.closest('[data-order-item]').remove();


                // Enable Add Product button again
                addItemButton.disabled = false;


                // Update total
                updateManualOrderTotal();

            });

        })();
    </script>

@endsection
