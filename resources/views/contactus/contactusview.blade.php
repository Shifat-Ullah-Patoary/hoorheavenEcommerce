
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

            {{-- CONTACT INFORMATION --}}
            <div class="space-y-6">

                <div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        Get in Touch
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-gray-600">
                        Feel free to contact us through any of the following channels.
                    </p>
                </div>


                {{-- Phone --}}
                <div class="flex items-start gap-4 rounded-2xl border border-rose-100 bg-white p-5 shadow-sm transition hover:shadow-md">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M3 5a2 2 0 012-2h3.2a2 2 0 012 1.7l.5 3a2 2 0 01-1.1 2.1l-1.5.8a11 11 0 005.3 5.3l.8-1.5a2 2 0 012.1-1.1l3 .5a2 2 0 011.7 2V19a2 2 0 01-2 2h-1C10.5 21 3 13.5 3 5z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Phone
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Call us for assistance
                        </p>

                        <a href="tel:+8801XXXXXXXXX"
                            class="mt-2 inline-block font-semibold text-rose-600 hover:text-rose-700">
                            +880 1XXXXXXXXX
                        </a>
                    </div>

                </div>


                {{-- WhatsApp --}}
                <div class="flex items-start gap-4 rounded-2xl border border-rose-100 bg-white p-5 shadow-sm transition hover:shadow-md">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M3 21l1.5-4.5A9 9 0 1118 18.5L3 21z"/>
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M9 8.5c.3-.5.7-.5 1-.2l1 1.3c.3.4.2.7-.1 1-.3.4-.5.5-.3.9.5.9 1.2 1.6 2.1 2.1.4.2.6 0 .9-.3.3-.4.6-.4 1-.1l1.3 1c.3.3.3.7-.2 1-1 .7-2.2.6-3.4.1-2.2-1-4.1-2.9-5.1-5.1-.5-1.2-.6-2.4.1-3.4z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800">
                            WhatsApp
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Chat with us directly
                        </p>

                        <a href="https://wa.me/8801XXXXXXXXX"
                            target="_blank"
                            class="mt-2 inline-block font-semibold text-emerald-600 hover:text-emerald-700">
                            Send us a WhatsApp message →
                        </a>
                    </div>

                </div>


                {{-- Email --}}
                <div class="flex items-start gap-4 rounded-2xl border border-rose-100 bg-white p-5 shadow-sm transition hover:shadow-md">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Email
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Send us your questions anytime
                        </p>

                        <a href="mailto:your-email@example.com"
                            class="mt-2 inline-block font-semibold text-sky-600 hover:text-sky-700">
                            your-email@example.com
                        </a>
                    </div>

                </div>


                {{-- Business Hours --}}
                <div class="flex items-start gap-4 rounded-2xl border border-rose-100 bg-white p-5 shadow-sm transition hover:shadow-md">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Business Hours
                        </h3>

                        <p class="mt-2 text-sm text-gray-600">
                            Saturday – Thursday
                        </p>

                        <p class="text-sm text-gray-600">
                            10:00 AM – 9:00 PM
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Friday: Please contact us for availability.
                        </p>
                    </div>

                </div>

            </div>


            {{-- CONTACT FORM --}}
            <div class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm sm:p-8">

                <h2 class="text-2xl font-bold text-gray-800">
                    Send Us a Message
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Fill out the form below and we'll get back to you as soon as possible.
                </p>

                <form action="#" method="POST" class="mt-6 space-y-5">

                    @csrf

                    {{-- Name --}}
                    <div>
                        <label for="name"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Your Name
                        </label>

                        <input type="text"
                            id="name"
                            name="name"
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
                            class="w-full resize-y rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-rose-400 focus:bg-white focus:ring-2 focus:ring-rose-100"></textarea>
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
