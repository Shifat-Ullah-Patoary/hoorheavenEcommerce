@extends('layouts.app')

@section('content')

<div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">

    <div class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm sm:p-10">

        {{-- HEADER --}}
        <div class="mb-8 border-b border-rose-100 pb-6">

            <h1 class="text-3xl font-extrabold tracking-tight text-slate-800">
                {{ $policy->title }}
            </h1>

            @if($policy->introduction)
                <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-500">
                    {{ $policy->introduction }}
                </p>
            @endif

            <p class="mt-3 text-xs text-slate-400">
                Last updated: {{ $policy->updated_at->format('F d, Y') }}
            </p>

        </div>


        {{-- POLICY CONTENT --}}
        <div class="space-y-8 text-sm leading-7 text-slate-600">

            @forelse($policy->sections as $section)

                <section>

                    {{-- AUTOMATIC NUMBERING --}}
                    <h2 class="text-lg font-bold text-slate-800">
                        {{ $loop->iteration }}. {{ $section->title }}
                    </h2>

                    {{-- SECTION DESCRIPTION --}}
                    <div class="mt-2 whitespace-pre-line">
                        {{ $section->description }}
                    </div>

                </section>

            @empty

                <div class="rounded-xl bg-slate-50 p-5 text-center">

                    <p class="text-sm text-slate-500">
                        This policy is currently being updated.
                    </p>

                </div>

            @endforelse

        </div>


        {{-- FOOTER MESSAGE --}}
        <div class="mt-10 rounded-2xl bg-rose-50 p-5">

            <p class="text-sm font-medium text-rose-700">
                Thank you for trusting Little Nest with your information
                and for being part of our family.
            </p>

        </div>

    </div>

</div>

@endsection