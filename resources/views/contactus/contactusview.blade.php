
@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-rose-50/30">

    {{-- =========================
         CONTACT HERO
    ========================== --}}
    <section class="bg-gradient-to-r from-rose-100 via-white to-emerald-50">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

            <div class="text-center">

                <span class="inline-block rounded-full bg-rose-100 px-4 py-2 text-sm font-semibold text-rose-600">
                    We're Here For You ❤️
                </span>

                <h1 class="mt-4 text-3xl font-bold tracking-tight text-gray-800 sm:text-4xl">
                    Contact Us
                </h1>

                <p class="mx-auto mt-4 max-w-2xl text-sm leading-7 text-gray-600 sm:text-base">
                    Have questions about our products, orders, delivery, or anything else?
                    We'd love to hear from you. Our team is always ready to help!
                </p>

            </div>

        </div>
    </section>


    {{-- =========================
         CONTACT CONTENT
    ========================== --}}
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">

         


            {{-- CONTACT FORM --}}
            <div class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm sm:p-8">

                <h2 class="text-2xl font-bold text-gray-800">
                    Send Us a Message
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Fill out the form below and we'll get back to you as soon as possible.
                </p>

                <form action="{{ route('contact.submit') }}" method="POST" class="mt-6 space-y-5">

                    @csrf

                    {{-- Success Message --}}
@if(session('success'))
    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
@endif

{{-- Validation Errors --}}
@if($errors->any())
    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <ul class="list-inside list-disc space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                    {{-- Name --}}
                    <div>
                        <label for="name"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Your Name
                        </label>

                        <input type="text"
                            id="name"
                            name="name"
                             value="{{ old('name') }}"
                            placeholder="Enter your name"
                            required
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-rose-400 focus:bg-white focus:ring-2 focus:ring-rose-100">
                    </div>


                    {{-- Phone --}}
                    <div>
                        <label for="phone"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Phone Number
                        </label>

                        <input type="tel"
                            id="phone"
                            name="phone"
                             value="{{ old('phone') }}"
                            placeholder="01XXXXXXXXX"
                            required
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-rose-400 focus:bg-white focus:ring-2 focus:ring-rose-100">
                    </div>


                    {{-- Email --}}
                    <div>
                        <label for="email"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Email Address
                            <span class="text-gray-400">(Optional)</span>
                        </label>

                        <input type="email"
                            id="email"
                            name="email"
                               value="{{ old('email') }}"
                            placeholder="example@email.com"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-rose-400 focus:bg-white focus:ring-2 focus:ring-rose-100">
                    </div>


                    {{-- Subject --}}
                    <div>
                        <label for="subject"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Subject
                        </label>

                        <input type="text"
                            id="subject"
                            name="subject"
                             value="{{ old('subject') }}"
                            placeholder="What is your message about?"
                            required
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-rose-400 focus:bg-white focus:ring-2 focus:ring-rose-100">
                    </div>


                    {{-- Message --}}
                    <div>
                        <label for="message"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Message
                        </label>

                        <textarea id="message"
                            name="message"
                            rows="5"
                            placeholder="Write your message here..."
                            required
                            class="w-full resize-y rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-rose-400 focus:bg-white focus:ring-2 focus:ring-rose-100">
                            {{ old('message') }}
                        </textarea>
                    </div>


                    {{-- Submit --}}
                    <button type="submit"
                        class="w-full rounded-xl bg-rose-500 px-6 py-3.5 font-semibold text-white shadow-sm transition hover:bg-rose-600 hover:shadow-md active:scale-[0.98]">

                        Send Message

                    </button>

                </form>

            </div>

        </div>

    </section>


    {{-- =========================
         BOTTOM MESSAGE
    ========================== --}}
    <section class="pb-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="rounded-2xl bg-gradient-to-r from-rose-100 to-emerald-50 px-6 py-8 text-center">

                <h3 class="text-lg font-bold text-gray-800">
                    Thank You for Choosing Little Nest 💕
                </h3>

                <p class="mt-2 text-sm text-gray-600">
                    Your baby's happiness and comfort mean everything to us.
                </p>

            </div>

        </div>
    </section>

</div>

@endsection
