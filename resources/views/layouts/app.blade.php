<!doctype html>
<html lang="en">

@php
    $isAdminPage = request()->routeIs('admin.*');
    $companyName = $siteSettings?->company_name ?: config('app.name', 'Online Store');
    $metaTitle = $metaTitle ?? $title ?? ($companyName.' | Online Store');
    $metaDescription = $metaDescription ?? \Illuminate\Support\Str::limit(
        $companyName.' - '.($siteSettings?->footer_description ?: 'Shop quality products online with convenient delivery.'),
        160
    );
    $metaKeywords = $metaKeywords ?? $companyName.', online shopping, baby products, baby essentials';
    $canonicalUrl = $canonicalUrl ?? request()->url();
@endphp

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="keywords" content="{{ $metaKeywords }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="{{ $metaType ?? 'website' }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta name="twitter:card" content="summary">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="{{ $isAdminPage ? 'flex h-dvh flex-col overflow-hidden' : 'min-h-screen' }} bg-[#f8f7f2] text-[#26312d] antialiased">

    @unless($isAdminPage)
        @include('layouts.header')
        @include('layouts.category-navigation')
    @endunless

    <main class="{{ $isAdminPage
    ? 'flex min-h-0 w-full max-w-none flex-1 flex-col overflow-hidden px-2 py-4 sm:px-6 lg:py-6'
    : 'w-full max-w-none px-2 pb-24 lg:pb-0' }}">

    {{-- Flash messages --}}
   @if (session('success'))
    <div id="success-message"
         class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-700 transition-opacity duration-500">

        {{ session('success') }}

    </div>

    <script>
        setTimeout(function () {
            const message = document.getElementById('success-message');

            if (message) {
                message.classList.add('opacity-0');

                setTimeout(function () {
                    message.remove();
                }, 200);
            }
        }, 2000);
    </script>
@endif

    @if(session('error'))
        <div class="mx-4 my-4 flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50/80 px-5 py-3 text-sm font-semibold text-rose-800 shadow-sm">
            <span class="grid h-6 w-6 place-items-center rounded-full bg-rose-200 text-rose-800">!</span>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mx-4 my-4 flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50/80 px-5 py-3 text-sm font-semibold text-rose-800 shadow-sm">
            <span class="grid h-6 w-6 place-items-center rounded-full bg-rose-200 text-rose-800">!</span>
            {{ $errors->first() }}
        </div>
    @endif

    @yield('content')
</main>

    @unless($isAdminPage)
        @include('layouts.footer')
    @endunless

    @stack('scripts')

</body>

</html>