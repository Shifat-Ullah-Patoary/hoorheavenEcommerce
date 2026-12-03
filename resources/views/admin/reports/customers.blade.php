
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
                <span class="text-sm text-slate-500">Customer Report</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Customer Report
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Understand your customers, repeat purchases, and customer spending.
            </p>
        </div>

        <button type="button"
                onclick="window.print()"
                class="rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">
            Print Report
        </button>
    </div>


    {{-- CUSTOMER STATISTICS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total Customers --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Customers</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-800">
                {{ number_format($totalCustomers) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">
                Unique mobile numbers
            </p>
        </div>

        {{-- New Customers --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">New Customers</p>
            <h2 class="mt-2 text-3xl font-bold text-indigo-600">
                {{ number_format($newCustomers) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">
                First order placed this month
            </p>
        </div>

        {{-- Repeat Customers --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Repeat Customers</p>
            <h2 class="mt-2 text-3xl font-bold text-amber-500">
                {{ number_format($repeatCustomers) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">
                Customers with multiple orders
            </p>
        </div>

        {{-- Customer Revenue --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Completed Order Revenue
            </p>
            <h2 class="mt-2 text-2xl font-bold text-emerald-600">
                ৳{{ number_format($customerRevenue, 2) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">
                Revenue from completed orders
            </p>
        </div>

    </div>


    {{-- SEARCH FILTER --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-4">
            <h2 class="text-base font-bold text-slate-800">
                Search Customers
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Find customers using their name or mobile number.
            </p>
        </div>

        <form action="{{ route('admin.reports.customers') }}"
              method="GET"
              class="flex flex-col gap-3 sm:flex-row">

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Search customer name or mobile number..."
                   class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 rounded-lg bg-rose-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-600 sm:flex-none">
                    Search
                </button>

                <a href="{{ route('admin.reports.customers') }}"
                   class="rounded-lg border border-slate-200 px-5 py-2.5 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>

        </form>
    </div>


    {{-- CUSTOMER TABLE --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-base font-bold text-slate-800">
                Customer Details
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Showing {{ $customers->firstItem() ?? 0 }}
                to {{ $customers->lastItem() ?? 0 }}
                of {{ number_format($customers->total()) }} customers
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-bold">Customer</th>
                        <th class="px-5 py-4 font-bold">Mobile Number</th>
                        <th class="px-5 py-4 font-bold">Total Orders</th>
                        <th class="px-5 py-4 font-bold">Completed Orders</th>
                        <th class="px-5 py-4 font-bold">Total Spent</th>
                        <th class="px-5 py-4 font-bold">First Order</th>
                        <th class="px-5 py-4 font-bold">Last Order</th>
                        <th class="px-5 py-4 font-bold">Customer Type</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($customers as $customer)

                        <tr class="transition hover:bg-slate-50">

                            {{-- Customer Name --}}
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $customer->customer_name ?: 'Unknown Customer' }}
                                </p>
                            </td>

                            {{-- Mobile --}}
                            <td class="px-5 py-4 text-slate-600">
                                {{ $customer->mobile }}
                            </td>

                            {{-- Total Orders --}}
                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ number_format($customer->total_orders) }}
                            </td>

                            {{-- Completed Orders --}}
                            <td class="px-5 py-4 text-slate-600">
                                {{ number_format($customer->completed_orders) }}
                            </td>

                            {{-- Total Spent --}}
                            <td class="px-5 py-4 font-semibold text-emerald-600">
                                ৳{{ number_format((float) $customer->total_spent, 2) }}
                            </td>

                            {{-- First Order --}}
                            <td class="px-5 py-4 text-slate-600">
                                {{ $customer->first_order_at
                                    ? \Carbon\Carbon::parse($customer->first_order_at)->format('d M Y')
                                    : '—' }}
                            </td>

                            {{-- Last Order --}}
                            <td class="px-5 py-4 text-slate-600">
                                {{ $customer->last_order_at
                                    ? \Carbon\Carbon::parse($customer->last_order_at)->format('d M Y')
                                    : '—' }}
                            </td>

                            {{-- Customer Type --}}
                            <td class="px-5 py-4">
                                @if((int) $customer->total_orders > 1)
                                    <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-600">
                                        Repeat
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-600">
                                        One-time
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                <p class="font-semibold text-slate-700">
                                    No customers found
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Try another customer name or mobile number.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($customers->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $customers->links() }}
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
