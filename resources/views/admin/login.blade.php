@extends('layouts.app')
@section('content')
<div class="grid min-h-dvh place-items-center bg-[#26312d] px-4 py-10">
    <section class="grid w-full max-w-4xl overflow-hidden rounded-[2rem] bg-[#fffefa] shadow-2xl lg:grid-cols-[.9fr_1.1fr]">
        <div class="hidden flex-col justify-between bg-[#edf1e9] p-8 lg:flex">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                {{-- <span class="grid h-11 w-11 place-items-center rounded-2xl bg-[#d9a47f] text-sm font-extrabold text-white">LN</span> --}}
                {{-- <span class="text-lg font-extrabold text-[#26312d]">Little Nest</span> --}}
            </a>
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[.16em] text-[#a75d43]">Store manager</p>
                <h1 class="mt-3 text-4xl font-extrabold leading-tight text-[#26312d]">Everything your shop needs, in one place.</h1>
            </div>
        </div>
        <div class="p-6 sm:p-10">
            <div class="mb-8 lg:hidden">
                {{-- <span class="grid h-11 w-11 place-items-center rounded-2xl bg-[#d9a47f] text-sm font-extrabold text-white">LN</span> --}}
                <p class="mt-4 text-xs font-extrabold uppercase tracking-[.16em] text-[#a75d43]">Store manager</p>
            </div>
            <h2 class="text-3xl font-extrabold text-[#26312d]">Admin sign in</h2>
            <p class="mt-2 text-sm text-[#69756f]">Sign in with the admin account created for your store.</p>
            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">{{ $errors->first() }}</div>
            @endif
            <form class="mt-7 space-y-5" method="post" action="{{ route('admin.authenticate') }}">
                @csrf
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-[#26312d]">Email</span>
                    <input class="h-12 w-full rounded-xl border border-[#dde3dc] bg-[#f8f8f3] px-4 text-sm" type="email" name="email" value="{{ old('email') }}" required autofocus>
                </label>
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-[#26312d]">Password</span>
                    <div class="relative">
                        <input id="admin-login-password" class="h-12 w-full rounded-xl border border-[#dde3dc] bg-[#f8f8f3] px-4 pr-16 text-sm" type="password" name="password" required>
                        <button class="absolute inset-y-0 right-0 px-4 text-sm font-bold text-[#2f5d50]" type="button" data-password-toggle aria-controls="admin-login-password" aria-label="Show password" aria-pressed="false">Show</button>
                    </div>
                </label>
                <button class="flex h-12 w-full items-center justify-center rounded-full bg-[#26312d] text-sm font-extrabold text-white" type="submit">Enter dashboard</button>
            </form>
            <a href="{{ route('home') }}" class="mt-5 flex h-11 items-center justify-center rounded-full border border-[#dde4dd] text-sm font-bold text-[#26312d]">Back to store</a>
        </div>
    </section>
</div>
@endsection
