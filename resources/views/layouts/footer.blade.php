{{-- =====================================================
         FOOTER
    ===================================================== --}}
{{-- <footer class="mt-12 border-t border-rose-100/70 bg-white/60 px-6 py-10 backdrop-blur"> --}}

{{-- <footer class="{{ request()->routeIs('categories.show') ? 'mt-0' : 'mt-12' }} border-t border-rose-100/70 bg-white/60 px-6 py-10 backdrop-blur">
        <div class="mx-auto max-w-7xl text-center">
            <p class="text-lg font-extrabold tracking-tight text-slate-800">
                {{ $siteSettings?->company_name ?? 'Little Nest' }}
            </p>
            <p class="mt-1 text-sm text-slate-500">
                Made with <span class="text-rose-400">♥</span> for little ones.
            </p>
            <p class="mt-4 text-xs text-slate-400">
                &copy; {{ date('Y') }} All rights reserved.
            </p>
        </div>
    </footer> --}}


{{-- =====================================================
     FOOTER
====================================================== --}}

<footer class="{{ request()->routeIs('categories.show') ? 'mt-0' : 'mt-12' }} border-t border-rose-100 bg-white">

    {{-- Main Footer --}}
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">

        <div class="grid grid-cols-2 gap-8 md:grid-cols-4 lg:gap-12">

            {{-- ================= BRAND ================= --}}
            <div class="col-span-2 md:col-span-1">

                <a href="{{ route('home') }}" class="inline-block text-2xl font-extrabold tracking-tight text-slate-800">
                    {{ $siteSettings?->company_name ?? 'Little Nest' }}
                </a>

                <p class="mt-3 max-w-xs text-sm leading-6 text-slate-500">
                    {{ $siteSettings?->footer_description ?? "Thoughtfully selected baby essentials for your little one's comfort, care and happiness." }}
                </p>

                {{-- Social Media --}}
                <div class="mt-5 flex items-center gap-3">
                    @foreach ($siteSettings?->social_links ?? [] as $socialLink)
                    <a href="{{ $socialLink['url'] }}" target="_blank" rel="noopener noreferrer"
                        aria-label="{{ $socialLink['name'] }}" title="{{ $socialLink['name'] }}"
                        class="flex h-10 w-10 items-center justify-center rounded-full
                               bg-rose-50 text-rose-500 transition
                               hover:bg-rose-500 hover:text-white">
                        <span class="text-sm font-bold">{{ strtoupper(substr($socialLink['name'], 0, 1)) }}</span>
                    </a>
                    @endforeach
                </div>

            </div>


            {{-- ================= CUSTOMER CARE ================= --}}

            {{-- <ul class="mt-4 space-y-3 text-sm text-slate-500">

    <li>
        <a href="{{ route('login') }}"
            class="transition hover:text-rose-500">
            My Account
        </a>
    </li>

    <li>
        <a href="{{ route('cart') }}"
            class="transition hover:text-rose-500">
            Shopping Cart
        </a>
    </li>

    <li>
        <a href="{{ route('checkout') }}"
            class="transition hover:text-rose-500">
            Checkout
        </a>
    </li>

</ul> --}}


            {{-- Shopping --}}
            {{-- <ul class="mt-4 space-y-3 text-sm text-slate-500">

    <li>
        <a href="{{ route('home') }}"
            class="transition hover:text-rose-500">
            Shop All Products
        </a>
    </li>

    <li>
        <a href="{{ route('home') }}"
            class="transition hover:text-rose-500">
            Browse Products
        </a>
    </li>

    <li>
        <a href="{{ route('cart') }}"
            class="transition hover:text-rose-500">
            View Cart
        </a>
    </li>

</ul> --}}

            {{-- ================= POLICIES ================= --}}
            <div>

                <h3 class="text-sm font-bold text-slate-800">
                    Policies
                </h3>

                <ul class="mt-4 space-y-3 text-sm text-slate-500">

                    <li>
                        <a href="{{ route('policy.privacy') }}" class="transition hover:text-rose-500">
                            Privacy Policy
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('policy.terms') }}" class="transition hover:text-rose-500">
                            Terms & Conditions
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('policy.refund') }}" class="transition hover:text-rose-500">
                            Refund Policy
                        </a>
                    </li>
                    <a href="{{ route('contact') }}" class="transition hover:text-rose-500">
                        Contact Us
                    </a>

                </ul>

            </div>

        </div>


        {{-- ================= PAYMENT INFORMATION ================= --}}
        {{-- <div class="mt-10 border-t border-rose-100 pt-6">

            <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">

              
                <div class="text-center sm:text-left">

                    <p class="text-xs font-semibold text-slate-600">
                        Payment Methods
                    </p>

                    <div class="mt-2 flex flex-wrap items-center justify-center gap-2 sm:justify-start">

                        <span class="rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600">
                            Cash on Delivery
                        </span>

                        <span class="rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600">
                            bKash
                        </span>

                        <span class="rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600">
                            Nagad
                        </span>

                    </div>

                </div>


         
                <p class="text-center text-xs text-slate-400 sm:text-right">
                    Shopping made easy for your little ones.
                </p>

            </div>

        </div> --}}

    </div>


    {{-- ================= BOTTOM COPYRIGHT ================= --}}
    <div class="border-t border-rose-100 bg-rose-50/50">

        <div
            class="mx-auto flex max-w-7xl flex-col items-center justify-between
                    gap-2 px-4 py-4 text-center sm:flex-row sm:px-6 lg:px-8">

            <p class="text-xs text-slate-500">

                &copy; {{ date('Y') }}

                <span class="font-semibold text-slate-700">
                    {{ $siteSettings?->company_name ?? 'Little Nest' }}
                </span>

                . All rights reserved.

            </p>

            <p class="text-xs text-slate-500">
                Made with <span class="text-rose-400">♥</span> for little ones.
            </p>

        </div>

    </div>

</footer>
