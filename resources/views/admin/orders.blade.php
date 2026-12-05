@extends('layouts.admin')

@section('admin-content')

@php($sourceLabels = ['website' => 'Website', 'whatsapp' => 'WhatsApp', 'messenger' => 'Messenger', 'other' => 'Other'])

{{-- PAGE HEADER + SEARCH FILTER --}}
<form method="GET" action="{{ request()->url() }}"
    class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-12 lg:items-end">

        {{-- Heading: 3 Columns --}}
        <div class="lg:col-span-3">
            <div class="mb-3 flex items-center gap-2.5">
                <span class="h-1 w-8 rounded-full bg-rose-400"></span>
                <p class="text-[11px] font-bold uppercase tracking-[.15em] text-rose-400">
                    Store manager
                </p>
            </div>

            <h1 class="text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">
                {{ $title }}
            </h1>

            <p class="mt-2 text-xs text-slate-500">
                Manage your customer orders.
            </p>
            <a href="{{ route('admin.orders.create') }}"
                class="mt-3 inline-flex rounded-lg bg-rose-500 px-3 py-2 text-xs font-bold text-white transition hover:bg-rose-600">
                Add outside order
            </a>
        </div>

        {{-- Date Filters: 4 Columns --}}
        <div class="grid grid-cols-2 gap-3 lg:col-span-3">

            <div>
                <label for="from_date"
                    class="mb-2 block text-xs font-bold text-slate-500">
                    From Date
                </label>

                <input type="date"
                    id="from_date"
                    name="from_date"
                    value="{{ request('from_date') }}"
                    class="w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm text-slate-700 outline-none transition focus:border-rose-300 focus:bg-white focus:ring-4 focus:ring-rose-50">
            </div>

            <div>
                <label for="to_date"
                    class="mb-2 block text-xs font-bold text-slate-500">
                    To Date
                </label>

                <input type="date"
                    id="to_date"
                    name="to_date"
                    value="{{ request('to_date') }}"
                    class="w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm text-slate-700 outline-none transition focus:border-rose-300 focus:bg-white focus:ring-4 focus:ring-rose-50">
            </div>
            

        </div>

        {{-- Search Field: 3 Columns --}}
        <div class="lg:col-span-3">
            <label for="search"
                class="mb-2 block text-xs font-bold text-slate-500">
                Search by Name or ID
            </label>

            <div class="flex">
                <input type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Customer name or order ID..."
                    class="min-w-0 flex-1 rounded-l-xl border border-r-0 border-slate-200 bg-slate-50 px-3 py-3 text-sm text-slate-700 outline-none transition focus:border-rose-300 focus:bg-white">

                <button type="submit"
                    class="inline-flex flex-shrink-0 items-center justify-center gap-2 rounded-r-xl bg-rose-500 px-4 text-sm font-bold text-white transition hover:bg-rose-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16 16 4 4" />
                    </svg>
                    Search
                </button>
            </div>
        </div>

        <div class="lg:col-span-2">
            <label for="source" class="mb-2 block text-xs font-bold text-slate-500">Order source</label>
            <select id="source" name="source"
                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm text-slate-700 outline-none transition focus:border-rose-300 focus:bg-white focus:ring-4 focus:ring-rose-50">
                <option value="">All sources</option>
                @foreach ($sourceLabels as $sourceValue => $sourceLabel)
                    <option value="{{ $sourceValue }}" @selected(request('source') === $sourceValue)>
                        {{ $sourceLabel }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Total Orders: 2 Columns --}}
        <div class="lg:col-span-1">
            <div class="flex h-[70px] items-center gap-3 rounded-xl bg-rose-50 px-4">
                <div class="grid h-10 w-10 flex-shrink-0 place-items-center rounded-xl bg-white text-rose-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                        stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 7h18M5 7l1 13h12l1-13M9 7V4h6v3" />
                    </svg>
                </div>

                <div class="min-w-0">
                    <p class="text-2xl font-extrabold leading-none text-slate-800">
                        {{ $orders->total() }}
                    </p>
                    <p class="mt-1 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                        Matching
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- Reset Filter --}}
    @if (request()->filled('search') || request()->filled('from_date') || request()->filled('to_date') || request()->filled('source'))
        <div class="mt-4 flex justify-end">
            <a href="{{ request()->url() }}"
                class="text-xs font-bold text-rose-500 transition hover:text-rose-700">
                Clear all filters
            </a>
        </div>
    @endif

</form>



    {{-- =====================================================
     ORDER CARDS
===================================================== --}}
    @forelse($orders as $order)
        <article
            class="mb-4 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm transition hover:shadow-md">

            {{-- Customer info + total --}}
            <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-start sm:justify-between sm:p-6">

                <div class="flex items-start gap-3 min-w-0">
                    <div
                        class="grid h-11 w-11 flex-shrink-0 place-items-center rounded-xl bg-gradient-to-br from-rose-100 to-rose-200 text-sm font-bold text-rose-600">
                        {{ strtoupper(substr($order->customer_name, 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <strong class="text-base font-bold text-slate-800">
                                #{{ $order->id }} · {{ $order->customer_name }}
                            </strong>
                            <span
                                class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide
                            @switch($order->status)
                                @case('new')        bg-rose-100 text-rose-700        @break
                                @case('confirmed')  bg-emerald-100 text-emerald-700  @break
                                @case('shipped')    bg-orange-100 text-orange-700    @break
                                @case('cancelled')  bg-slate-200 text-slate-600      @break
                                @case('complete')   bg-cyan-100 text-cyan-700        @break
                                @default            bg-slate-100 text-slate-600
                            @endswitch">
                                {{ $order->status }}
                            </span>
                            <span class="rounded-full bg-orange-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-orange-700">
                                {{ $sourceLabels[$order->source] ?? ucfirst($order->source) }}
                            </span>
                        </div>
                        @if ($order->source_details)
                            <p class="mt-1 text-xs text-slate-500">{{ $order->source_details }}</p>
                        @endif

                        <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-slate-500">
                            <span class="inline-flex items-center gap-1">
                                <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                {{ $order->mobile }}
                            </span>
                            <span class="inline-flex items-start gap-1">
                                <svg class="mt-0.5 h-3.5 w-3.5 flex-shrink-0 text-slate-400" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="line-clamp-2">{{ $order->address }}</span>
                            </span>
                        </p>

                           <p class="mt-2 text-sm font-medium text-slate-500">
  

                        <p class="mt-2 line-clamp-2 text-sm text-slate-500">
                            {{ $order->items->map(fn($item) => $item->product_name . ' × ' . $item->quantity)->join(', ') }}
                        </p>
                          Order Date:
    <span class="font-semibold text-slate-700">
        {{ $order->created_at->format('d M Y, h:i A') }}
    </span>
</p>
                    </div>
                </div>

                <div class="flex-shrink-0 text-left sm:text-right">
                    @php($orderSubtotal = $order->items->sum(fn ($item) => $item->price * $item->quantity))
                    @php($orderDeliveryCharge = $order->delivery_charge !== null
                        ? (float) $order->delivery_charge
                        : (float) $order->total - $orderSubtotal)
                    <p class="text-xs text-slate-500">
                        Subtotal {{ number_format($orderSubtotal, 2) }} ৳
                    </p>
                    @if ($order->delivery_option_name)
                        <p class="mt-1 text-xs font-semibold text-slate-600">
                            {{ $order->delivery_option_name }} · {{ number_format($orderDeliveryCharge, 2) }} ৳
                        </p>
                    @else
                        <p class="mt-1 text-xs text-slate-500">
                            Delivery {{ number_format($orderDeliveryCharge, 2) }} ৳
                        </p>
                    @endif
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total</p>
                    <strong class="block text-2xl font-extrabold text-slate-800">
                        {{ number_format($order->total, 2) }} ৳
                    </strong>
                </div>
            </div>

            {{-- Status update form --}}

            {{-- Status update form + Delete button --}}
            <div
                class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">

                {{-- Change order status --}}
                <form method="post" action="{{ route('admin.orders.status', $order) }}"
                    class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
                    @csrf
                    @method('PUT')

                    <div class="flex items-center gap-3">
                        <label for="status-{{ $order->id }}"
                            class="whitespace-nowrap text-sm font-semibold text-slate-600">
                            Change status
                        </label>

                        <select id="status-{{ $order->id }}" name="status"
                            class="flex-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-800 transition focus:border-rose-300 focus:outline-none focus:ring-2 focus:ring-rose-100 sm:flex-none">
                            @foreach (['new', 'confirmed', 'shipped', 'cancelled', 'complete'] as $orderStatus)
                                <option value="{{ $orderStatus }}" @selected($order->status === $orderStatus)>
                                    {{ ucfirst($orderStatus) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 rounded-full bg-slate-800 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Update order
                    </button>
                    <a href="{{ route('orders.pdf', ['order' => $order->id]) }}" download="order-{{ $order->id }}.pdf"
                        style="display:inline-flex; align-items:center; justify-content:center; border-radius:9999px; background-color:#16a34a; padding:0.625rem 1.25rem; color:#fff !important; font-size:14px; font-weight:700; line-height:20px; text-decoration:none;">
                        <span style="display:inline-block; color:#fff !important; visibility:visible; opacity:1;">Download
                            Order PDF</span>
                    </a>
                </form>

                {{-- Delete button: only confirmed and cancelled orders --}}
                @if (in_array($order->status, ['confirmed', 'cancelled','complete'], true))
                    <form method="POST" action="{{ route('admin.orders.delete', $order) }}"
                        onsubmit="return confirm('Are you sure you want to permanently delete order #{{ $order->id }}?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-1.5 rounded-full border border-rose-200 bg-white px-5 py-2.5 text-sm font-bold text-rose-600 transition hover:border-rose-300 hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-200 sm:w-auto">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 11v5m4-5v5" />
                            </svg>

                            Delete Order
                        </button>
                    </form>
                @endif

            </div>


        </article>
    @empty
        <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-12 text-center">
            <div class="mx-auto mb-4 grid h-16 w-16 place-items-center rounded-full bg-slate-100 text-slate-400">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <p class="text-lg font-bold text-slate-800">No {{ strtolower($title) }} found</p>
            <p class="mt-1 text-sm text-slate-500">Orders with this status will appear here.</p>
        </div>
    @endforelse
    {{-- =====================================================
     PAGINATION
===================================================== --}}
    @if ($orders->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $orders->withQueryString()->links() }}
            {{-- {{ $orders->links() }} --}}
        </div>
    @endif

@endsection
