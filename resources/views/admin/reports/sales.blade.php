
@extends('layouts.admin')

@section('admin-content')

<div class="space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2">
                <span class="h-1 w-8 rounded-full bg-rose-400"></span>
                <p class="text-xs font-extrabold uppercase tracking-[.18em] text-rose-500">
                    Reports
                </p>
            </div>

            <h1 class="text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">
                Sales Report
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Analyze your completed sales, revenue, and order performance.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.reports.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                <i class="fa-solid fa-arrow-left"></i>
                Reports Overview
            </a>

            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 rounded-xl bg-rose-500 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-rose-600">
                <i class="fa-solid fa-print"></i>
                Print Report
            </button>
        </div>
    </div>


    {{-- DATE FILTER --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-4">
            <h2 class="font-bold text-slate-800">Filter Sales</h2>
            <p class="mt-1 text-xs text-slate-500">
                Select a reporting period or enter your own date range.
            </p>
        </div>

        <form action="{{ route('admin.reports.sales') }}"
              method="GET"
              id="sales-filter-form"
              class="space-y-4">

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                <div>
                    <label for="period" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Reporting Period
                    </label>

                    <select name="period"
                            id="period"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100">

                        <option value="today" {{ $period === 'today' ? 'selected' : '' }}>
                            Today
                        </option>

                        <option value="last_7_days" {{ $period === 'last_7_days' ? 'selected' : '' }}>
                            Last 7 Days
                        </option>

                        <option value="this_month" {{ $period === 'this_month' ? 'selected' : '' }}>
                            This Month
                        </option>

                        <option value="last_month" {{ $period === 'last_month' ? 'selected' : '' }}>
                            Last Month
                        </option>

                        <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>
                            Custom Range
                        </option>
                    </select>
                </div>

                <div id="custom-date-fields"
                     class="{{ $period === 'custom' ? '' : 'hidden' }} sm:col-span-2">

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="from_date" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                From Date
                            </label>

                            <input type="date"
                                   name="from_date"
                                   id="from_date"
                                   value="{{ $fromDate }}"
                                   class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                        </div>

                        <div>
                            <label for="to_date" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                To Date
                            </label>

                            <input type="date"
                                   name="to_date"
                                   id="to_date"
                                   value="{{ $toDate }}"
                                   class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                        </div>
                    </div>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-700">
                        <i class="fa-solid fa-filter"></i>
                        Apply Filter
                    </button>

                    <a href="{{ route('admin.reports.sales') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                       title="Reset filters">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </div>

            @error('from_date')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            @error('to_date')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            <p class="text-xs text-slate-500">
                Showing completed sales from
                <span class="font-semibold text-slate-700">
                    {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
                </span>
                to
                <span class="font-semibold text-slate-700">
                    {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}
                </span>
            </p>
        </form>
    </div>


    {{-- SALES SUMMARY --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- REVENUE --}}
        <div class="rounded-2xl border border-rose-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Revenue</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-slate-800">
                        ৳{{ number_format($totalRevenue, 2) }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-500">
                    <i class="fa-solid fa-sack-dollar text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Revenue from completed orders
            </p>
        </div>


        {{-- COMPLETED ORDERS --}}
        <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Completed Orders</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-slate-800">
                        {{ number_format($totalOrders) }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-500">
                    <i class="fa-solid fa-bag-shopping text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Successfully completed orders
            </p>
        </div>


        {{-- PRODUCTS SOLD --}}
        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Products Sold</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-slate-800">
                        {{ number_format($productsSold) }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-500">
                    <i class="fa-solid fa-box-open text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Total units in completed orders
            </p>
        </div>


        {{-- AVERAGE ORDER VALUE --}}
        <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Average Order Value</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-slate-800">
                        ৳{{ number_format($averageOrderValue, 2) }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                    <i class="fa-solid fa-chart-line text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Average revenue per completed order
            </p>
        </div>

    </div>


    {{-- SALES CHART --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

        <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-extrabold text-slate-800">
                    Revenue Trend
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    {{ $chartType }} sales performance for the selected period.
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-full bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600">
                {{ $chartType }} Report
            </span>
        </div>

        <div class="relative h-72 w-full sm:h-80">
            <canvas id="sales-detail-chart"></canvas>
        </div>
    </div>


    {{-- SALES BREAKDOWN TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-extrabold text-slate-800">
                    Sales Breakdown
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Revenue and completed orders by {{ strtolower($chartType) }} period.
                </p>
            </div>

            <span class="text-xs font-semibold text-slate-400">
                {{ $salesBreakdown->count() }} {{ strtolower($chartType) }} periods
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-bold">
                            {{ $chartType === 'Daily' ? 'Date' : 'Month' }}
                        </th>

                        <th class="px-5 py-4 text-center font-bold">
                            Completed Orders
                        </th>

                        <th class="px-5 py-4 text-right font-bold">
                            Revenue
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($salesBreakdown as $row)
                        <tr class="transition hover:bg-rose-50/30">

                            <td class="px-5 py-4 font-semibold text-slate-700">
                                {{ $row['label'] }}
                            </td>

                            <td class="px-5 py-4 text-center text-slate-600">
                                {{ number_format($row['total_orders']) }}
                            </td>

                            <td class="px-5 py-4 text-right font-bold text-slate-800">
                                ৳{{ number_format($row['revenue'], 2) }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-12 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-chart-column text-xl"></i>
                                </div>

                                <p class="mt-3 font-semibold text-slate-600">
                                    No sales data available
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Try selecting a different reporting period.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

                @if ($salesBreakdown->isNotEmpty())
                    <tfoot class="border-t-2 border-slate-200 bg-slate-50">
                        <tr>
                            <td class="px-5 py-4 font-extrabold text-slate-800">
                                Total
                            </td>

                            <td class="px-5 py-4 text-center font-extrabold text-slate-800">
                                {{ number_format($salesBreakdown->sum('total_orders')) }}
                            </td>

                            <td class="px-5 py-4 text-right font-extrabold text-rose-600">
                                ৳{{ number_format($salesBreakdown->sum('revenue'), 2) }}
                            </td>
                        </tr>
                    </tfoot>
                @endif

            </table>
        </div>
    </div>

</div>


{{-- CUSTOM DATE FILTER SCRIPT --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const periodSelect = document.getElementById('period');
        const customDateFields = document.getElementById('custom-date-fields');
        const fromDate = document.getElementById('from_date');
        const toDate = document.getElementById('to_date');

        function toggleCustomDates() {
            const isCustom = periodSelect.value === 'custom';

            customDateFields.classList.toggle('hidden', !isCustom);

            fromDate.required = isCustom;
            toDate.required = isCustom;
        }

        periodSelect.addEventListener('change', toggleCustomDates);

        toggleCustomDates();


        // Keep the end date from being earlier than the start date.
        fromDate.addEventListener('change', function () {
            toDate.min = fromDate.value;
        });

        if (fromDate.value) {
            toDate.min = fromDate.value;
        }


        // SALES CHART
        const canvas = document.getElementById('sales-detail-chart');

        const labels = @json($salesLabels);
        const values = @json($salesValues);

        if (canvas && typeof Chart !== 'undefined') {

            new Chart(canvas, {
                type: 'line',

                data: {
                    labels: labels,

                    datasets: [{
                        label: 'Revenue',
                        data: values,

                        borderColor: '#f43f5e',
                        backgroundColor: 'rgba(244, 63, 94, 0.10)',

                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35,

                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#f43f5e'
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
                            callbacks: {
                                label: function (context) {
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
                                callback: function (value) {
                                    return '৳' +
                                        Number(value).toLocaleString();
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
    });
</script>
@endpush

@endsection
