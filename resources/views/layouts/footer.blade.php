


{{-- =====================================================
     FOOTER
====================================================== --}}

<footer class="{{ request()->routeIs('categories.show') ? 'mt-0' : 'mt-12' }} border-t border-[#dde4dd] bg-[#fbfbf7]">

    {{-- Main Footer --}}
    
{{-- ================= MAIN FOOTER ================= --}}
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8 lg:py-12">

    <div class="grid grid-cols-2 gap-6 sm:gap-10 lg:gap-20">

        {{-- ================= BRAND ================= --}}
      {{-- ================= BRAND ================= --}}
<div class="min-w-0">

    <a href="{{ route('home') }}"
        class="inline-block text-xl font-extrabold tracking-tight text-[#26312d] sm:text-2xl">
        {{ $siteSettings?->company_name ?? 'Little Nest' }}
    </a>

    <p class="mt-3 max-w-sm text-sm leading-6 text-slate-500 sm:mt-4 sm:text-base sm:leading-7">
        {{ $siteSettings?->footer_description ?? "Thoughtfully selected baby essentials for your little one's comfort, care and happiness." }}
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

    </div>

</div>



    {{-- ================= BOTTOM COPYRIGHT ================= --}}
    <div class="border-t border-[#dde4dd] bg-[#eef2ed]">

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
                {{-- Made with <span class="text-rose-400">♥</span> for little ones. --}}
                 Built with care. Driven by quality.
            </p>

        </div>

    </div>

</footer>
