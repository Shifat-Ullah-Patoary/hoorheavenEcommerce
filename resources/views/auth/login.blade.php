@extends('layouts.app')
@section('content')
<div class="mx-auto grid min-h-[calc(100dvh-76px)] max-w-6xl items-center gap-8 px-4 py-10 sm:px-6 lg:grid-cols-2 lg:px-8">
   
<section class="relative hidden min-h-[520px] overflow-hidden rounded-[2rem] bg-[#edf1e9] lg:block">

    <img
        src="{{ asset('storage/login/login-banner.png') }}"
        alt="Little Nest baby essentials"
        class="absolute inset-0 h-full w-full object-cover"
    >

    <div class="absolute inset-0 bg-gradient-to-b from-white/90 via-white/25 to-[#26312d]/50"></div>

    <div class="relative z-10 flex min-h-[520px] flex-col justify-between p-10">

        {{-- <div>
            <p class="text-xs font-extrabold uppercase tracking-[.18em] text-[#a75d43]">
                Little Nest
            </p>

            <h1 class="mt-4 max-w-md text-5xl font-extrabold leading-[1.08] text-[#26312d]">
                Carefully chosen essentials for little moments.
            </h1>
        </div> --}}

        <div class="grid grid-cols-3 gap-3">
            <div class="rounded-2xl bg-white/85 p-4 text-sm font-bold text-[#26312d] backdrop-blur-sm">
                Quality picks
            </div>

            <div class="rounded-2xl bg-white/85 p-4 text-sm font-bold text-[#26312d] backdrop-blur-sm">
                Easy ordering
            </div>

            <div class="rounded-2xl bg-white/85 p-4 text-sm font-bold text-[#26312d] backdrop-blur-sm">
                Fast support
            </div>
        </div>

    </div>
</section>


    <section class="mx-auto w-full max-w-md">
        <p class="text-xs font-extrabold uppercase tracking-[.18em] text-[#a75d43]">Welcome back</p>
        <h1 class="mt-2 text-3xl font-extrabold text-[#26312d] sm:text-4xl">Sign in to your account</h1>
        <p class="mt-3 text-sm leading-6 text-[#69756f]">Track orders, save time at checkout, and keep shopping for your little nest.</p>

        <form class="mt-8 rounded-[1.75rem] border border-[#e1e5df] bg-[#fffefa] p-5 shadow-[0_18px_50px_rgba(38,49,45,0.08)] sm:p-7" method="post" action="{{ route('login.store') }}">
            @csrf
            @if ($errors->has('email'))
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">{{ $errors->first('email') }}</div>
            @endif
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-[#26312d]">Email address</span>
                <input class="h-12 w-full rounded-xl border border-[#dde3dc] bg-[#f8f8f3] px-4 text-sm text-[#26312d] placeholder:text-[#98a29d]" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
            </label>
            <label class="mt-5 block">
                <span class="mb-2 block text-sm font-bold text-[#26312d]">Password</span>
                <div class="relative">
                    <input id="login-password" class="h-12 w-full rounded-xl border border-[#dde3dc] bg-[#f8f8f3] px-4 pr-16 text-sm text-[#26312d]" type="password" name="password" required>
                    <button class="absolute inset-y-0 right-0 px-4 text-sm font-bold text-[#2f5d50]" type="button" data-password-toggle aria-controls="login-password" aria-label="Show password" aria-pressed="false">Show</button>
                </div>
            </label>
            <label class="mt-5 flex items-center gap-2 text-sm font-semibold text-[#69756f]">
                <input class="h-4 w-4 rounded border-[#ccd4ce] text-[#2f5d50]" type="checkbox" name="remember">
                Remember me
            </label>
            <button class="mt-6 flex h-12 w-full items-center justify-center rounded-full bg-[#b85c45] text-sm font-extrabold text-white shadow-lg shadow-[#b85c45]/20 transition hover:bg-[#9c4a37]" type="submit">Sign in</button>
            <p class="mt-6 text-center text-sm text-[#69756f]">New here? <a class="font-extrabold text-[#2f5d50] hover:text-[#b85c45]" href="{{ route('register') }}">Create an account</a></p>
        </form>
    </section>
</div>
@endsection
