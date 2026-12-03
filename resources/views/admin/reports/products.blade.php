
@extends('layouts.admin')

@section('admin-content')

<div class="space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2">
                <a href="{{ route('admin.reports.index') }}"
                   class="text-sm font-semibold text-rose-500 hover:text-rose-600">
                    Reports
                </a>
                <span class="text-slate-400">/</span>
                <span class="text-sm text-slate-500">Product & Inventory</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Product & Inventory Report
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Monitor your products, stock levels, and estimated inventory value.
            </p>
        </div>

        <button type="button"
                onclick="window.print()"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">
            <span>Print Report</span>
        </button>
    </div>


    {{-- INVENTORY STATISTICS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- Total Products --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Products</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-800">
                {{ number_format($totalProducts) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">All registered products</p>
        </div>

        {{-- Active Products --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Active Products</p>
            <h2 class="mt-2 text-3xl font-bold text-emerald-600">
                {{ number_format($activeProducts) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Currently active products</p>
        </div>

        {{-- Low Stock --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Low Stock Products</p>
            <h2 class="mt-2 text-3xl font-bold text-amber-500">
                {{ number_format($lowStockProducts) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Products with 1–5 units remaining</p>
        </div>

        {{-- Out of Stock --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Out of Stock</p>
            <h2 class="mt-2 text-3xl font-bold text-rose-600">
                {{ number_format($outOfStockProducts) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Products with no available stock</p>
        </div>

        {{-- Total Units --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Units in Stock</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-800">
                {{ number_format($totalUnitsInStock) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Combined available inventory</p>
        </div>

        {{-- Inventory Value --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Estimated Inventory Selling Value
            </p>
            <h2 class="mt-2 text-2xl font-bold text-emerald-600">
                ৳{{ number_format($inventoryValue, 2) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">
                Based on current selling prices
            </p>
        </div>

    </div>


    {{-- FILTER SECTION --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-4">
            <h2 class="text-base font-bold text-slate-800">
                Filter Products
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Search and filter your inventory.
            </p>
        </div>

        <form action="{{ route('admin.reports.products') }}"
              method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

            {{-- Search --}}
            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Search Product
                </label>

                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Enter product name..."
                       class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
            </div>

            {{-- Category --}}
            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Category
                </label>

                <select name="category_id"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">

                    <option value="">All Categories</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected((string) $categoryId === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- Stock Status --}}
            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Stock Status
                </label>

                <select name="stock_status"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">

                    <option value="">All Stock Status</option>

                    <option value="in_stock" @selected($stockStatus === 'in_stock')>
                        In Stock
                    </option>

                    <option value="low_stock" @selected($stockStatus === 'low_stock')>
                        Low Stock
                    </option>

                    <option value="out_of_stock" @selected($stockStatus === 'out_of_stock')>
                        Out of Stock
                    </option>

                </select>
            </div>

            {{-- Buttons --}}
            <div class="flex items-end gap-2">

                <button type="submit"
                        class="flex-1 rounded-lg bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-600">
                    Apply Filters
                </button>

                <a href="{{ route('admin.reports.products') }}"
                   class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>

            </div>

        </form>
    </div>


    {{-- PRODUCT TABLE --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-base font-bold text-slate-800">
                    Product Inventory
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Showing {{ $products->firstItem() ?? 0 }}
                    to {{ $products->lastItem() ?? 0 }}
                    of {{ number_format($products->total()) }} products
                </p>
            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-bold">Product</th>
                        <th class="px-5 py-4 font-bold">Category</th>
                        <th class="px-5 py-4 font-bold">Regular Price</th>
                        <th class="px-5 py-4 font-bold">Current Price</th>
                        <th class="px-5 py-4 font-bold">Stock</th>
                        <th class="px-5 py-4 font-bold">Stock Status</th>
                        <th class="px-5 py-4 font-bold">Product Status</th>
                    </tr>
                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($products as $product)

                        @php
                            $stock = (int) $product->stock;

                            if ($stock <= 0) {
                                $stockClass = 'bg-rose-50 text-rose-600';
                                $stockLabel = 'Out of Stock';
                            } elseif ($stock <= 5) {
                                $stockClass = 'bg-amber-50 text-amber-600';
                                $stockLabel = 'Low Stock';
                            } else {
                                $stockClass = 'bg-emerald-50 text-emerald-600';
                                $stockLabel = 'In Stock';
                            }
                        @endphp

                        <tr class="transition hover:bg-slate-50">

                            {{-- Product Name --}}
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $product->name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Product ID: #{{ $product->id }}
                                </p>
                            </td>

                            {{-- Category --}}
                            <td class="px-5 py-4 text-slate-600">
                                {{ $product->category?->name ?? 'Uncategorized' }}
                            </td>

                            {{-- Regular Price --}}
                            <td class="px-5 py-4 text-slate-600">
                                ৳{{ number_format((float) $product->price, 2) }}
                            </td>

                            {{-- Current Price --}}
                            <td class="px-5 py-4">
                                <span class="font-semibold text-slate-800">
                                    ৳{{ number_format((float) $product->current_price, 2) }}
                                </span>

                                @if(
                                    $product->sale_price !== null &&
                                    $product->sale_price > 0 &&
                                    $product->sale_price < $product->price
                                )
                                    <span class="mt-1 block text-xs font-medium text-emerald-600">
                                        On Sale
                                    </span>
                                @endif
                            </td>

                            {{-- Stock Quantity --}}
                            <td class="px-5 py-4">
                                <span class="font-bold text-slate-800">
                                    {{ number_format($stock) }}
                                </span>
                                <span class="text-xs text-slate-400">units</span>
                            </td>

                            {{-- Stock Status --}}
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $stockClass }}">
                                    {{ $stockLabel }}
                                </span>
                            </td>

                            {{-- Product Status --}}
                            <td class="px-5 py-4">
                                @if($product->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-600">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-500">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <p class="font-semibold text-slate-700">
                                    No products found
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Try changing your search or filter criteria.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($products->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $products->links() }}
            </div>
        @endif

    </div>

</div>


{{-- PRINT STYLES --}}
@push('styles')
<style>
    @media print {
        body {
            background: white !important;
        }

        button,
        form,
        nav,
        aside {
            display: none !important;
        }

        .shadow-sm {
            box-shadow: none !important;
        }

        .overflow-x-auto {
            overflow: visible !important;
        }

        table {
            min-width: 100% !important;
        }

        @page {
            size: landscape;
            margin: 12mm;
        }
    }
</style>
@endpush

@endsection
