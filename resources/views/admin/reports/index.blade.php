
@extends('layouts.admin')

@section('admin-content')

<div class="space-y-6 pb-8">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <div class="mb-2 flex items-center gap-2">
                <span class="h-1 w-8 rounded-full bg-rose-400"></span>
                <p class="text-xs font-extrabold uppercase tracking-widest text-rose-500">
                    Business Analytics
                </p>
            </div>

            <h1 class="text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">
                Reports Overview
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Monitor your store's sales and business performance.
            </p>
        </div>

        <button type="button"
            onclick="window.print()"
            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600 sm:w-auto print:hidden">

            <i class="fa-solid fa-print"></i>
            Print Report
        </button>

    </div>


    {{-- REPORT NAVIGATION --}}
    <section class="space-y-3 print:hidden">

        <div>
            <h2 class="text-base font-bold text-slate-800">
                Explore Reports
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Access detailed reports for different areas of your store.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">

            {{-- SALES REPORT --}}
            <a href="{{ route('admin.reports.sales') }}"
                class="group flex items-center gap-4 rounded-2xl border border-rose-100 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-rose-300 hover:shadow-md">

                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-rose-50 text-rose-500 transition group-hover:bg-rose-500 group-hover:text-white">
                    <i class="fa-solid fa-chart-line text-lg"></i>
                </span>

                <span class="min-w-0 flex-1">
                    <span class="block font-bold text-slate-800 group-hover:text-rose-600">
                        Detailed Sales Report
                    </span>
                    <span class="mt-1 block text-xs leading-relaxed text-slate-500">
                        Analyze sales, revenue and performance.
                    </span>
                </span>

                <i class="fa-solid fa-arrow-right text-xs text-slate-300 transition group-hover:translate-x-1 group-hover:text-rose-500"></i>
            </a>


            {{-- ORDER REPORT --}}
            <a href="{{ route('admin.reports.orders') }}"
                class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">

                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-blue-50 text-blue-500 transition group-hover:bg-blue-500 group-hover:text-white">
                    <i class="fa-solid fa-receipt text-lg"></i>
                </span>

                <span class="min-w-0 flex-1">
                    <span class="block font-bold text-slate-800 group-hover:text-blue-600">
                        Order Report
                    </span>
                    <span class="mt-1 block text-xs leading-relaxed text-slate-500">
                        Review order history and status.
                    </span>
                </span>

                <i class="fa-solid fa-arrow-right text-xs text-slate-300 transition group-hover:translate-x-1 group-hover:text-blue-500"></i>
            </a>


            {{-- PRODUCT REPORT --}}
            <a href="{{ route('admin.reports.products') }}"
                class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">

                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-500 transition group-hover:bg-emerald-500 group-hover:text-white">
                    <i class="fa-solid fa-boxes-stacked text-lg"></i>
                </span>

                <span class="min-w-0 flex-1">
                    <span class="block font-bold text-slate-800 group-hover:text-emerald-600">
                        Product & Inventory
                    </span>
                    <span class="mt-1 block text-xs leading-relaxed text-slate-500">
                        Monitor stock and inventory value.
                    </span>
                </span>

                <i class="fa-solid fa-arrow-right text-xs text-slate-300 transition group-hover:translate-x-1 group-hover:text-emerald-500"></i>
            </a>


            {{-- CATEGORY REPORT --}}
            <a href="{{ route('admin.reports.categories') }}"
                class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-amber-200 hover:shadow-md">

                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-amber-50 text-amber-500 transition group-hover:bg-amber-500 group-hover:text-white">
                    <i class="fa-solid fa-layer-group text-lg"></i>
                </span>

                <span class="min-w-0 flex-1">
                    <span class="block font-bold text-slate-800 group-hover:text-amber-600">
                        Category Report
                    </span>
                    <span class="mt-1 block text-xs leading-relaxed text-slate-500">
                        Analyze categories and product distribution.
                    </span>
                </span>

                <i class="fa-solid fa-arrow-right text-xs text-slate-300 transition group-hover:translate-x-1 group-hover:text-amber-500"></i>
            </a>


            {{-- CUSTOMER REPORT --}}
            <a href="{{ route('admin.reports.customers') }}"
                class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-md">

                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-violet-50 text-violet-500 transition group-hover:bg-violet-500 group-hover:text-white">
                    <i class="fa-solid fa-users text-lg"></i>
                </span>

                <span class="min-w-0 flex-1">
                    <span class="block font-bold text-slate-800 group-hover:text-violet-600">
                        Customer Report
                    </span>
                    <span class="mt-1 block text-xs leading-relaxed text-slate-500">
                        Track customer activity and purchases.
                    </span>
                </span>

                <i class="fa-solid fa-arrow-right text-xs text-slate-300 transition group-hover:translate-x-1 group-hover:text-violet-500"></i>
            </a>


            {{-- FINANCIAL REPORT --}}
            <a href="{{ route('admin.reports.financial') }}"
                class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">

                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-indigo-50 text-indigo-500 transition group-hover:bg-indigo-500 group-hover:text-white">
                    <i class="fa-solid fa-money-bill-transfer text-lg"></i>
                </span>

                <span class="min-w-0 flex-1">
                    <span class="block font-bold text-slate-800 group-hover:text-indigo-600">
                        Financial Report
                    </span>
                    <span class="mt-1 block text-xs leading-relaxed text-slate-500">
                        Review revenue and financial performance.
                    </span>
                </span>

                <i class="fa-solid fa-arrow-right text-xs text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-500"></i>
            </a>


            {{-- DELIVERY REPORT --}}
            <a href="{{ route('admin.reports.delivery') }}"
                class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-cyan-200 hover:shadow-md sm:col-span-2 xl:col-span-1">

                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-cyan-50 text-cyan-500 transition group-hover:bg-cyan-500 group-hover:text-white">
                    <i class="fa-solid fa-truck-fast text-lg"></i>
                </span>

                <span class="min-w-0 flex-1">
                    <span class="block font-bold text-slate-800 group-hover:text-cyan-600">
                        Delivery & Fulfillment
                    </span>
                    <span class="mt-1 block text-xs leading-relaxed text-slate-500">
                        Monitor shipping and order delivery.
                    </span>
                </span>

                <i class="fa-solid fa-arrow-right text-xs text-slate-300 transition group-hover:translate-x-1 group-hover:text-cyan-500"></i>
            </a>

        </div>

    </section>


    {{-- DATE FILTER --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 print:hidden">

        <div class="mb-4 flex items-center gap-3">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-rose-50 text-rose-500">
                <i class="fa-solid fa-calendar-days"></i>
            </span>

            <div>
                <h2 class="font-bold text-slate-800">Filter Reports</h2>
                <p class="text-xs text-slate-500">Select a date range to view your reports.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.reports.index') }}">

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto]">

                <div>
                    <label for="from_date" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        From Date
                    </label>

                    <input type="date"
                        id="from_date"
                        name="from_date"
                        value="{{ $fromDate }}"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                </div>

                <div>
                    <label for="to_date" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        To Date
                    </label>

                    <input type="date"
                        id="to_date"
                        name="to_date"
                        value="{{ $toDate }}"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                </div>

                <div class="flex items-end gap-2">

                    <button type="submit"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-rose-500 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-rose-600">
                        <i class="fa-solid fa-filter"></i>
                        Apply Filter
                    </button>

                    <a href="{{ route('admin.reports.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>

                </div>

            </div>

            @error('from_date')
                <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
            @enderror

            @error('to_date')
                <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
            @enderror

        </form>

    </section>


    {{-- SUMMARY CARDS --}}
    <section class="space-y-3">

        <div>
            <h2 class="text-base font-bold text-slate-800">Business Summary</h2>
            <p class="mt-1 text-xs text-slate-500">Overview of your store performance.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- REVENUE --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-500">Total Revenue</p>
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-emerald-50 text-lg font-bold text-emerald-600">৳</span>
                </div>

                <h2 class="mt-4 break-words text-2xl font-extrabold tracking-tight text-slate-800">
                    ৳{{ number_format($totalRevenue, 2) }}
                </h2>

                <p class="mt-1 text-xs text-slate-400">From completed orders</p>
            </div>


            {{-- ORDERS --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-500">Total Orders</p>
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-blue-50 text-lg text-blue-600">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </span>
                </div>

                <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-800">
                    {{ number_format($totalOrders) }}
                </h2>

                <p class="mt-1 text-xs text-slate-400">Including cancelled orders</p>
            </div>


            {{-- PRODUCTS SOLD --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-500">Products Sold</p>
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-rose-50 text-lg text-rose-600">
                        <i class="fa-solid fa-box"></i>
                    </span>
                </div>

                <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-800">
                    {{ number_format($productsSold) }}
                </h2>

                <p class="mt-1 text-xs text-slate-400">Units in completed orders</p>
            </div>


            {{-- AVERAGE ORDER VALUE --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-500">Average Order Value</p>
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-amber-50 text-lg text-amber-600">
                        <i class="fa-solid fa-chart-line"></i>
                    </span>
                </div>

                <h2 class="mt-4 break-words text-2xl font-extrabold tracking-tight text-slate-800">
                    ৳{{ number_format($averageOrderValue, 2) }}
                </h2>

                <p class="mt-1 text-xs text-slate-400">Per completed order</p>
            </div>

        </div>

    </section>


    {{-- SALES CHART --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">

        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-base font-bold text-slate-800 sm:text-lg">
                    Sales Overview
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    {{ $chartType }} completed sales
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Completed Orders
            </span>

        </div>

        <div class="relative h-64 sm:h-80">
            <canvas id="salesChart"></canvas>
        </div>

    </section>


    {{-- STATUS AND TOP PRODUCTS --}}
    <section class="grid gap-5 xl:grid-cols-2">

        {{-- ORDER STATUS --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">

            <div class="mb-6">
                <h2 class="font-bold text-slate-800 sm:text-lg">
                    Order Status Breakdown
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Orders within the selected period
                </p>
            </div>

            @php
                $statusStyles = [
                    'new' => ['New', 'bg-amber-500'],
                    'confirmed' => ['Confirmed', 'bg-emerald-500'],
                    'shipped' => ['Shipped', 'bg-blue-500'],
                    'complete' => ['Completed', 'bg-indigo-500'],
                    'cancelled' => ['Cancelled', 'bg-red-500'],
                ];

                $statusTotal = max(1, (int) $totalOrders);
            @endphp

            <div class="space-y-5">

                @foreach ($statusStyles as $key => [$label, $color])

                    @php
                        $count = (int) ($orderStatuses[$key] ?? 0);
                        $percentage = ($count / $statusTotal) * 100;
                    @endphp

                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <span class="text-sm font-semibold text-slate-600">
                                {{ $label }}
                            </span>

                            <span class="text-sm font-bold tabular-nums text-slate-800">
                                {{ number_format($count) }}
                            </span>
                        </div>

                        <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                            <div class="{{ $color }} h-full rounded-full transition-all duration-500"
                                style="width: {{ $percentage }}%">
                            </div>
                        </div>

                    </div>

                @endforeach

            </div>

        </div>


        {{-- TOP PRODUCTS --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">

            <div class="mb-5">
                <h2 class="font-bold text-slate-800 sm:text-lg">
                    Top Selling Products
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Based on completed orders
                </p>
            </div>

            {{-- DESKTOP TABLE --}}
            <div class="hidden overflow-x-auto sm:block">

                <table class="w-full text-left text-sm">

                    <thead class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="pb-3">Product</th>
                            <th class="pb-3 text-center">Sold</th>
                            <th class="pb-3 text-right">Revenue</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($topProducts as $product)

                            <tr>
                                <td class="py-4 pr-3 font-semibold text-slate-700">
                                    {{ $product->product_name }}
                                </td>

                                <td class="py-4 text-center text-slate-600">
                                    {{ number_format($product->units_sold) }}
                                </td>

                                <td class="py-4 text-right font-bold text-slate-700">
                                    ৳{{ number_format($product->revenue, 2) }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="py-10 text-center text-sm text-slate-400">
                                    No completed sales found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- MOBILE LIST --}}
            <div class="space-y-3 sm:hidden">

                @forelse ($topProducts as $product)

                    <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3">

                        <p class="break-words text-sm font-bold text-slate-800">
                            {{ $product->product_name }}
                        </p>

                        <div class="mt-2 flex items-center justify-between gap-3">
                            <span class="text-xs text-slate-500">
                                Sold: {{ number_format($product->units_sold) }}
                            </span>

                            <span class="text-sm font-bold text-emerald-600">
                                ৳{{ number_format($product->revenue, 2) }}
                            </span>
                        </div>

                    </div>

                @empty

                    <p class="py-8 text-center text-sm text-slate-400">
                        No completed sales found.
                    </p>

                @endforelse

            </div>

        </div>

    </section>


    {{-- RECENT ORDERS --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-6">

            <div>
                <h2 class="font-bold text-slate-800 sm:text-lg">
                    Recent Orders
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Latest orders within the selected period
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-full bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600">
                {{ $recentOrders->count() }} Recent Orders
            </span>

        </div>


        {{-- DESKTOP TABLE --}}
        <div class="hidden overflow-x-auto md:block">

            <table class="w-full min-w-[750px] text-left text-sm">

                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Order ID</th>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4 text-center">Items</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($recentOrders as $order)

                        @php
                            $statusColors = [
                                'new' => 'bg-amber-50 text-amber-700',
                                'confirmed' => 'bg-emerald-50 text-emerald-700',
                                'shipped' => 'bg-blue-50 text-blue-700',
                                'complete' => 'bg-indigo-50 text-indigo-700',
                                'cancelled' => 'bg-red-50 text-red-700',
                            ];
                        @endphp

                        <tr class="transition hover:bg-slate-50/70">

                            <td class="px-5 py-4 font-extrabold text-slate-700">
                                #{{ $order->id }}
                            </td>

                            <td class="px-5 py-4 font-medium text-slate-700">
                                {{ $order->customer_name }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                {{ $order->created_at->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-center text-slate-600">
                                {{ $order->items->sum('quantity') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusColors[$order->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right font-bold text-slate-700">
                                ৳{{ number_format((float) $order->total, 2) }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-slate-400">
                                <i class="fa-solid fa-receipt mb-2 block text-2xl"></i>
                                No orders found for this period.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- MOBILE ORDER CARDS --}}
        <div class="space-y-3 p-3 md:hidden">

            @forelse ($recentOrders as $order)

                @php
                    $statusColors = [
                        'new' => 'bg-amber-50 text-amber-700',
                        'confirmed' => 'bg-emerald-50 text-emerald-700',
                        'shipped' => 'bg-blue-50 text-blue-700',
                        'complete' => 'bg-indigo-50 text-indigo-700',
                        'cancelled' => 'bg-red-50 text-red-700',
                    ];
                @endphp

                <div class="rounded-xl border border-slate-200 bg-white p-4">

                    <div class="flex items-center justify-between gap-3">

                        <span class="font-extrabold text-slate-800">
                            Order #{{ $order->id }}
                        </span>

                        <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-bold {{ $statusColors[$order->status] ?? 'bg-slate-100 text-slate-600' }}">
                            {{ ucfirst($order->status) }}
                        </span>

                    </div>

                    <div class="mt-3 space-y-2 border-t border-slate-100 pt-3">

                        <div class="flex items-start justify-between gap-3 text-sm">
                            <span class="text-slate-400">Customer</span>
                            <span class="text-right font-semibold text-slate-700">
                                {{ $order->customer_name }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-slate-400">Date</span>
                            <span class="font-medium text-slate-600">
                                {{ $order->created_at->format('d M Y') }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-slate-400">Items</span>
                            <span class="font-medium text-slate-600">
                                {{ $order->items->sum('quantity') }}
                            </span>
                        </div>

                    </div>

                    <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-3">
                        <span class="text-xs font-semibold text-slate-500">
                            Order Total
                        </span>

                        <span class="text-base font-extrabold text-rose-600">
                            ৳{{ number_format((float) $order->total, 2) }}
                        </span>
                    </div>

                </div>

            @empty

                <div class="py-12 text-center text-sm text-slate-400">
                    <i class="fa-solid fa-receipt mb-2 block text-2xl"></i>
                    No orders found for this period.
                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection


{{-- CHART SCRIPT --}}
@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const salesLabels = @json($salesLabels);
        const salesValues = @json($salesValues);

        const salesCanvas = document.getElementById('salesChart');

        if (salesCanvas && typeof Chart !== 'undefined') {

            new Chart(salesCanvas, {
                type: 'line',

                data: {
                    labels: salesLabels,

                    datasets: [{
                        label: 'Revenue',
                        data: salesValues,

                        borderColor: '#f43f5e',
                        backgroundColor: 'rgba(244, 63, 94, 0.10)',

                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35,

                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#f43f5e',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 12,
                            displayColors: false,

                            callbacks: {
                                label: function(context) {
                                    return 'Revenue: ৳' +
                                        Number(context.raw).toLocaleString();
                                }
                            }
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,

                            ticks: {
                                maxTicksLimit: 6,

                                callback: function(value) {
                                    return '৳' +
                                        Number(value).toLocaleString();
                                }
                            },

                            grid: {
                                color: '#f1f5f9',
                                drawBorder: false
                            }
                        },

                        x: {
                            grid: {
                                display: false
                            },

                            ticks: {
                                maxRotation: 0,
                                autoSkip: true
                            }
                        }
                    }
                }
            });
        }

    });
</script>

@endpush
