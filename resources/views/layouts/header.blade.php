<header class="sticky top-0 z-30 border-b border-[#dde4dd] bg-[#fbfbf7]/95 shadow-[0_1px_18px_rgba(38,49,45,0.06)] backdrop-blur-md">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid h-[72px] grid-cols-[minmax(0,1fr)_auto] items-center gap-3 lg:h-[76px] lg:grid-cols-[240px_minmax(280px,1fr)_auto]">
            <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-3">
                @if ($siteSettings?->logo)
                    <img src="{{ asset('storage/'.$siteSettings->logo) }}" alt="{{ $siteSettings?->company_name ?? 'Company Name' }}"
                        class="h-11 w-auto max-w-[120px] shrink-0 object-contain">
                @else
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-[#d9a47f] text-sm font-extrabold text-white">LN</span>
                @endif
                <span class="min-w-0 leading-tight">
                    <span class="block truncate text-lg font-extrabold text-[#26312d] sm:text-xl">{{ $siteSettings?->company_name ?? 'Little Nest' }}</span>
                    <span class="block truncate text-[9px] font-bold uppercase tracking-[.16em] text-[#a75d43]">{{ $siteSettings?->header_description ?: 'Baby Shop' }}</span>
                </span>
            </a>

         

@if (request()->routeIs('home'))
    <form method="GET" action="{{ route('home') }}"
        class="hidden w-full max-w-xl lg:flex">

        <label for="desktop-product-search" class="sr-only">
            Search  products
        </label>

        <div class="flex w-full items-center overflow-hidden rounded-full border border-[#dde3dc] bg-white shadow-sm transition focus-within:border-[#b85c45] focus-within:ring-4 focus-within:ring-[#b85c45]/10">

            <div class="relative min-w-0 flex-1">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#87938d]"
                    fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>

                <input
                    type="search"
                    id="desktop-product-search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search  products..."
                    autocomplete="off"
                    maxlength="150"
                    class="h-12 w-full border-0 bg-transparent pl-12 pr-3 text-sm text-[#26312d] outline-none ring-0 placeholder:text-[#9aa49f] focus:border-0 focus:outline-none focus:ring-0"
                >
            </div>

            <button type="submit"
                class="m-1 shrink-0 rounded-full bg-[#b85c45] px-6 py-2.5 text-sm font-bold text-white transition hover:bg-[#9f4935] active:scale-[0.98]">
                Search
            </button>

        </div>
    </form>
@endif



            <div class="flex items-center justify-end gap-1 sm:gap-2">
                @if (request()->routeIs('home', 'categories.show'))
                    <button type="button" id="header-category-toggle"
                        class="grid h-10 w-10 place-items-center rounded-full border border-[#dde4dd] bg-white text-[#2f5d50] lg:hidden"
                        aria-controls="mobile-category-drawer" aria-expanded="false" aria-label="Open categories">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                @endif

                <button type="button" data-open-cart-drawer
                    class="relative grid h-10 w-10 place-items-center rounded-full border border-[#dde4dd] bg-white text-[#26312d] transition hover:border-[#b9c8bd] hover:bg-[#eef2ed]"
                    aria-controls="cart-drawer" aria-expanded="false" aria-label="Open cart">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.4 11.2a2 2 0 002 1.6h7.7a2 2 0 001.9-1.4L21 7H6"></path>
                        <circle cx="10" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle>
                    </svg>
                    @php($cartCount = array_sum(session('cart', [])))
                    <span id="cart-count" class="{{ $cartCount === 0 ? 'hidden' : '' }} absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-[#b85c45] px-1 text-[10px] font-extrabold text-white">{{ $cartCount }}</span>
                </button>

                @if (session('is_admin'))
                    <a href="{{ route('admin.dashboard') }}" class="hidden rounded-full bg-[#26312d] px-4 py-2.5 text-sm font-bold text-white sm:inline-flex">Dashboard</a>
                @elseif (auth()->check())
                    <span class="hidden h-10 items-center gap-2 rounded-full bg-[#eef2ed] px-3 text-sm font-bold text-[#2f5d50] sm:flex">{{ auth()->user()->name }}</span>
                @else
                    <a href="{{ route('login') }}" class="hidden h-10 items-center rounded-full bg-[#b85c45] px-5 text-sm font-bold text-white sm:flex">Login</a>
                @endif
            </div>
        </div>

      

@if (request()->routeIs('home'))
    <form method="GET" action="{{ route('home') }}" class="pb-3 lg:hidden">

        <label for="mobile-product-search" class="sr-only">
            Search products
        </label>

        <div class="flex w-full items-center overflow-hidden rounded-full border border-[#dde3dc] bg-white shadow-sm focus-within:border-[#b85c45] focus-within:ring-4 focus-within:ring-[#b85c45]/10">

            <div class="relative min-w-0 flex-1">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#87938d]"
                    fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>

                <input
                    type="search"
                    id="mobile-product-search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search products..."
                    autocomplete="off"
                    maxlength="150"
                    class="h-11 w-full border-0 bg-transparent pl-12 pr-2 text-sm text-[#26312d] outline-none ring-0 placeholder:text-[#9aa49f] focus:border-0 focus:outline-none focus:ring-0"
                >
            </div>

            <button type="submit"
                class="m-1 shrink-0 rounded-full bg-[#b85c45] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#9f4935] active:scale-[0.98]">
                Search
            </button>

        </div>
    </form>
@endif


    </div>
</header>

<div id="cart-drawer" class="fixed inset-0 z-[110] hidden" aria-hidden="true">
    <button type="button" data-close-cart-drawer class="absolute inset-0 bg-[#26312d]/45 backdrop-blur-sm" aria-label="Close cart"></button>
    <aside class="absolute right-0 top-0 flex h-full w-[min(92vw,420px)] translate-x-0 flex-col bg-[#fbfbf7] shadow-2xl" tabindex="-1">
        <div class="flex items-center justify-between border-b border-[#dde4dd] px-5 py-4">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-[#a75d43]">Your selection</p>
                <h2 class="mt-1 text-xl font-extrabold text-[#26312d]">Shopping cart</h2>
            </div>
            <button type="button" data-close-cart-drawer class="grid h-10 w-10 place-items-center rounded-full border border-[#dde4dd] bg-white text-[#69756f]" aria-label="Close cart">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"></path></svg>
            </button>
        </div>
        <div id="cart-drawer-items" class="min-h-0 flex-1 overflow-y-auto p-4"></div>
        <div class="border-t border-[#dde4dd] bg-white p-5">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-semibold text-[#69756f]">Subtotal</span>
                <strong id="cart-drawer-subtotal" class="text-xl font-extrabold text-[#26312d]">0.00৳</strong>
            </div>
            <a href="{{ route('checkout') }}" class="flex h-12 items-center justify-center rounded-full bg-[#b85c45] text-sm font-extrabold text-white shadow-lg shadow-[#b85c45]/20">Proceed to checkout</a>
        </div>
    </aside>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const drawer = document.getElementById('cart-drawer');
    const openButtons = document.querySelectorAll('[data-open-cart-drawer]');
    const closeButtons = document.querySelectorAll('[data-close-cart-drawer]');
    const items = document.getElementById('cart-drawer-items');
    const subtotal = document.getElementById('cart-drawer-subtotal');

    async function refreshCartDrawer() {
        if (!items) return;
        items.innerHTML = '<div class="grid h-64 place-items-center text-sm text-[#69756f]">Loading your cart...</div>';
        try {
            const response = await fetch('{{ route("cart") }}', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!response.ok) throw new Error();
            const data = await response.json();
            items.innerHTML = data.html;
            subtotal.textContent = Number(data.subtotal).toFixed(2) + '৳';
            document.querySelectorAll('#cart-count').forEach(element => {
                element.textContent = data.cartCount;
                element.classList.toggle('hidden', data.cartCount === 0);
            });
        } catch (_) {
            items.innerHTML = '<div class="grid h-64 place-items-center px-6 text-center text-sm text-[#69756f]">Could not load the cart.</div>';
        }
    }

    function openDrawer() {
        if (!drawer) return;
        drawer.classList.remove('hidden');
        drawer.setAttribute('aria-hidden', 'false');
        openButtons.forEach(button => button.setAttribute('aria-expanded', 'true'));
        document.body.classList.add('overflow-hidden');
        refreshCartDrawer();
        drawer.querySelector('aside')?.focus();
    }

    function closeDrawer() {
        if (!drawer) return;
        drawer.classList.add('hidden');
        drawer.setAttribute('aria-hidden', 'true');
        openButtons.forEach(button => button.setAttribute('aria-expanded', 'false'));
        document.body.classList.remove('overflow-hidden');
        openButtons[0]?.focus();
    }

    openButtons.forEach(button => button.addEventListener('click', openDrawer));
    closeButtons.forEach(button => button.addEventListener('click', closeDrawer));
    items?.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-quantity-decrease], [data-quantity-increase]');
        if (!button) return;

        const control = button.closest('[data-cart-quantity-control]');
        const input = control.querySelector('[data-cart-quantity]');
        const quantity = Number(input.value) + (button.hasAttribute('data-quantity-increase') ? 1 : -1);
        if (quantity < 1 || quantity > Number(input.max)) return;

        input.value = quantity;
        await updateCartQuantity(control, quantity);
    });
    items?.addEventListener('change', async (event) => {
        const input = event.target.closest('[data-cart-quantity]');
        if (!input) return;

        const control = input.closest('[data-cart-quantity-control]');
        const quantity = Math.min(Number(input.max), Math.max(1, Number(input.value) || 1));
        input.value = quantity;
        await updateCartQuantity(control, quantity);
    });

    async function updateCartQuantity(control, quantity) {
        const input = control.querySelector('[data-cart-quantity]');
        const buttons = control.querySelectorAll('button');
        const error = control.parentElement.querySelector('[data-quantity-error]');
        const originalQuantity = Number(control.dataset.originalQuantity);
        buttons.forEach(button => button.disabled = true);
        input.disabled = true;
        error.classList.add('hidden');

        try {
            const response = await fetch(control.dataset.updateUrl, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ quantity })
            });
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || data.errors?.quantity?.[0] || 'Unable to update quantity.');
            }

            items.innerHTML = data.html;
            subtotal.textContent = Number(data.subtotal).toFixed(2) + '৳';
            document.querySelectorAll('#cart-count').forEach(element => {
                element.textContent = data.cartCount;
                element.classList.toggle('hidden', data.cartCount === 0);
            });
        } catch (exception) {
            input.value = originalQuantity;
            error.textContent = exception.message;
            error.classList.remove('hidden');
            buttons.forEach(button => {
                button.disabled = button.hasAttribute('data-quantity-decrease')
                    ? originalQuantity <= 1
                    : originalQuantity >= Number(input.max);
            });
            input.disabled = false;
        }
    }

    items?.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-remove-cart-product]');
        if (!button) return;

        button.disabled = true;
        try {
            const response = await fetch(button.dataset.removeCartProduct, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!response.ok) throw new Error();
            const data = await response.json();
            items.innerHTML = data.html;
            subtotal.textContent = Number(data.subtotal).toFixed(2) + '৳';
            document.querySelectorAll('#cart-count').forEach(element => {
                element.textContent = data.cartCount;
                element.classList.toggle('hidden', data.cartCount === 0);
            });
        } catch (_) {
            button.disabled = false;
        }
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !drawer?.classList.contains('hidden')) closeDrawer();
    });
});
</script>
@endpush
