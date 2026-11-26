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
                    Thoughtfully selected baby essentials for your little one's
                    comfort, care and happiness.
                </p>

                {{-- Social Media --}}
                <div class="mt-5 flex items-center gap-3">

                    {{-- Facebook --}}
                    <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                        class="flex h-10 w-10 items-center justify-center rounded-full
                               bg-rose-50 text-rose-500 transition
                               hover:bg-rose-500 hover:text-white">

                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.5-1.5h1.7V4c-.7-.1-1.5-.2-2.4-.2-2.5 0-4.1 1.5-4.1 4.3V10H7.5v3h2.6v8h3.4Z" />
                        </svg>

                    </a>

                    {{-- Instagram --}}
                    <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                        class="flex h-10 w-10 items-center justify-center rounded-full
                               bg-rose-50 text-rose-500 transition
                               hover:bg-rose-500 hover:text-white">

                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <rect x="3" y="3" width="18" height="18" rx="5" />

                            <circle cx="12" cy="12" r="4" />

                            <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" />

                        </svg>

                    </a>

                    {{-- WhatsApp --}}
                    <a href="#" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"
                        class="flex h-10 w-10 items-center justify-center rounded-full
                               bg-rose-50 text-rose-500 transition
                               hover:bg-rose-500 hover:text-white">

                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M20.5 3.5A11 11 0 0 0 3.1 17.2L2 22l4.9-1.3A11 11 0 0 0 20.5 3.5ZM12 20a8 8 0 0 1-4.1-1.1l-.3-.2-2.9.8.8-2.8-.2-.3A8 8 0 1 1 12 20Zm4.4-6.1c-.2-.1-1.3-.7-1.5-.8-.2-.1-.4-.1-.5.1-.4l-.6.8c-.2.2-.3.3-.5.1-.2-.1-.9-.3-1.6-1-1.3-.6-1-1.3-1.1-1.5-.1-.2 0-.4.1-.6.3-.2.2-.7.7-.7 1.6s.7 1.8.8 2c.1.1 1.4 2.2 3.5 3 .5.2 1 .4 1.3.4.5.1.9.1 1.3-.1.4-.2 1.1-.5 1.2-1 .1-.5.1-.9 0-1-.1-.1-.2-.2-.4-.3Z" />
                        </svg>

                    </a>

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
