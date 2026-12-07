@extends('layouts.app')
@section('content')
<div class="mx-auto grid min-h-[calc(100dvh-76px)] max-w-6xl items-center gap-8 px-4 py-10 sm:px-6 lg:grid-cols-2 lg:px-8">
    <section class="hidden min-h-[520px] overflow-hidden rounded-[2rem] bg-[#edf1e9] lg:block">
        <div class="flex h-full flex-col justify-between p-10">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[.18em] text-[#a75d43]">Join Little Nest</p>
                <h1 class="mt-4 max-w-md text-5xl font-extrabold leading-[1.08] text-[#26312d]">A simpler way to shop for every little need.</h1>
            </div>
        </div>
    </section>
    <section class="mx-auto w-full max-w-md">
        <p class="text-xs font-extrabold uppercase tracking-[.18em] text-[#a75d43]">Create account</p>
        <h1 class="mt-2 text-3xl font-extrabold text-[#26312d] sm:text-4xl">Join the nest</h1>
        <form class="mt-8 rounded-[1.75rem] border border-[#e1e5df] bg-[#fffefa] p-5 shadow-[0_18px_50px_rgba(38,49,45,0.08)] sm:p-7" method="post" action="{{ route('register.store') }}">
            @csrf
            @foreach (['name' => 'Name', 'email' => 'Email address', 'password' => 'Password', 'password_confirmation' => 'Confirm password'] as $field => $label)
                <label class="{{ $loop->first ? 'block' : 'mt-4 block' }}">
                    <span class="mb-2 block text-sm font-bold text-[#26312d]">{{ $label }}</span>
                    <input class="h-12 w-full rounded-xl border border-[#dde3dc] bg-[#f8f8f3] px-4 text-sm" type="{{ str_contains($field, 'password') ? 'password' : ($field === 'email' ? 'email' : 'text') }}"
                        name="{{ $field }}" value="{{ $field === 'name' ? old('name') : ($field === 'email' ? old('email') : '') }}" {{ $field === 'name' ? 'required autofocus' : 'required' }}>
                    @error($field)<span class="mt-1 block text-xs font-semibold text-rose-600">{{ $message }}</span>@enderror
                </label>
            @endforeach
            <button class="mt-6 flex h-12 w-full items-center justify-center rounded-full bg-[#b85c45] text-sm font-extrabold text-white" type="submit">Create account</button>
            <p class="mt-5 text-center text-sm text-[#69756f]">Already have an account? <a class="font-extrabold text-[#2f5d50]" href="{{ route('login') }}">Sign in</a></p>
        </form>
    </section>
</div>
@endsection
