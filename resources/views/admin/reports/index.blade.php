@extends('layouts.admin')

@section('admin-content')
    <div class="space-y-6 pb-8">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-800">
                    Reports Overview
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Monitor your store's sales and business performance.
                </p>
            </div>

            <button onclick="window.print()"
                class="rounded-lg border border-slate-200 bg-white px-4 py-2.5
            text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Print Report
            </button>
            <a href="{{ route('admin.reports.sales') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-rose-500 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-rose-600">
                <i class="fa-solid fa-chart-line"></i>
                Detailed Sales Report
            </a>
            <a href="{{ route('admin.reports.orders') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                <i class="fa-solid fa-receipt"></i>
                Order Report
            </a>
            <a href="{{ route('admin.reports.products') }}"
                class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-rose-200 hover:shadow-md">

                <h3 class="font-bold text-slate-800 group-hover:text-rose-600">
                    Product & Inventory Report
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Monitor product stock, inventory levels, categories, and estimated inventory value.
                </p>

                <span class="mt-4 inline-block text-sm font-semibold text-rose-500">
                    View Report →
                </span>

            </a>

            <a href="{{ route('admin.reports.categories') }}"
                class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-rose-200 hover:shadow-md">

                <h3 class="font-bold text-slate-800 group-hover:text-rose-600">
                    Category Report
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Analyze main categories, subcategories, product distribution, and inventory value.
                </p>

                <span class="mt-4 inline-block text-sm font-semibold text-rose-500">
                    View Report →
                </span>

            </a>

            <a href="{{ route('admin.reports.customers') }}"
                class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-rose-200 hover:shadow-md">

                <h3 class="font-bold text-slate-800 group-hover:text-rose-600">
                    Customer Report
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Analyze customer activity, repeat purchases, order history, and customer spending.
                </p>

                <span class="mt-4 inline-block text-sm font-semibold text-rose-500">
                    View Report →
                </span>

            </a>

            <a href="{{ route('admin.reports.financial') }}"
   class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-rose-200 hover:shadow-md">

    <h3 class="font-bold text-slate-800 group-hover:text-rose-600">
        Financial Report
    </h3>

    <p class="mt-2 text-sm text-slate-500">
        Track completed revenue, pending order values, cancelled orders, and financial performance.
    </p>

    <span class="mt-4 inline-block text-sm font-semibold text-rose-500">
        View Report →
    </span>

</a>
        </div>


        {{-- DATE FILTER --}}
        <form method="GET" action="{{ route('admin.reports.index') }}"
            class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto]">

                <div>
                    <label class="text-sm font-semibold text-slate-700">
                        From Date
                    </label>

                    <input type="date" name="from_date" value="{{ $fromDate }}"
                        class="mt-1.5 w-full rounded-lg border border-slate-200
                    px-3 py-2.5 text-sm focus:border-rose-400 focus:outline-none
                    focus:ring-2 focus:ring-rose-100">
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-700">
                        To Date
                    </label>

                    <input type="date" name="to_date" value="{{ $toDate }}"
                        class="mt-1.5 w-full rounded-lg border border-slate-200
                    px-3 py-2.5 text-sm focus:border-rose-400 focus:outline-none
                    focus:ring-2 focus:ring-rose-100">
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 rounded-lg bg-rose-500 px-5 py-2.5
                    text-sm font-bold text-white transition hover:bg-rose-600">
                        Apply Filter
                    </button>

                    <a href="{{ route('admin.reports.index') }}"
                        class="rounded-lg border border-slate-200 px-4 py-2.5
                    text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                </div>

            </div>

            @error('to_date')
                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
            @enderror

            @error('from_date')
                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
            @enderror

        </form>


        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- REVENUE --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Total Revenue
                    </p>

                    <span class="rounded-lg bg-emerald-50 p-2 text-emerald-600">
                        ৳
                    </span>
                </div>

                <h2 class="mt-4 text-2xl font-extrabold text-slate-800">
                    ৳{{ number_format($totalRevenue, 2) }}
                </h2>

                <p class="mt-1 text-xs text-slate-400">
                    From completed orders
                </p>
            </div>


            {{-- ORDERS --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Total Orders
                    </p>

                    <span class="rounded-lg bg-blue-50 p-2 text-blue-600">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </span>
                </div>

                <h2 class="mt-4 text-2xl font-extrabold text-slate-800">
                    {{ number_format($totalOrders) }}
                </h2>

                <p class="mt-1 text-xs text-slate-400">
                    Including cancelled orders
                </p>
            </div>


            {{-- PRODUCTS SOLD --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Products Sold
                    </p>

                    <span class="rounded-lg bg-rose-50 p-2 text-rose-600">
                        <i class="fa-solid fa-box"></i>
                    </span>
                </div>

                <h2 class="mt-4 text-2xl font-extrabold text-slate-800">
                    {{ number_format($productsSold) }}
                </h2>

                <p class="mt-1 text-xs text-slate-400">
                    Units in completed orders
                </p>
            </div>


            {{-- AVERAGE ORDER VALUE --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Average Order Value
                    </p>

                    <span class="rounded-lg bg-amber-50 p-2 text-amber-600">
                        <i class="fa-solid fa-chart-line"></i>
                    </span>
                </div>

                <h2 class="mt-4 text-2xl font-extrabold text-slate-800">
                    ৳{{ number_format($averageOrderValue, 2) }}
                </h2>

                <p class="mt-1 text-xs text-slate-400">
                    Per completed order
                </p>
            </div>

        </div>


        {{-- SALES CHART --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-slate-800">
                        Sales Overview
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        {{ $chartType }} completed sales
                    </p>
                </div>

                <span class="rounded-full bg-emerald-50 px-3 py-1
                text-xs font-semibold text-emerald-700">
                    Completed orders
                </span>
            </div>

            <div class="relative h-72">
                <canvas id="salesChart"></canvas>
            </div>

        </div>


        {{-- STATUS AND TOP PRODUCTS --}}
        <div class="grid gap-6 lg:grid-cols-2">

            {{-- ORDER STATUS --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                <h2 class="font-bold text-slate-800">
                    Order Status Breakdown
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Orders within the selected period
                </p>

                <div class="mt-5 space-y-4">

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

                    @foreach ($statusStyles as $key => [$label, $color])
                        @php
                            $count = (int) ($orderStatuses[$key] ?? 0);
                            $percentage = ($count / $statusTotal) * 100;
                        @endphp

                        <div>
                            <div class="mb-1.5 flex justify-between text-sm">
                                <span class="font-medium text-slate-600">
                                    {{ $label }}
                                </span>

                                <span class="font-bold text-slate-800">
                                    {{ $count }}
                                </span>
                            </div>

                            <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="{{ $color }} h-full rounded-full" style="width: {{ $percentage }}%">
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>


            {{-- TOP PRODUCTS --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                <h2 class="font-bold text-slate-800">
                    Top Selling Products
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Based on completed orders
                </p>

                <div class="mt-5 overflow-x-auto">

                    <table class="w-full text-left text-sm">

                        <thead class="border-b border-slate-100 text-xs uppercase text-slate-400">
                            <tr>
                                <th class="pb-3">Product</th>
                                <th class="pb-3 text-center">Sold</th>
                                <th class="pb-3 text-right">Revenue</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($topProducts as $product)
                                <tr>
                                    <td class="py-3 font-semibold text-slate-700">
                                        {{ $product->product_name }}
                                    </td>

                                    <td class="py-3 text-center text-slate-600">
                                        {{ number_format($product->units_sold) }}
                                    </td>

                                    <td class="py-3 text-right font-semibold text-slate-700">
                                        ৳{{ number_format($product->revenue, 2) }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="py-8 text-center text-slate-400">
                                        No completed sales found.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        {{-- RECENT ORDERS --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

            <h2 class="font-bold text-slate-800">
                Recent Orders
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Latest orders within the selected period
            </p>

            <div class="mt-5 overflow-x-auto">

                <table class="w-full min-w-[650px] text-left text-sm">

                    <thead class="border-b border-slate-100 text-xs uppercase text-slate-400">
                        <tr>
                            <th class="pb-3">Order ID</th>
                            <th class="pb-3">Customer</th>
                            <th class="pb-3">Date</th>
                            <th class="pb-3">Items</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3 text-right">Total</th>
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

                            <tr>
                                <td class="py-3 font-bold text-slate-700">
                                    #{{ $order->id }}
                                </td>

                                <td class="py-3 text-slate-600">
                                    {{ $order->customer_name }}
                                </td>

                                <td class="py-3 text-slate-500">
                                    {{ $order->created_at->format('d M Y') }}
                                </td>

                                <td class="py-3 text-slate-600">
                                    {{ $order->items->sum('quantity') }}
                                </td>

                                <td class="py-3">
                                    <span
                                        class="rounded-full px-2.5 py-1 text-xs font-semibold
                                    {{ $statusColors[$order->status] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>

                                <td class="py-3 text-right font-semibold text-slate-700">
                                    ৳{{ number_format((float) $order->total, 2) }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">
                                    No orders found for this period.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const salesLabels = @json($salesLabels);
        const salesValues = @json($salesValues);

        const salesCanvas = document.getElementById('salesChart');

        if (salesCanvas) {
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
                        pointHoverRadius: 6
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return '৳' + Number(context.raw).toLocaleString();
                                }
                            }
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,

                            ticks: {
                                callback: function(value) {
                                    return '৳' + Number(value).toLocaleString();
                                }
                            },

                            grid: {
                                color: '#f1f5f9'
                            }
                        },

                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    </script>
@endpush
