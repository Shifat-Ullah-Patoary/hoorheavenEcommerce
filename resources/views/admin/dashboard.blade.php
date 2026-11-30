@extends('layouts.admin')

@section('admin-content')

<div class="mb-6 flex flex-col gap-3 sm:mb-8 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-xs font-extrabold uppercase tracking-[.15em] text-rose-400">Store manager</p>
        <h1 class="mt-1 text-3xl font-extrabold tracking-tighter sm:text-4xl">Overview</h1>
    </div>
    <span class="text-sm text-slate-500 sm:text-right">{{ now()->format('d M Y') }}</span>
</div>

<div class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-7">
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-orange-100">
        <p class="text-sm text-slate-500">All orders</p>
        <strong class="text-3xl">{{ $orderCount }}</strong>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-orange-100">
        <p class="text-sm text-slate-500">New</p>
        <strong class="text-3xl text-rose-500">{{ $pendingCount }}</strong>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-orange-100">
        <p class="text-sm text-slate-500">Confirmed</p>
        <strong class="text-3xl text-emerald-600">{{ $confirmedCount }}</strong>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-orange-100">
        <p class="text-sm text-slate-500">Shipped</p>
        <strong class="text-3xl text-orange-600">{{ $shippingCount }}</strong>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-orange-100">
        <p class="text-sm text-slate-500">Completed</p>
        <strong class="text-3xl text-cyan-600">{{ $completeCount }}</strong>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-orange-100">
        <p class="text-sm text-slate-500">Cancelled</p>
        <strong class="text-3xl text-slate-500">{{ $cancelledCount }}</strong>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-orange-100">
        <p class="text-sm text-slate-500">Completed revenue</p>
        <strong class="text-2xl">{{ number_format($completedSales, 2) }}৳</strong>
    </div>
</div>

<section id="reports" class="mb-8 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-orange-100 sm:mb-10 sm:p-6">
    <div class="mb-5 flex flex-col gap-1 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-xl font-bold">Completed revenue</h2>
        <span class="text-sm text-slate-500">Completed orders · 6 months</span>
    </div>
    <div class="flex h-48 items-end gap-2 border-b border-orange-100 pb-2 sm:gap-3">
        @php($maxSales = max(1, $monthlySales->max('total')))
        @foreach($monthlySales as $month)
            <div class="flex flex-1 flex-col items-center gap-2">
                <div class="w-full rounded-t-lg bg-rose-300"
                     style="height: {{ max(8, ($month['total'] / $maxSales) * 150) }}px"
                     title="{{ number_format($month['total'], 2) }}৳"></div>
                <span class="text-[10px] text-slate-500 sm:text-xs">{{ $month['label'] }}</span>
            </div>
        @endforeach
    </div>
</section>

<section class="mb-8 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-orange-100 sm:p-6">
    <div class="mb-4">
        <h2 class="text-xl font-bold">Orders by source</h2>
        <p class="mt-1 text-sm text-slate-500">Website orders and orders entered by your team.</p>
    </div>
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach (['website' => 'Website', 'whatsapp' => 'WhatsApp', 'messenger' => 'Messenger', 'other' => 'Other'] as $source => $label)
            <div class="rounded-xl bg-orange-50 p-4">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <strong class="mt-1 block text-2xl text-slate-800">{{ $sourceCounts->get($source, 0) }}</strong>
            </div>
        @endforeach
    </div>
</section>

<section class="mb-8 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-orange-100 sm:p-6">
    <div class="mb-4">
        <h2 class="text-xl font-bold">Best-selling products</h2>
        <p class="mt-1 text-sm text-slate-500">Units from confirmed, shipped, and completed orders.</p>
    </div>
    @forelse ($bestSellingProducts as $product)
        <div class="flex flex-col gap-2 border-t border-orange-100 py-3 first:border-t-0 sm:flex-row sm:items-center sm:justify-between">
            <span class="font-semibold text-slate-800">{{ $product->product_name }}</span>
            <span class="text-sm text-slate-500">
                {{ $product->units_sold }} sold · {{ number_format($product->revenue, 2) }}৳
            </span>
        </div>
    @empty
        <p class="border-t border-orange-100 pt-4 text-sm text-slate-500">Products will appear after orders are confirmed.</p>
    @endforelse
</section>

<section class="my-8 rounded-2xl border border-orange-100 bg-white p-4 sm:p-6">
    <h2 class="text-xl font-bold">Manage orders</h2>
    <p class="mt-2 text-slate-500">Open a status page to review and update orders.</p>
    <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        <a class="rounded-xl bg-rose-50 p-4 font-bold text-rose-700 hover:bg-rose-100"
           href="{{ route('admin.orders.new') }}">
            New orders
            <span class="mt-1 block text-sm font-normal">{{ $pendingCount }} awaiting confirmation</span>
        </a>
          <a class="rounded-xl bg-emerald-50 p-4 font-bold text-emerald-700 hover:bg-emerald-100"
           href="{{ route('admin.orders.confirmed') }}">Confirmed orders
           <span class="mt-1 block text-sm font-normal">{{ $confirmedCount }} confirmed</span>
        </a>
        <a class="rounded-xl bg-orange-50 p-4 font-bold text-orange-700 hover:bg-orange-100"
           href="{{ route('admin.orders.shipping') }}">Shipping orders
           <span class="mt-1 block text-sm font-normal">{{ $shippingCount }} in progress</span>
        </a>
      
        <a class="rounded-xl bg-cyan-50 p-4 font-bold text-cyan-700 hover:bg-cyan-100"
           href="{{ route('admin.orders.complete') }}">Completed orders
           <span class="mt-1 block text-sm font-normal">{{ $completeCount }} completed</span>
        </a>
        <a class="rounded-xl bg-slate-100 p-4 font-bold text-slate-700 hover:bg-slate-200"
           href="{{ route('admin.orders.cancelled') }}">Cancelled orders
           <span class="mt-1 block text-sm font-normal">{{ $cancelledCount }} cancelled</span>
        </a>
    </div>
    <a class="mt-5 inline-flex items-center justify-center rounded-xl bg-rose-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-rose-600"
       href="{{ route('admin.orders.create') }}">Add an outside order</a>
</section>

@endsection