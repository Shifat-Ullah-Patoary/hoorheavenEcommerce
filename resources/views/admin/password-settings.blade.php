
@extends('layouts.admin')

@section('admin-content')
    <div class="mx-auto w-full max-w-3xl space-y-6">
        <header>
            <p class="text-xs font-bold uppercase tracking-[.15em] text-rose-500">Account security</p>
            <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Change admin password
            </h1>
            <p class="mt-2 text-slate-500">
                Confirm your current password before choosing a new one.
            </p>
        </header>

        <form method="post" action="{{ route('admin.password.update') }}"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            {{-- Current Password --}}
            <label class="block">
                <span class="text-sm font-semibold text-slate-700">Current password</span>

                <div class="relative mt-1.5">
                    <input type="password" name="current_password" id="current_password"
                        autocomplete="current-password" required
                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 pr-12 text-sm text-slate-800 shadow-sm focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100">

                    <button type="button" onclick="togglePassword('current_password', this)"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 transition hover:text-rose-500"
                        aria-label="Show current password">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>

                @error('current_password')
                    <span class="mt-1.5 block text-sm text-rose-600">{{ $message }}</span>
                @enderror
            </label>

            {{-- New Password --}}
            <label class="block">
                <span class="text-sm font-semibold text-slate-700">New password</span>

                <div class="relative mt-1.5">
                    <input type="password" name="password" id="new_password"
                        autocomplete="new-password" minlength="12" required
                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 pr-12 text-sm text-slate-800 shadow-sm focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100">

                    <button type="button" onclick="togglePassword('new_password', this)"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 transition hover:text-rose-500"
                        aria-label="Show new password">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>

                <span class="mt-1.5 block text-xs text-slate-500">
                    Use at least 12 characters.
                </span>

                @error('password')
                    <span class="mt-1.5 block text-sm text-rose-600">{{ $message }}</span>
                @enderror
            </label>

            {{-- Confirm Password --}}
            <label class="block">
                <span class="text-sm font-semibold text-slate-700">Confirm new password</span>

                <div class="relative mt-1.5">
                    <input type="password" name="password_confirmation" id="confirm_password"
                        autocomplete="new-password" minlength="12" required
                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 pr-12 text-sm text-slate-800 shadow-sm focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100">

                    <button type="button" onclick="togglePassword('confirm_password', this)"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 transition hover:text-rose-500"
                        aria-label="Show confirm password">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </label>

            <button type="submit"
                class="inline-flex items-center justify-center rounded-lg bg-rose-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-300 focus:ring-offset-2">
                Update password
            </button>
        </form>
    </div>

    {{-- Show / Hide Password Script --}}
    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);

            if (input.type === 'password') {
                input.type = 'text';
                button.setAttribute('aria-label', 'Hide password');
                button.innerHTML = `
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A10.9 10.9 0 0112 5c4.5 0 8.3 2.9 9.5 7a10.8 10.8 0 01-3.1 4.7M6.2 6.2A10.9 10.9 0 002.5 12c1.3 4.1 5 7 9.5 7 1.2 0 2.4-.2 3.5-.6" />
                    </svg>
                `;
            } else {
                input.type = 'password';
                button.setAttribute('aria-label', 'Show password');
                button.innerHTML = `
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
                    </svg>
                `;
            }
        }
    </script>
@endsection
