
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

                <span class="text-sm text-slate-500">Financial Report</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Financial Report
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Review completed revenue and order values for your selected period.
            </p>
        </div>

        <button type="button"
                onclick="window.print()"
                class="rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">
            Print Report
        </button>
    </div>


    {{-- DATE FILTER --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-4">
            <h2 class="text-base font-bold text-slate-800">
                Select Report Period
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Choose a predefined period or select a custom date range.
            </p>
        </div>

        <form action="{{ route('admin.reports.financial') }}"
              method="GET"
              class="space-y-4">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                {{-- Period --}}
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Report Period
                    </label>

                    <select name="period"
                            id="financial-period"
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">

                        <option value="today" @selected($period === 'today')>
                            Today
                        </option>

                        <option value="last_7_days" @selected($period === 'last_7_days')>
                            Last 7 Days
                        </option>

                        <option value="this_month" @selected($period === 'this_month')>
                            This Month
                        </option>

                        <option value="last_month" @selected($period === 'last_month')>
                            Last Month
                        </option>

                        <option value="custom" @selected($period === 'custom')>
                            Custom Range
                        </option>

                    </select>
                </div>

                {{-- From Date --}}
                <div id="financial-from-wrapper">
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                        From Date
                    </label>

                    <input type="date"
                           name="from_date"
                           value="{{ $period === 'custom' ? $fromDate->format('Y-m-d') : '' }}"
                           class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                </div>

                {{-- To Date --}}
                <div id="financial-to-wrapper">
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                        To Date
                    </label>

                    <input type="date"
                           name="to_date"
                           value="{{ $period === 'custom' ? $toDate->format('Y-m-d') : '' }}"
                           class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                </div>

            </div>

            <div class="flex flex-wrap gap-2">

                <button type="submit"
                        class="rounded-lg bg-rose-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-600">
                    Generate Report
                </button>

                <a href="{{ route('admin.reports.financial') }}"
                   class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>

            </div>

        </form>

        <div class="mt-4 rounded-lg bg-rose-50 px-4 py-3">
            <p class="text-sm text-rose-700">
                <span class="font-semibold">Report period:</span>
                {{ $fromDate->format('d M Y') }}
                –
                {{ $toDate->format('d M Y') }}
            </p>
        </div>

    </div>


    {{-- COMPLETED REVENUE --}}
    <div class="rounded-xl border border-emerald-100 bg-white p-5 shadow-sm">

        <p class="text-sm font-semibold text-slate-500">
            Completed Order Revenue
        </p>

        <h2 class="mt-2 text-3xl font-bold text-emerald-600">
            ৳{{ number_format($completedRevenue, 2) }}
        </h2>

        <p class="mt-2 text-xs text-slate-400">
            Revenue from completed orders during the selected period
        </p>

    </div>


    {{-- FINANCIAL STATISTICS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- Completed Orders --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Completed Orders
            </p>

            <h2 class="mt-2 text-3xl font-bold text-emerald-600">
                {{ number_format($completedOrderCount) }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                Successfully completed orders
            </p>
        </div>

        {{-- Average Order Value --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Average Order Value
            </p>

            <h2 class="mt-2 text-2xl font-bold text-indigo-600">
                ৳{{ number_format($averageOrderValue, 2) }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                Average value per completed order
            </p>
        </div>

        {{-- Pending Orders --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Pending Orders
            </p>

            <h2 class="mt-2 text-3xl font-bold text-amber-500">
                {{ number_format($pendingOrderCount) }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                New, confirmed, and shipped orders
            </p>
        </div>

        {{-- Pending Value --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Pending Order Value
            </p>

            <h2 class="mt-2 text-2xl font-bold text-amber-600">
                ৳{{ number_format($pendingOrderValue, 2) }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                Value of orders not yet completed
            </p>
        </div>

        {{-- Cancelled Orders --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Cancelled Orders
            </p>

            <h2 class="mt-2 text-3xl font-bold text-rose-600">
                {{ number_format($cancelledOrderCount) }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                Orders cancelled during this period
            </p>
        </div>

        {{-- Cancelled Value --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Cancelled Order Value
            </p>

            <h2 class="mt-2 text-2xl font-bold text-rose-600">
                ৳{{ number_format($cancelledOrderValue, 2) }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                Value of cancelled orders
            </p>
        </div>

    </div>


    {{-- ORDER VALUE SUMMARY --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <h2 class="text-base font-bold text-slate-800">
            Order Value Summary
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Financial summary across all order statuses.
        </p>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-sm text-slate-500">
                    Total Orders
                </p>

                <p class="mt-2 text-2xl font-bold text-slate-800">
                    {{ number_format($totalOrderCount) }}
                </p>
            </div>

            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-sm text-slate-500">
                    Total Order Value
                </p>

                <p class="mt-2 text-2xl font-bold text-slate-800">
                    ৳{{ number_format($totalOrderValue, 2) }}
                </p>
            </div>

        </div>

    </div>


    {{-- REVENUE BREAKDOWN --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-base font-bold text-slate-800">
                Daily Revenue Breakdown
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Completed order revenue grouped by order date.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[600px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-bold">Date</th>
                        <th class="px-5 py-4 font-bold">Completed Orders</th>
                        <th class="px-5 py-4 font-bold">Revenue</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($revenueBreakdown as $row)

                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4 font-medium text-slate-700">
                                {{ \Carbon\Carbon::parse($row->report_date)->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ number_format($row->order_count) }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-emerald-600">
                                ৳{{ number_format((float) $row->revenue, 2) }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="px-5 py-12 text-center">
                                <p class="font-semibold text-slate-700">
                                    No completed orders found
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    There is no completed order revenue for this period.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


{{-- DATE FILTER SCRIPT --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const periodSelect = document.getElementById('financial-period');
        const fromWrapper = document.getElementById('financial-from-wrapper');
        const toWrapper = document.getElementById('financial-to-wrapper');

        function toggleCustomDates() {
            const isCustom = periodSelect.value === 'custom';

            fromWrapper.style.display = isCustom ? 'block' : 'none';
            toWrapper.style.display = isCustom ? 'block' : 'none';
        }

        periodSelect.addEventListener('change', toggleCustomDates);

        toggleCustomDates();
    });
</script>
@endpush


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
            size: portrait;
            margin: 12mm;
        }
    }
</style>
@endpush

@endsection
