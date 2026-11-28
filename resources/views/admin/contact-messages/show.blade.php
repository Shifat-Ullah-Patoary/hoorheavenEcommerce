@extends('layouts.admin')

@section('admin-content')

<div class="min-h-full bg-slate-50 p-4 sm:p-6 lg:p-8">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">
                Message Details
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                View customer information and their message.
            </p>
        </div>

        <a href="{{ route('admin.contact-messages.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100">

            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 19l-7-7 7-7" />
            </svg>

            Back to Messages
        </a>

    </div>


    {{-- =========================================================
         SUCCESS MESSAGE
    ========================================================== --}}
    @if(session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif


    {{-- =========================================================
         CUSTOMER INFORMATION
    ========================================================== --}}
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

            {{-- Customer --}}
            <div class="min-w-0">

                <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Customer
                </p>

                <h2 class="break-words text-xl font-bold text-slate-800">
                    {{ $contactMessage->name }}
                </h2>

                <div class="mt-4 space-y-3">

                    {{-- Email --}}
                    @if($contactMessage->email)

                        <a href="mailto:{{ $contactMessage->email }}"
                            class="flex min-w-0 items-center gap-2 text-sm text-slate-600 transition hover:text-rose-600">

                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m22 6-10 7L2 6" />
                            </svg>

                            <span class="break-all">
                                {{ $contactMessage->email }}
                            </span>

                        </a>

                    @else

                        <p class="text-sm text-slate-400">
                            No email provided
                        </p>

                    @endif


                    {{-- Phone --}}
                    <a href="tel:{{ $contactMessage->phone }}"
                        class="flex items-center gap-2 text-sm text-slate-600 transition hover:text-emerald-600">

                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 5a2 2 0 012-2h3.5a2 2 0 012 1.6l.5 2.5a2 2 0 01-.6 1.9L8.8 9.6a14 14 0 005.6 5.6l1.6-1.6a2 2 0 011.9-.6l2.5.5a2 2 0 011.6 2V19a2 2 0 01-2 2h-1C10.7 21 3 13.3 3 5z" />
                        </svg>

                        {{ $contactMessage->phone }}

                    </a>

                </div>

            </div>


            {{-- Submission Date --}}
            <div class="border-t border-slate-100 pt-5 md:border-l md:border-t-0 md:pl-6 md:pt-0">

                <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Submitted
                </p>

                <p class="font-semibold text-slate-700">
                    {{ $contactMessage->created_at->format('d M Y') }}
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    {{ $contactMessage->created_at->format('h:i A') }}
                </p>

            </div>


            {{-- Subject --}}
            <div class="border-t border-slate-100 pt-5 md:border-l md:border-t-0 md:pl-6 md:pt-0">

                <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Subject
                </p>

                <p class="break-words font-semibold text-slate-700">
                    {{ $contactMessage->subject }}
                </p>

                <div class="mt-3">

                    @if($contactMessage->is_read)

                        <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Read
                        </span>

                    @else

                        <span class="inline-flex rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-600">
                            Unread
                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
         MESSAGE CONTENT
    ========================================================== --}}
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

        <div class="mb-5 flex items-center gap-3">

            <div class="grid h-10 w-10 place-items-center rounded-xl bg-rose-100 text-rose-500">

                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 11.5a8.5 8.5 0 01-8.5 8.5 8.5 8.5 0 01-4-.9L3 21l1.9-5.5a8.5 8.5 0 01-.9-4A8.5 8.5 0 0112.5 3H13a8 8 0 018 8v.5z" />
                </svg>

            </div>

            <h2 class="text-lg font-bold text-slate-800">
                Customer Message
            </h2>

        </div>


        <div class="rounded-xl bg-slate-50 p-5 sm:p-6">

            <p class="whitespace-pre-line break-words text-sm leading-7 text-slate-700">{{ $contactMessage->message }}</p>

        </div>


        {{-- =====================================================
             ACTIONS
        ====================================================== --}}
        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:flex-wrap">

            {{-- Call --}}
            <a href="tel:{{ $contactMessage->phone }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-600">

                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 5a2 2 0 012-2h3.5a2 2 0 012 1.6l.5 2.5a2 2 0 01-.6 1.9L8.8 9.6a14 14 0 005.6 5.6l1.6-1.6a2 2 0 011.9-.6l2.5.5a2 2 0 011.6 2V19a2 2 0 01-2 2h-1C10.7 21 3 13.3 3 5z" />
                </svg>

                Call Customer

            </a>


            {{-- Email --}}
            @if($contactMessage->email)

                <a href="mailto:{{ $contactMessage->email }}?subject={{ rawurlencode('Re: '.$contactMessage->subject) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-600">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m22 6-10 7L2 6" />
                    </svg>

                    Email Customer

                </a>

            @endif


            {{-- Delete --}}
            <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}"
                method="POST"
                class="sm:ml-auto"
                onsubmit="return confirm('Are you sure you want to permanently delete this message?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-100 sm:w-auto">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 7l-.8 13H5.8L5 7m4 0V4h6v3m-9 0h12M10 11v6m4-6v6" />
                    </svg>

                    Delete Message

                </button>

            </form>

        </div>

    </div>


    {{-- =========================================================
         MESSAGE STATUS
    ========================================================== --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="flex items-start gap-3">

            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-100 text-emerald-600">

                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 13l4 4L19 7" />
                </svg>

            </div>

            <div>

                <h3 class="font-bold text-slate-800">
                    Message Status
                </h3>

                <p class="mt-1 text-sm leading-6 text-slate-500">
                    This message has been marked as read because you opened it.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection