<!doctype html>
<html lang="en">

@php($isAdminPage = request()->routeIs('admin.*'))

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Little Nest Baby Shop' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="{{ $isAdminPage ? 'flex h-dvh flex-col overflow-hidden' : 'min-h-screen' }} bg-[#f8f7f2] text-[#26312d] antialiased">

    @unless($isAdminPage)
        @include('layouts.header')
    @endunless

    {{-- @unless($isAdminPage)
        @include('layouts.category-navigation')
    @endunless --}}

    {{-- =====================================================
         MAIN
    ===================================================== --}}
  
{{-- <main class="{{ $isAdminPage
    ? 'flex min-h-0 w-full max-w-none flex-1 flex-col overflow-hidden px-2 py-4 sm:px-6 lg:py-6'
    : 'w-full max-w-none pb-20' }}"> --}}

    <main class="{{ $isAdminPage
    ? 'flex min-h-0 w-full max-w-none flex-1 flex-col overflow-hidden px-2 py-4 sm:px-6 lg:py-6'
    : (request()->routeIs('categories.show')
        ? 'w-full max-w-none px-2 pb-0'
        : 'w-full max-w-none px-2 pb-20') }}">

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