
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
                Order Report
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Monitor orders, track their statuses, and review completed revenue.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.reports.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                <i class="fa-solid fa-arrow-left"></i>
                Reports Overview
            </a>

            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 rounded-xl bg-rose-500 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-rose-600">
                <i class="fa-solid fa-print"></i>
                Print Report
            </button>
        </div>
    </div>


    {{-- DATE AND ORDER FILTERS --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-5">
            <h2 class="font-bold text-slate-800">Filter Orders</h2>
            <p class="mt-1 text-xs text-slate-500">
                Select a date range, filter by status, or search for a particular order.
            </p>
        </div>

        <form action="{{ route('admin.reports.orders') }}"
              method="GET"
              id="order-filter-form"
              class="space-y-4">

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- PERIOD --}}
                <div>
                    <label for="period"
                           class="mb-1.5 block text-sm font-semibold text-slate-700">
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

                {{-- STATUS --}}
                <div>
                    <label for="status"
                           class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Order Status
                    </label>

                    <select name="status"
                            id="status"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100">

                        <option value="">All Statuses</option>

                        <option value="new" {{ $status === 'new' ? 'selected' : '' }}>
                            New
                        </option>

                        <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>
                            Confirmed
                        </option>

                        <option value="shipped" {{ $status === 'shipped' ? 'selected' : '' }}>
                            Shipped
                        </option>

                        <option value="complete" {{ $status === 'complete' ? 'selected' : '' }}>
                            Completed
                        </option>

                        <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>
                            Cancelled
                        </option>
                    </select>
                </div>

                {{-- SEARCH --}}
                <div>
                    <label for="search"
                           class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Search Orders
                    </label>

                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>

                        <input type="text"
                               name="search"
                               id="search"
                               value="{{ $search }}"
                               placeholder="Order ID, name or mobile"
                               class="w-full rounded-xl border border-slate-200 py-2.5 pl-9 pr-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                    </div>
                </div>

                {{-- FILTER BUTTONS --}}
                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-700">
                        <i class="fa-solid fa-filter"></i>
                        Apply
                    </button>

                    <a href="{{ route('admin.reports.orders') }}"
                       title="Reset filters"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-slate-600 transition hover:bg-slate-50">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>

            </div>


            {{-- CUSTOM DATE FIELDS --}}
            <div id="custom-date-fields"
                 class="{{ $period === 'custom' ? '' : 'hidden' }} grid grid-cols-1 gap-4 border-t border-slate-100 pt-4 sm:grid-cols-2">

                <div>
                    <label for="from_date"
                           class="mb-1.5 block text-sm font-semibold text-slate-700">
                        From Date
                    </label>

                    <input type="date"
                           name="from_date"
                           id="from_date"
                           value="{{ $fromDate }}"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                </div>

                <div>
                    <label for="to_date"
                           class="mb-1.5 block text-sm font-semibold text-slate-700">
                        To Date
                    </label>

                    <input type="date"
                           name="to_date"
                           id="to_date"
                           value="{{ $toDate }}"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                </div>

            </div>

            {{-- VALIDATION ERRORS --}}
            @error('from_date')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            @error('to_date')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            @error('status')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            @error('search')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                <p class="text-xs text-slate-500">
                    Period:
                    <span class="font-semibold text-slate-700">
                        {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
                        –
                        {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}
                    </span>
                </p>

                <p class="text-xs text-slate-400">
                    Statistics reflect the entire selected date range.
                </p>
            </div>

        </form>
    </div>


    {{-- ORDER SUMMARY CARDS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- TOTAL ORDERS --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Orders</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-slate-800">
                        {{ number_format($totalOrders) }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                    <i class="fa-solid fa-cart-shopping text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                All orders, including cancelled orders
            </p>
        </div>


        {{-- NEW ORDERS --}}
        <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">New Orders</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-slate-800">
                        {{ number_format($newOrders) }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-500">
                    <i class="fa-solid fa-bell text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Awaiting order processing
            </p>
        </div>


        {{-- CONFIRMED ORDERS --}}
        <div class="rounded-2xl border border-indigo-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Confirmed Orders</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-slate-800">
                        {{ number_format($confirmedOrders) }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-500">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Orders successfully confirmed
            </p>
        </div>


        {{-- SHIPPED ORDERS --}}
        <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Shipped Orders</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-slate-800">
                        {{ number_format($shippedOrders) }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                    <i class="fa-solid fa-truck-fast text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Orders currently shipped
            </p>
        </div>


        {{-- COMPLETED ORDERS --}}
        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Completed Orders</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-slate-800">
                        {{ number_format($completedOrders) }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-500">
                    <i class="fa-solid fa-check-double text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Successfully completed orders
            </p>
        </div>


        {{-- CANCELLED ORDERS --}}
        <div class="rounded-2xl border border-red-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Cancelled Orders</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-slate-800">
                        {{ number_format($cancelledOrders) }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-500">
                    <i class="fa-solid fa-circle-xmark text-xl"></i>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-400">
                Orders cancelled during this period
            </p>
        </div>

    </div>


    {{-- COMPLETED REVENUE --}}
    <div class="rounded-2xl border border-rose-100 bg-gradient-to-r from-rose-50 via-white to-emerald-50 p-5 shadow-sm sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-600">
                    Completed Order Revenue
                </p>

                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-800">
                    ৳{{ number_format($completedRevenue, 2) }}
                </h2>

                <p class="mt-2 text-xs text-slate-500">
                    Revenue from completed orders only within the selected date range.
                </p>
            </div>

            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-100 text-rose-500">
                <i class="fa-solid fa-sack-dollar text-2xl"></i>
            </div>
        </div>
    </div>


    {{-- ORDERS TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-extrabold text-slate-800">
                    Order Details
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Review and search orders within the selected period.
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                {{ number_format($orders->total()) }} matching orders
            </span>
        </div>


        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-bold">Order</th>
                        <th class="px-5 py-4 font-bold">Customer</th>
                        <th class="px-5 py-4 font-bold">Mobile</th>
                        <th class="px-5 py-4 text-center font-bold">Items</th>
                        <th class="px-5 py-4 font-bold">Date</th>
                        <th class="px-5 py-4 text-center font-bold">Status</th>
                        <th class="px-5 py-4 text-right font-bold">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($orders as $order)

                        @php
                            $statusStyles = [
                                'new' => 'bg-blue-50 text-blue-700',
                                'confirmed' => 'bg-indigo-50 text-indigo-700',
                                'shipped' => 'bg-amber-50 text-amber-700',
                                'complete' => 'bg-emerald-50 text-emerald-700',
                                'cancelled' => 'bg-red-50 text-red-700',
                            ];

                            $statusLabels = [
                                'new' => 'New',
                                'confirmed' => 'Confirmed',
                                'shipped' => 'Shipped',
                                'complete' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ];

                            $itemQuantity = $order->items->sum('quantity');
                        @endphp

                        <tr class="transition hover:bg-rose-50/30">

                            {{-- ORDER ID --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-bold text-slate-800">
                                    #{{ $order->id }}
                                </span>
                            </td>

                            {{-- CUSTOMER --}}
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-700">
                                    {{ $order->customer_name }}
                                </p>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ $order->address }}
                                </p>
                            </td>

                            {{-- MOBILE --}}
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $order->mobile }}
                            </td>

                            {{-- ITEMS --}}
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">
                                    {{ number_format($itemQuantity) }}
                                </span>
                            </td>

                            {{-- DATE --}}
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $order->created_at->format('d M Y') }}

                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ $order->created_at->format('h:i A') }}
                                </p>
                            </td>

                            {{-- STATUS --}}
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $statusStyles[$order->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </td>

                            {{-- TOTAL --}}
                            <td class="whitespace-nowrap px-5 py-4 text-right font-bold text-slate-800">
                                ৳{{ number_format((float) $order->total, 2) }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-receipt text-2xl"></i>
                                </div>

                                <h3 class="mt-4 font-bold text-slate-700">
                                    No orders found
                                </h3>

                                <p class="mt-1 text-sm text-slate-400">
                                    Try changing your date range, status, or search keyword.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>


        {{-- PAGINATION --}}
        @if ($orders->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</div>


{{-- FILTER SCRIPT --}}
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


        // Prevent selecting an end date before the start date.
        fromDate.addEventListener('change', function () {
            toDate.min = fromDate.value;
        });

        if (fromDate.value) {
            toDate.min = fromDate.value;
        }

    });
</script>
@endpush

@endsection
