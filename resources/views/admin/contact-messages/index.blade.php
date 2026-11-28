@extends('layouts.admin')

@section('admin-content')

<div class="min-h-full bg-slate-50 p-4 sm:p-6 lg:p-8">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">
                Contact Messages
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Manage messages submitted by your customers.
            </p>
        </div>

        {{-- Unread Count --}}
        <div class="flex items-center gap-3">

            <div class="rounded-xl border border-rose-100 bg-white px-4 py-3 shadow-sm">
                <p class="text-xs font-medium text-slate-500">
                    Unread Messages
                </p>

                <p class="mt-1 text-xl font-bold text-rose-500">
                    {{ $unreadCount }}
                </p>
            </div>

        </div>

    </div>


    {{-- =========================================================
         SUCCESS MESSAGE
    ========================================================== --}}
    {{-- @if(session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif --}}


    {{-- =========================================================
         MESSAGES TABLE
    ========================================================== --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Table Header --}}
        <div class="border-b border-slate-100 px-5 py-4">

            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">

                <h2 class="font-bold text-slate-800">
                    All Messages
                </h2>

                <p class="text-xs text-slate-500">
                    {{ $messages->total() }} total messages
                </p>

            </div>

        </div>


        {{-- Responsive Table --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-left text-sm">

                {{-- Table Head --}}
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">

                    <tr>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Phone</th>
                        <th class="px-5 py-4">Subject</th>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>

                </thead>


                {{-- Table Body --}}
                <tbody class="divide-y divide-slate-100">

                    @forelse($messages as $message)

                        <tr class="transition hover:bg-slate-50
                            {{ !$message->is_read ? 'bg-rose-50/40' : '' }}">

                            {{-- Customer --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    {{-- Unread Indicator --}}
                                    @if(!$message->is_read)
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-rose-500"></span>
                                    @else
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-slate-200"></span>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-slate-800">
                                            {{ $message->name }}
                                        </p>

                                        @if($message->email)
                                            <p class="mt-0.5 text-xs text-slate-500">
                                                {{ $message->email }}
                                            </p>
                                        @endif
                                    </div>

                                </div>

                            </td>


                            {{-- Phone --}}
                            <td class="px-5 py-4 text-slate-600">
                                {{ $message->phone }}
                            </td>


                            {{-- Subject --}}
                            <td class="px-5 py-4">

                                <p class="max-w-xs truncate font-medium text-slate-700">
                                    {{ $message->subject }}
                                </p>

                            </td>


                            {{-- Date --}}
                            <td class="px-5 py-4 whitespace-nowrap text-slate-500">
                                {{ $message->created_at->format('d M Y') }}

                                <p class="mt-0.5 text-xs">
                                    {{ $message->created_at->format('h:i A') }}
                                </p>
                            </td>


                            {{-- Status --}}
                            <td class="px-5 py-4">

                                @if(!$message->is_read)

                                    <span class="inline-flex rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-600">
                                        Unread
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-600">
                                        Read
                                    </span>

                                @endif

                            </td>


                            {{-- Actions --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center justify-end gap-2">

                                    {{-- View --}}
                                    <a href="{{ route('admin.contact-messages.show', $message) }}"
                                        class="inline-flex items-center rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-rose-100 hover:text-rose-600">

                                        View

                                    </a>


                                    {{-- Delete --}}
                                    <form action="{{ route('admin.contact-messages.destroy', $message) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this message?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">

                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        {{-- Empty State --}}
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">

                                <div class="mx-auto flex max-w-sm flex-col items-center">

                                    <div class="mb-4 grid h-16 w-16 place-items-center rounded-2xl bg-rose-50 text-rose-400">

                                        <svg class="h-8 w-8" fill="none" stroke="currentColor"
                                            stroke-width="1.7" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H3a2 2 0 00-2 2v10a2 2 0 002 2z" />

                                        </svg>

                                    </div>

                                    <h3 class="font-bold text-slate-800">
                                        No messages yet
                                    </h3>

                                    <p class="mt-2 text-sm text-slate-500">
                                        Customer messages submitted through your Contact Us page will appear here.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =========================================================
             PAGINATION
        ========================================================== --}}
        @if($messages->hasPages())

            <div class="border-t border-slate-100 px-5 py-4">

                {{ $messages->links() }}

            </div>

        @endif

    </div>

</div>

@endsection