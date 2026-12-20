@extends('layouts.app')

@section('content')

    <header class="sticky top-0 z-30 flex h-[72px] items-center justify-between border-b border-[#dde4dd] bg-[#fbfbf7]/95 px-4 shadow-[0_1px_18px_rgba(38,49,45,0.06)] backdrop-blur-md sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-3">
            <button type="button"
                class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-[#dde4dd] bg-white text-[#26312d] lg:hidden"
                aria-label="Open admin menu" aria-controls="admin-sidebar" aria-expanded="false" data-admin-menu-toggle>
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            <div class="min-w-0">
                {{-- <p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-[#a75d43]">{{ $siteSettings?->company_name ?? 'Company Name' }}</p> --}}
                <h1 class="truncate text-base font-extrabold text-[#26312d] sm:text-lg">Admin dashboard</h1>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" data-admin-view-store class="inline-flex h-9 items-center whitespace-nowrap rounded-full border border-[#dde4dd] bg-white px-2.5 text-xs font-bold text-[#26312d] transition hover:bg-[#eef2ed] sm:h-10 sm:px-4 sm:text-sm">
                View store
            </a>
            <form method="post" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="h-10 rounded-full bg-[#26312d] px-4 text-sm font-bold text-white">
                    Sign out
                </button>
            </form>
        </div>
    </header>

    <div class="grid min-h-0 flex-1 grid-rows-1 gap-6 px-2 pt-4 sm:px-6 lg:grid-cols-[260px_minmax(0,1fr)] lg:gap-8 lg:px-8 lg:py-6">

        {{-- ============================================================
         ADMIN SIDEBAR
    ============================================================ --}}
        @if (session('is_admin'))
            <button type="button" class="fixed inset-0 z-40 hidden bg-slate-950/50 lg:hidden" aria-label="Close admin menu"
                data-admin-menu-backdrop></button>

            <aside id="admin-sidebar"
                class="fixed inset-y-0 left-0 z-50 w-80 max-w-[85vw] -translate-x-full overflow-y-auto overscroll-contain rounded-r-2xl bg-slate-900 p-4 text-white shadow-2xl transition-transform duration-300 sm:p-5 lg:static lg:z-auto lg:h-full lg:min-h-0 lg:w-auto lg:max-w-none lg:translate-x-0 lg:rounded-2xl lg:shadow-none">
                <div class="mb-6 flex items-center justify-between lg:mb-8">
                    <p class="text-xs font-extrabold uppercase tracking-[.15em] text-rose-300">
                        Admin panel
                    </p>
                    <button type="button"
                        class="grid h-9 w-9 place-items-center rounded-lg text-slate-300 transition hover:bg-white/10 hover:text-white lg:hidden"
                        aria-label="Close admin menu" data-admin-menu-close>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
                        </svg>
                    </button>
                </div>

                <nav class="flex flex-col gap-2 text-sm">
                    <a class="rounded-lg px-4 py-3 transition hover:bg-white/10
                          {{ request()->routeIs('admin.dashboard') ? 'bg-white/10' : '' }}"
                        href="{{ route('admin.dashboard') }}">
                        Overview
                    </a>

                    <a class="rounded-lg px-4 py-3 transition hover:bg-white/10
                          {{ request()->routeIs('admin.orders.create') ? 'bg-white/10' : '' }}"
                        href="{{ route('admin.orders.create') }}">
                        Add outside order
                    </a>

                    <a class="rounded-lg px-4 py-3 transition hover:bg-white/10
                          {{ request()->routeIs('admin.products') ? 'bg-white/10' : '' }}"
                        href="{{ route('admin.products') }}">
                        Home page settings
                    </a>

                 

                    <a class="rounded-lg px-4 py-3 transition hover:bg-white/10
                          {{ request()->routeIs('admin.categories*') ? 'bg-white/10' : '' }}"
                        href="{{ route('admin.categories') }}">
                        Categories
                    </a>
                    <a class="rounded-lg px-4 py-3 transition hover:bg-white/10
    {{ request()->routeIs('admin.footer.policies') ? 'bg-white/10' : '' }}"
                        href="{{ route('admin.footer.policies') }}">
                        Policy Settings
                    </a>
                   <a class="flex items-center justify-between gap-2 rounded-lg px-4 py-3 transition hover:bg-white/10
    {{ request()->routeIs('admin.contact-messages.*') ? 'bg-white/10 text-white' : '' }}"
    href="{{ route('admin.contact-messages.index') }}">

    <span>Contact Messages</span>

    @if(isset($unreadContactMessages) && $unreadContactMessages > 0)
        <span class="shrink-0 rounded-full bg-rose-500 px-2 py-0.5 text-xs font-bold text-white">
            {{ $unreadContactMessages }}
        </span>
    @endif

</a>


                    <a class="flex items-center justify-between gap-2 rounded-lg px-4 py-3 transition hover:bg-white/10
    {{ request()->routeIs('admin.orders.new') ? 'bg-white/10' : '' }}"
    href="{{ route('admin.orders.new') }}">

    <span>New orders</span>

    @if(isset($pendingCount) && $pendingCount > 0)
        <span class="shrink-0 rounded-full bg-rose-400 px-2 py-0.5 text-xs font-bold text-white">
            {{ $pendingCount }}
        </span>
    @endif

</a>
                 <a class="flex items-center justify-between gap-2 rounded-lg px-4 py-3 transition hover:bg-white/10
    {{ request()->routeIs('admin.orders.confirmed') ? 'bg-white/10' : '' }}"
    href="{{ route('admin.orders.confirmed') }}">

    <span>Confirmed orders</span>

    @if(isset($confirmedCount) && $confirmedCount > 0)
        <span class="shrink-0 rounded-full bg-emerald-500 px-2 py-0.5 text-xs font-bold text-white">
            {{ $confirmedCount }}
        </span>
    @endif

</a>
               <a class="flex items-center justify-between gap-2 rounded-lg px-4 py-3 transition hover:bg-white/10
    {{ request()->routeIs('admin.orders.shipping') ? 'bg-white/10' : '' }}"
    href="{{ route('admin.orders.shipping') }}">

    <span>Shipping orders</span>

    @if(isset($shippingCount) && $shippingCount > 0)
        <span class="shrink-0 rounded-full bg-blue-500 px-2 py-0.5 text-xs font-bold text-white">
            {{ $shippingCount }}
        </span>
    @endif

</a>


              <a class="flex items-center justify-between gap-2 rounded-lg px-4 py-3 transition hover:bg-white/10
    {{ request()->routeIs('admin.orders.complete') ? 'bg-white/10' : '' }}"
    href="{{ route('admin.orders.complete') }}">

    <span>Completed orders</span>

    @if(isset($completeCount) && $completeCount > 0)
        <span class="shrink-0 rounded-full bg-slate-500 px-2 py-0.5 text-xs font-bold text-white">
            {{ $completeCount }}
        </span>
    @endif

</a>

                  <a class="flex items-center justify-between gap-2 rounded-lg px-4 py-3 transition hover:bg-white/10
    {{ request()->routeIs('admin.orders.cancelled') ? 'bg-white/10' : '' }}"
    href="{{ route('admin.orders.cancelled') }}">

    <span>Cancelled orders</span>

    @if(isset($cancelledCount) && $cancelledCount > 0)
        <span class="shrink-0 rounded-full bg-red-500 px-2 py-0.5 text-xs font-bold text-white">
            {{ $cancelledCount }}
        </span>
    @endif

</a>

                    <a class="rounded-lg px-4 py-3 transition hover:bg-white/10
    {{ request()->routeIs('admin.reports.*') ? 'bg-white/10 text-white' : '' }}"
    href="{{ route('admin.reports.index') }}">

    <span class="flex items-center gap-3">
        <i class="fa-solid fa-chart-pie"></i>
        Reports
    </span>

</a>
   <a class="rounded-lg px-4 py-3 transition hover:bg-white/10
                          {{ request()->routeIs('admin.password.*') ? 'bg-white/10' : '' }}"
                        href="{{ route('admin.password.edit') }}">
                        Change password
                    </a>
                </nav>

                <form class="mt-8 border-t border-white/10 pt-5" method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="text-sm text-slate-300 hover:text-white">Sign out</button>
                </form>
            </aside>
        @endif


        {{-- ============================================================
         MAIN CONTENT — each admin page provides this
    ============================================================ --}}
        {{-- <div class="min-h-0 min-w-0 overflow-y-auto overscroll-contain">
            @yield('admin-content')
        </div> --}}

        <div class="min-h-0 min-w-0 overflow-x-hidden overflow-y-auto overscroll-y-auto">
    @yield('admin-content')
</div>

    </div>

@endsection
