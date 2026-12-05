  <header class="sticky top-0 z-30 border-b border-[#dfe5df] bg-[#fbfbf7]/95 shadow-[0_1px_18px_rgba(38,49,45,0.06)] backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-3 sm:px-6 lg:flex-row lg:items-center lg:justify-between">

            {{-- Brand --}}
            <div class="flex items-center justify-between lg:contents">
             {{-- Brand --}}
  <a href="{{ route('home') }}" class="group flex items-center gap-2.5">

        {{-- Logo or default icon --}}
        @if($siteSettings?->logo)

            <img
                src="{{ asset('storage/' . $siteSettings->logo) }}"
               alt="{{ ($siteSettings?->company_name ?? 'company Name') . ' Logo' }}"
                class="h-11 w-auto max-w-[120px] shrink-0 object-contain"
            >

        @else

            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-[#d9a47f] text-lg font-extrabold text-white shadow-sm transition group-hover:-rotate-3 group-hover:scale-105">
                LN
            </span>

        @endif

        {{-- Company name and description (always visible) --}}
        <span class="leading-tight">
            <span class="block text-xl font-extrabold tracking-tight text-[#26312d]">
                {{ $siteSettings?->company_name ?? 'Company Name' }}
            </span>

            <span class="block text-[10px] font-bold uppercase tracking-[.18em] text-[#a75d43]">
                {{ $siteSettings?->header_description }}
            </span>
        </span>

    </a>

                {{-- category menu button --}}
                @if (request()->routeIs('home', 'categories.show'))
    <button
        type="button"
        id="header-category-toggle"
        class="inline-flex items-center gap-2 rounded-full border border-rose-100
               bg-rose-50 px-3 py-2 text-xs font-bold text-rose-600
               transition hover:bg-rose-100 lg:hidden"
        aria-controls="mobile-category-drawer"
        aria-expanded="false">

        <svg class="h-4 w-4" fill="none" stroke="currentColor"
            stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>

        Categories
    </button>
@endif


              {{-- dashboard button --}}
                @if(session('is_admin') && request()->routeIs('admin.*'))
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-rose-100 text-slate-700 transition hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-300 lg:hidden"
                        aria-label="Open admin menu"
                        aria-controls="admin-sidebar"
                        aria-expanded="false"
                        data-admin-menu-toggle
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                @endif
            </div>

            {{-- Search (home page only) --}}
            @if(request()->routeIs('home'))
                <form method="get" action="{{ route('home') }}"
                      class="order-3 flex w-full max-w-xl gap-2 lg:order-2">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        <input
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search baby products..."
                            class="w-full rounded-full border border-[#dde3dc] bg-white py-2.5 pl-11 pr-5 text-sm shadow-sm transition placeholder:text-[#8a948f] focus:border-[#2f5d50] focus:outline-none focus:ring-2 focus:ring-[#2f5d50]/10"
                        >
                    </div>
                    <button type="submit"
                            class="rounded-full bg-[#2f5d50] px-6 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#24483e]">
                        Search
                    </button>
                </form>
            @endif

            {{-- Nav --}}
            <nav class="order-2 flex flex-wrap items-center gap-1 text-sm font-semibold text-[#5c6863] lg:order-3">

                <a href="{{ route('home') }}"
                   class="rounded-full px-3 py-2 transition hover:bg-[#eef2ed] hover:text-[#2f5d50] {{ request()->routeIs('home') ? 'bg-[#eef2ed] text-[#2f5d50]' : '' }}">
                    Shop
                </a>

                <a href="{{ route('cart') }}"
                   class="relative rounded-full px-3 py-2 transition hover:bg-[#eef2ed] hover:text-[#2f5d50] {{ request()->routeIs('cart') ? 'bg-[#eef2ed] text-[#2f5d50]' : '' }}">
                    Cart
                    @php $cartCount = array_sum(session('cart', [])); @endphp
                    {{-- @if($cartCount > 0) --}}
                        <span 
                        id="cart-count"
                        class="ml-1 inline-grid h-5 min-w-5 place-items-center rounded-full bg-[#b85c45] px-1.5 text-[10px] font-extrabold text-white"
                          
                        >
                            {{ $cartCount }}
                        </span>
                    {{-- @endif --}}
                </a>

                @if(session('is_admin'))
                    <a href="{{ route('admin.dashboard') }}"
                       class="rounded-full px-3 py-2 transition hover:bg-rose-50 hover:text-rose-500">
                        Dashboard
                    </a>
                @endif

                @auth
                    <span class="hidden items-center gap-2 rounded-full bg-emerald-50 px-3 py-2 text-emerald-700 sm:flex">
                        <span class="grid h-6 w-6 place-items-center rounded-full bg-emerald-200 text-xs font-extrabold text-emerald-700">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        {{ auth()->user()->name }}
                    </span>
                @endauth

                @if(auth()->check() || session('is_admin'))
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-full px-3 py-2 transition hover:bg-rose-50 hover:text-rose-500">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-full bg-[#b85c45] px-5 py-2 text-white shadow-sm transition hover:bg-[#9c4a37]">
                        Login
                    </a>
                @endif
            </nav>
        </div>
    </header>