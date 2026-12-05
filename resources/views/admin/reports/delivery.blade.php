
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

                <span class="text-sm text-slate-500">Delivery Report</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Delivery & Fulfillment Report
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Monitor order fulfillment progress and customer delivery information.
            </p>
        </div>

        <button type="button"
                onclick="window.print()"
                class="rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">
            Print Report
        </button>
    </div>


    {{-- DATE AND ORDER FILTERS --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-4">
            <h2 class="text-base font-bold text-slate-800">
                Filter Delivery Orders
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Select a date range, order status, or search for a customer.
            </p>
        </div>

        <form action="{{ route('admin.reports.delivery') }}"
              method="GET"
              class="space-y-4">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

                {{-- Period --}}
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Report Period
                    </label>

                    <select name="period"
                            id="delivery-period"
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
                <div id="delivery-from-wrapper">
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                        From Date
                    </label>

                    <input type="date"
                           name="from_date"
                           value="{{ $period === 'custom' ? $fromDate->format('Y-m-d') : '' }}"
                           class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                </div>

                {{-- To Date --}}
                <div id="delivery-to-wrapper">
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                        To Date
                    </label>

                    <input type="date"
                           name="to_date"
                           value="{{ $period === 'custom' ? $toDate->format('Y-m-d') : '' }}"
                           class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                </div>

                {{-- Status --}}
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Order Status
                    </label>

                    <select name="status"
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">

                        <option value="">All Statuses</option>

                        <option value="new" @selected($status === 'new')>
                            New
                        </option>

                        <option value="confirmed" @selected($status === 'confirmed')>
                            Confirmed
                        </option>

                        <option value="shipped" @selected($status === 'shipped')>
                            Shipped
                        </option>

                        <option value="complete" @selected($status === 'complete')>
                            Completed
                        </option>

                        <option value="cancelled" @selected($status === 'cancelled')>
                            Cancelled
                        </option>

                    </select>
                </div>

            </div>

            {{-- Search --}}
            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Search Orders
                </label>

                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Order ID, customer name, mobile, or delivery address..."
                       class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
            </div>

            <div class="flex flex-wrap gap-2">

                <button type="submit"
                        class="rounded-lg bg-rose-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-600">
                    Apply Filters
                </button>

                <a href="{{ route('admin.reports.delivery') }}"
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


    {{-- ORDER STATISTICS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- Total Orders --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Orders</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-800">
                {{ number_format($totalOrders) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Orders placed during this period</p>
        </div>

        {{-- New Orders --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">New Orders</p>
            <h2 class="mt-2 text-3xl font-bold text-indigo-600">
                {{ number_format($newOrders) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Awaiting confirmation</p>
        </div>

        {{-- Confirmed Orders --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Confirmed Orders</p>
            <h2 class="mt-2 text-3xl font-bold text-blue-600">
                {{ number_format($confirmedOrders) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Confirmed for processing</p>
        </div>

        {{-- Shipped Orders --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Shipped Orders</p>
            <h2 class="mt-2 text-3xl font-bold text-amber-600">
                {{ number_format($shippedOrders) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Marked as shipped</p>
        </div>

        {{-- Completed Orders --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Completed Orders</p>
            <h2 class="mt-2 text-3xl font-bold text-emerald-600">
                {{ number_format($completedOrders) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Marked as complete</p>
        </div>

        {{-- Cancelled Orders --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Cancelled Orders</p>
            <h2 class="mt-2 text-3xl font-bold text-rose-600">
                {{ number_format($cancelledOrders) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Cancelled during this period</p>
        </div>

    </div>


    {{-- ORDER VALUE BY STATUS --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <h2 class="text-base font-bold text-slate-800">
            Order Value by Status
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Total order value grouped by current fulfillment status.
        </p>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

            <div class="rounded-lg bg-indigo-50 p-4">
                <p class="text-xs font-semibold text-indigo-600">New</p>
                <p class="mt-2 text-lg font-bold text-indigo-700">
                    ৳{{ number_format($newOrderValue, 2) }}
                </p>
            </div>

            <div class="rounded-lg bg-blue-50 p-4">
                <p class="text-xs font-semibold text-blue-600">Confirmed</p>
                <p class="mt-2 text-lg font-bold text-blue-700">
                    ৳{{ number_format($confirmedOrderValue, 2) }}
                </p>
            </div>

            <div class="rounded-lg bg-amber-50 p-4">
                <p class="text-xs font-semibold text-amber-600">Shipped</p>
                <p class="mt-2 text-lg font-bold text-amber-700">
                    ৳{{ number_format($shippedOrderValue, 2) }}
                </p>
            </div>

            <div class="rounded-lg bg-emerald-50 p-4">
                <p class="text-xs font-semibold text-emerald-600">Completed</p>
                <p class="mt-2 text-lg font-bold text-emerald-700">
                    ৳{{ number_format($completedOrderValue, 2) }}
                </p>
            </div>

            <div class="rounded-lg bg-rose-50 p-4">
                <p class="text-xs font-semibold text-rose-600">Cancelled</p>
                <p class="mt-2 text-lg font-bold text-rose-700">
                    ৳{{ number_format($cancelledOrderValue, 2) }}
                </p>
            </div>

        </div>

    </div>


    {{-- DELIVERY ORDERS TABLE --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-base font-bold text-slate-800">
                Delivery Order Details
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Showing {{ $orders->firstItem() ?? 0 }}
                to {{ $orders->lastItem() ?? 0 }}
                of {{ number_format($orders->total()) }} orders
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1000px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-bold">Order</th>
                        <th class="px-5 py-4 font-bold">Customer</th>
                        <th class="px-5 py-4 font-bold">Mobile</th>
                        <th class="px-5 py-4 font-bold">Delivery Address</th>
                        <th class="px-5 py-4 font-bold">Order Date</th>
                        <th class="px-5 py-4 font-bold">Order Total</th>
                        <th class="px-5 py-4 font-bold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($orders as $order)

                        @php
                            $statusStyles = [
                                'new' => 'bg-indigo-50 text-indigo-600',
                                'confirmed' => 'bg-blue-50 text-blue-600',
                                'shipped' => 'bg-amber-50 text-amber-600',
                                'complete' => 'bg-emerald-50 text-emerald-600',
                                'cancelled' => 'bg-rose-50 text-rose-600',
                            ];

                            $statusLabels = [
                                'new' => 'New',
                                'confirmed' => 'Confirmed',
                                'shipped' => 'Shipped',
                                'complete' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ];
                        @endphp

                        <tr class="transition hover:bg-slate-50">

                            {{-- Order ID --}}
                            <td class="px-5 py-4">
                                <span class="font-semibold text-slate-800">
                                    #{{ $order->id }}
                                </span>
                            </td>

                            {{-- Customer --}}
                            <td class="px-5 py-4 font-medium text-slate-700">
                                {{ $order->customer_name }}
                            </td>

                            {{-- Mobile --}}
                            <td class="px-5 py-4 text-slate-600">
                                {{ $order->mobile }}
                            </td>

                            {{-- Address --}}
                            <td class="max-w-xs px-5 py-4 text-slate-600">
                                <span title="{{ $order->address }}"
                                      class="block truncate">
                                    {{ $order->address ?: '—' }}
                                </span>
                            </td>

                            {{-- Order Date --}}
                            <td class="px-5 py-4 text-slate-600">
                                {{ $order->created_at?->format('d M Y') ?? '—' }}
                            </td>

                            {{-- Total --}}
                            <td class="px-5 py-4 font-semibold text-slate-800">
                                ৳{{ number_format((float) $order->total, 2) }}
                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusStyles[$order->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="font-semibold text-slate-700">
                                    No orders found
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Try changing your date range or filters.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($orders->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</div>


{{-- CUSTOM DATE SCRIPT --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const periodSelect = document.getElementById('delivery-period');
        const fromWrapper = document.getElementById('delivery-from-wrapper');
        const toWrapper = document.getElementById('delivery-to-wrapper');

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
            size: landscape;
            margin: 12mm;
        }
    }
</style>
@endpush

@endsection
