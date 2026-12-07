


{{-- =====================================================
     FOOTER
====================================================== --}}

<footer class="mt-12 border-t border-[#dde4dd] bg-[#fbfbf7]">

    <div class="border-b border-[#dde4dd] bg-[#eef2ed]">
        <div class="mx-auto grid max-w-7xl gap-3 px-4 py-5 sm:grid-cols-3 sm:px-6 sm:py-6 lg:px-8">
            <div class="flex items-center gap-3 rounded-2xl bg-white/70 p-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#dfece2] text-[#2f5d50]" aria-hidden="true">✓</span>
                <div>
                    <p class="text-sm font-extrabold text-[#26312d]">Carefully selected</p>
                    <p class="mt-0.5 text-xs leading-5 text-[#69756f]">Thoughtful essentials for all.</p>
                </div>
            </div>
            <div class="flex items-center gap-3 rounded-2xl bg-white/70 p-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#f7e8df] text-[#a75d43]" aria-hidden="true">↗</span>
                <div>
                    <p class="text-sm font-extrabold text-[#26312d]">Delivery made clear</p>
                    <p class="mt-0.5 text-xs leading-5 text-[#69756f]">Choose an available delivery option at checkout.</p>
                </div>
            </div>
            <div class="flex items-center gap-3 rounded-2xl bg-white/70 p-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#e8e8f4] text-[#55558b]" aria-hidden="true">?</span>
                <div>
                    <p class="text-sm font-extrabold text-[#26312d]">Here to help</p>
                    <p class="mt-0.5 text-xs leading-5 text-[#69756f]">Reach out to us through our contact page.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Footer --}}
    
{{-- ================= MAIN FOOTER ================= --}}
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8 lg:py-12">

    <div class="grid grid-cols-2 gap-6 sm:gap-10 lg:grid-cols-4 lg:gap-12">

        {{-- ================= BRAND ================= --}}
      {{-- ================= BRAND ================= --}}
<div class="min-w-0">

    <a href="{{ route('home') }}"
        class="inline-block text-xl font-extrabold tracking-tight text-[#26312d] sm:text-2xl">
        {{ $siteSettings?->company_name ?? 'Little Nest' }}
    </a>

    <p class="mt-3 max-w-sm text-sm leading-6 text-slate-500 sm:mt-4 sm:text-base sm:leading-7">
        {{ $siteSettings?->footer_description ?? "Thoughtfully selected  essentials for your  comfort, care and happiness." }}
    </p>

    {{-- Social Media --}}
    {{-- SOCIAL MEDIA --}}
@if (!empty($siteSettings?->social_links))
    <div class="mt-4 flex flex-wrap items-center gap-2 sm:mt-5 sm:gap-3">

        @foreach ($siteSettings->social_links as $socialLink)

            @php
                $platform = strtolower($socialLink['name']);
            @endphp

            <a href="{{ $socialLink['url'] }}"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="{{ $socialLink['name'] }}"
                title="{{ $socialLink['name'] }}"
                class="flex h-9 w-9 items-center justify-center rounded-full
                       bg-rose-50 text-slate-600 transition duration-300
                       hover:-translate-y-0.5 hover:bg-rose-500 hover:text-white
                       sm:h-10 sm:w-10">

                {{-- FACEBOOK --}}
                @if (str_contains($platform, 'facebook'))
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.4-.1-2.6-.1-2.6 0-4.3 1.6-4.3 4.5V10H7.2v3h2.7v8h3.6Z"/>
                    </svg>

                {{-- INSTAGRAM --}}
                @elseif (str_contains($platform, 'instagram'))
                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                        stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                    </svg>

                {{-- WHATSAPP --}}
                @elseif (str_contains($platform, 'whatsapp'))
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.5 3.5A11.8 11.8 0 0 0 2.2 18.2L.7 23.3l5.3-1.4A11.8 11.8 0 0 0 20.5 3.5ZM12 21a9 9 0 0 1-4.6-1.3l-.3-.2-3.1.8.8-3-.2-.4A9.2 9.2 0 1 1 12 21Zm5-6.8c-.3-.2-1.7-.8-2-.9-.3-.1-.5-.2-.7.1-.5l-.6.7c-.2.2-.4.2-.7.1a7.6 7.6 0 0 1-2.2-1.4 8 8 0 0 1-1.5-1.9c-.2-.3 0-.5.1-.7l.5-.6c.1-.2.1-.4 0-.6l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.3s1 2.6 1.1 2.8c.2.2 1.9 2.9 4.6 4.1.6.3 1.1.5 1.5.6.6.2 1.2.2 1.7.1.5-.1 1.7-.7 1.9-1.4.2-.7.2-1.2.1-1.4-.1-.2-.3-.3-.6-.4Z"/>
                    </svg>

                {{-- YOUTUBE --}}
                @elseif (str_contains($platform, 'youtube'))
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1C24 15.9 24 12 24 12s0-3.9-.5-5.8ZM9.6 15.1V8.9l5.8 3.1-5.8 3.1Z"/>
                    </svg>

                {{-- TIKTOK --}}
                @elseif (str_contains($platform, 'tiktok'))
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19.6 7.1a6.4 6.4 0 0 1-4.1-3.8V3h-3.4v12.3a2.8 2.8 0 1 1-2.8-2.8c.3 0 .6 0 .9.1V9.2a6.3 6.3 0 1 0 5.3 6.2V9.2a9.8 9.8 0 0 0 4.1 1V7.1Z"/>
                    </svg>

                {{-- LINKEDIN --}}
                @elseif (str_contains($platform, 'linkedin'))
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M5.2 3.5a2.2 2.2 0 1 0 0 4.4 2.2 2.2 0 0 0 0-4.4ZM3.3 9h3.8v12H3.3V9Zm6.1 0h3.6v1.6h.1a4 4 0 0 1 3.6-2c3.8 0 4.5 2.5 4.5 5.7V21h-3.8v-6c0-1.4 0-3.2-2-3.2s-2.3 1.5-2.3 3.1V21H9.4V9Z"/>
                    </svg>

                {{-- X / TWITTER --}}
                @elseif (str_contains($platform, 'twitter') || $platform === 'x')
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-5-7.1L5.7 22H2.5l7.3-8.4L1.8 2h6.5l4.5 6.5L18.9 2Zm-1.1 18h1.7L7.2 3.9H5.4L17.8 20Z"/>
                    </svg>

                {{-- GENERIC SOCIAL LINK --}}
                @else
                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                        stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10 13a5 5 0 0 0 7.1 0l3-3a5 5 0 0 0-7.1-7.1l-1.7 1.7"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14 11a5 5 0 0 0-7.1 0l-3 3A5 5 0 0 0 11 21.1l1.7-1.7"/>
                    </svg>
                @endif

            </a>

        @endforeach

    </div>
@endif
</div>


        {{-- ================= POLICIES ================= --}}
       {{-- ================= POLICIES ================= --}}
<div class="min-w-0">

    <h3 class="text-base font-bold text-[#26312d] sm:text-lg">
        Policies
    </h3>

    <ul class="mt-4 space-y-3 sm:mt-5 sm:space-y-4">

        <li>
            <a href="{{ route('policy.privacy') }}"
                class="text-sm font-medium text-slate-500 transition hover:text-rose-500 sm:text-base">
                Privacy Policy
            </a>
        </li>

        <li>
            <a href="{{ route('policy.terms') }}"
                class="text-sm font-medium text-slate-500 transition hover:text-rose-500 sm:text-base">
                Terms & Conditions
            </a>
        </li>

        <li>
            <a href="{{ route('policy.refund') }}"
                class="text-sm font-medium text-slate-500 transition hover:text-rose-500 sm:text-base">
                Refund Policy
            </a>
        </li>

        <li>
            <a href="{{ route('contact') }}"
                class="text-sm font-medium text-slate-500 transition hover:text-rose-500 sm:text-base">
                Contact Us
            </a>
        </li>

    </ul>

</div>

        <div class="min-w-0">
            <h3 class="text-base font-bold text-[#26312d] sm:text-lg">Shop</h3>
            <ul class="mt-4 space-y-3 sm:mt-5 sm:space-y-4">
                <li><a href="{{ route('home') }}" class="text-sm font-medium text-slate-500 transition hover:text-rose-500 sm:text-base">All products</a></li>
                <li><a href="{{ route('home') }}#products" class="text-sm font-medium text-slate-500 transition hover:text-rose-500 sm:text-base">Explore collection</a></li>
                <li><a href="{{ route('cart') }}" class="text-sm font-medium text-slate-500 transition hover:text-rose-500 sm:text-base">Shopping cart</a></li>
                <li><a href="{{ route('checkout') }}" class="text-sm font-medium text-slate-500 transition hover:text-rose-500 sm:text-base">Checkout</a></li>
            </ul>
        </div>

        <div class="min-w-0">
            <h3 class="text-base font-bold text-[#26312d] sm:text-lg">Need a hand?</h3>
            <p class="mt-4 max-w-xs text-sm leading-6 text-slate-500">
                Questions about a product or delivery? Send us a message and our team will be happy to help.
            </p>
            <a href="{{ route('contact') }}"
                class="mt-4 inline-flex items-center gap-2 rounded-full border border-[#ccd8ce] bg-white px-4 py-2.5 text-sm font-bold text-[#2f5d50] transition hover:border-[#2f5d50] hover:bg-[#eef2ed]">
                Contact our team <span aria-hidden="true">→</span>
            </a>
        </div>

    </div>

</div>



    {{-- ================= BOTTOM COPYRIGHT ================= --}}
    <div class="border-t border-[#dde4dd] bg-[#eef2ed]">

        <div
            class="mx-auto flex max-w-7xl flex-col items-center justify-between
                    gap-2 px-4 pb-24 pt-4 text-center sm:flex-row sm:px-6 sm:pb-4 lg:px-8 lg:py-4">

            <p class="text-xs text-slate-500">

                &copy; {{ date('Y') }}

                <span class="font-semibold text-slate-700">
                    {{ $siteSettings?->company_name ?? 'Little Nest' }}
                </span>

                . All rights reserved.

            </p>

            <p class="text-xs text-slate-500">
                {{-- Made with <span class="text-rose-400">♥</span> for little ones. --}}
                 Develop by Zentrix Texnology
            </p>

        </div>

    </div>

</footer>

<nav class="fixed inset-x-0 bottom-0 z-[70] border-t border-[#dde4dd] bg-[#fbfbf7]/95 px-2 pt-2 pb-[env(safe-area-inset-bottom)] shadow-[0_-8px_24px_rgba(38,49,45,0.08)] backdrop-blur-md sm:hidden"
    aria-label="Mobile navigation">
    <div class="mx-auto grid max-w-md grid-cols-4">
        <a href="{{ route('home') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-bold text-[#53615a] hover:bg-[#eef2ed] hover:text-[#2f5d50]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
            Home
        </a>
        <a href="{{ route('home') }}#products" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-bold text-[#53615a] hover:bg-[#eef2ed] hover:text-[#2f5d50]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h7v7H4zM15 5h5v7h-5zM4 16h7v4H4zM15 16h5v4h-5z"/></svg>
            Shop
        </a>
        <a href="{{ route('cart') }}" class="relative flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-bold text-[#53615a] hover:bg-[#eef2ed] hover:text-[#2f5d50]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 1.9-1.4L21 7H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
            Cart
            @php($cartCount = array_sum(session('cart', [])))
            <span data-cart-count class="{{ $cartCount === 0 ? 'hidden' : '' }} absolute left-1/2 top-1 ml-2 grid h-4 min-w-4 place-items-center rounded-full bg-[#b85c45] px-1 text-[9px] font-extrabold text-white">{{ $cartCount }}</span>
        </a>
        <a href="{{ route('contact') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-bold text-[#53615a] hover:bg-[#eef2ed] hover:text-[#2f5d50]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/></svg>
            Contact
        </a>
    </div>
</nav>
