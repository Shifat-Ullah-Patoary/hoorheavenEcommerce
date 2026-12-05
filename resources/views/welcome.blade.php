@extends('layouts.app')
{{-- @section('full-width', 'true') --}}

@section('content')




{{-- =====================================================
     HERO IMAGE SLIDER
===================================================== --}}

<section id="baby-hero" class="relative mx-auto w-full max-w-[1600px] overflow-hidden bg-[#edf1e9] lg:rounded-b-[2.5rem]">

    @if($heroSlides->isNotEmpty())

        <div id="hero-slider"
             class="flex w-full transition-transform duration-700 ease-in-out">

            @foreach($heroSlides as $slide)
                <div class="w-full min-w-full shrink-0">
                    <img
                        src="{{ asset('storage/' . $slide->image) }}"
                        alt="Little Nest baby shop banner {{ $loop->iteration }}"
                        class="block h-auto w-full"
                        loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                    >
                </div>
            @endforeach

        </div>

        {{-- Slider navigation dots --}}
        @if($heroSlides->count() > 1)
            <div class="absolute inset-x-0 bottom-3 flex justify-center gap-2 sm:bottom-5">

                @foreach($heroSlides as $index => $slide)
                    <button
                        type="button"
                        class="hero-dot h-2.5 w-2.5 rounded-full transition-all duration-300"
                        data-slide="{{ $index }}"
                        aria-label="Go to banner {{ $index + 1 }}"
                    ></button>
                @endforeach

            </div>
        @endif

    @elseif($siteSettings?->hero_image)

        {{-- Old single-image fallback --}}
        <img
            src="{{ asset('storage/' . $siteSettings->hero_image) }}"
            alt="Little Nest baby shop"
            class="block h-auto w-full"
        >

    @else

        <div class="grid min-h-64 place-items-center bg-[#edf1e9] px-6 text-center text-[#2f5d50]">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[.18em] text-[#a75d43]">Thoughtful everyday essentials</p>
                <p class="mt-3 text-2xl font-extrabold sm:text-4xl">Welcome to Little Nest</p>
            </div>
        </div>

    @endif

</section>

 @include('layouts.category-navigation')


{{-- =====================================================
     SECTION HEADER
===================================================== --}}
<div id="products" class="mx-auto my-12 flex max-w-7xl flex-wrap items-end justify-between gap-4 px-4 sm:px-6 lg:my-16 lg:px-8">
    <div>
        <div class="mb-3 flex items-center gap-3">
            <span class="h-1 w-10 rounded-full bg-rose-400"></span>
            <p class="text-xs font-extrabold uppercase tracking-[.18em] text-[#a75d43]">
                 Discover More
            </p>
        </div>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#26312d] sm:text-5xl">
              Explore Our Collection
        </h2>
        <p class="mt-3 max-w-md leading-7 text-[#69756f]">
             Discover quality products thoughtfully selected to meet your everyday needs.
        </p>
    </div>

    <span class="rounded-full border border-[#dde5dc] bg-[#eef2ed] px-4 py-2 text-sm font-bold text-[#2f5d50]">
        {{ $products->total() }} lovely finds
    </span>
</div>

{{-- =====================================================
     PRODUCT GRID
===================================================== --}}

<div
    id="product-container"
    class="mx-auto grid max-w-7xl grid-cols-2 gap-3 px-4 sm:grid-cols-2 sm:gap-5 sm:px-6 lg:grid-cols-3 lg:px-8 xl:grid-cols-4"
>
    @include('partials.product-items', ['products' => $products])
</div>

{{-- Loading indicator --}}
<div id="loading-indicator" class="hidden py-8 text-center">
    <p class="text-sm font-semibold text-slate-500">
        Loading more products...
    </p>
</div>

{{-- Detect when customer reaches the bottom --}}
<div id="load-more-trigger" class="h-10"></div>

{{-- End message --}}
<div id="no-more-products" class="hidden py-6 text-center text-sm text-slate-500">
    You've seen all products!
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/gsap@3.14.2/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.14.2/dist/ScrollTrigger.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

/* ---------- HERO IMAGE SLIDER ---------- */

const slider = document.querySelector('#hero-slider');

if (slider) {
    const dots = document.querySelectorAll('.hero-dot');
    const totalSlides = slider.children.length;

    let currentSlide = 0;
    let autoSlide;

    function showSlide(index) {
        currentSlide = index;

        slider.style.transform =
            `translateX(-${currentSlide * 100}%)`;

        dots.forEach((dot, i) => {
            dot.classList.toggle(
                'bg-rose-500',
                i === currentSlide
            );

            dot.classList.toggle(
                'bg-white',
                i !== currentSlide
            );

            dot.classList.toggle(
                'ring-2',
                i === currentSlide
            );

            dot.classList.toggle(
                'ring-rose-300',
                i === currentSlide
            );
        });
    }

    function startAutoSlide() {
        if (totalSlides <= 1) return;

        autoSlide = setInterval(() => {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }, 4000);
    }

    function stopAutoSlide() {
        clearInterval(autoSlide);
    }

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            stopAutoSlide();
            showSlide(index);
            startAutoSlide();
        });
    });

    showSlide(0);

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        startAutoSlide();
    }
}

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;

    gsap.registerPlugin(ScrollTrigger);

    /* ---------- HERO ---------- */
    const hero = document.querySelector('#baby-hero');
    if (hero) {
        const blobs = hero.querySelectorAll('.hero-blob');
        const badge = hero.querySelector('.hero-badge');
        const title = hero.querySelector('.hero-title');
        const desc  = hero.querySelector('.hero-description');
        const cta   = hero.querySelector('.hero-cta');
        const heart = hero.querySelector('.hero-heart');

        // Floating blobs — continuous gentle drift
        blobs.forEach((blob, i) => {
            gsap.to(blob, {
                x: 'random(-40, 40)',
                y: 'random(-40, 40)',
                duration: 6 + i * 2,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            });
        });

        // Heart gently rotates back and forth forever
        if (heart) {
            gsap.to(heart, {
                rotate: -8,
                duration: 3,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
                transformOrigin: 'center'
            });
        }

        // Entrance timeline — everything else
        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        if (badge) tl.from(badge, { y: 20, opacity: 0, duration: 0.6 });
        if (title) tl.from(title, { y: 40, opacity: 0, duration: 0.9 }, '-=0.3');
        if (desc)  tl.from(desc,  { y: 25, opacity: 0, duration: 0.7 }, '-=0.5');
        if (cta)   tl.from(cta.children, { y: 20, opacity: 0, stagger: 0.12, duration: 0.6 }, '-=0.4');
    }

    /* ---------- PRODUCT CARDS — staggered scroll reveal ---------- */
    const cards = document.querySelectorAll('[data-product-card]');
    cards.forEach((card, i) => {
        gsap.from(card, {
            y: 50,
            opacity: 0,
            duration: 0.8,
            delay: (i % 4) * 0.08,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: card,
                start: 'top 90%',
                toggleActions: 'play none none reverse'
            }
        });
    });

    ScrollTrigger.refresh();
    window.addEventListener('load', () => ScrollTrigger.refresh());
});

document.addEventListener('submit', async function (event) {

    const form = event.target.closest('.ajax-add-to-cart');

    if (!form) return;

    // Prevent normal page refresh
    event.preventDefault();

    const button = form.querySelector('button[type="submit"]');
    const message = form.querySelector('.cart-message');

    const originalText = button.textContent;

    button.disabled = true;
    button.textContent = 'Adding...';

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Could not add product.');
        }

        message.textContent = data.message;
        button.textContent = 'Added ✓';

        // Update cart count if an element with this ID exists
      const cartCount = document.getElementById('cart-count');

if (cartCount) {
    cartCount.textContent = data.cartCount;

    // Hide the badge if the cart is empty
    cartCount.classList.toggle('hidden', data.cartCount === 0);
}

    } catch (error) {

        message.textContent = error.message;
        message.classList.remove('text-emerald-600');
        message.classList.add('text-rose-600');

        button.textContent = originalText;

    } finally {

        button.disabled = false;

        if (button.textContent === 'Added ✓') {
            setTimeout(() => {
                button.textContent = originalText;
                message.textContent = '';
            }, 2000);
        }
    }

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('product-container');
    const trigger   = document.getElementById('load-more-trigger');
    const loader    = document.getElementById('loading-indicator');
    const finished  = document.getElementById('no-more-products');
    if (!container || !trigger || !loader || !finished) return;

    let nextPageUrl = @json($products->nextPageUrl());
    let isLoading = false;

    // Start loading 600px before the bottom, so products are ready before you get there
    const observer = new IntersectionObserver(entries => {
        if (entries[0].isIntersecting) loadMoreProducts();
    }, { rootMargin: '600px 0px' });

    // Re-observing forces a fresh check: if the sentinel is still in view, load again
    const recheck = () => { observer.unobserve(trigger); observer.observe(trigger); };

    async function loadMoreProducts() {
        if (!nextPageUrl || isLoading) return;

        isLoading = true;
        loader.classList.remove('hidden');
        let ok = true;

        try {
            const response = await fetch(nextPageUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            if (!response.ok) throw new Error('Unable to load products.');

            const data = await response.json();
            container.insertAdjacentHTML('beforeend', data.html);
            nextPageUrl = data.next_page_url;

            if (typeof window.revealProductCards === 'function') {
                window.revealProductCards(container);
            }
        } catch (error) {
            console.error(error);
            ok = false;
        }

        isLoading = false;
        loader.classList.add('hidden');

        if (!nextPageUrl) {
            finished.classList.remove('hidden');
            observer.disconnect();
            return;
        }

        // Success: check again right away. Failure: retry after 3 seconds.
        ok ? recheck() : setTimeout(recheck, 3000);
    }

    if (nextPageUrl) {
        observer.observe(trigger);
    } else {
        finished.classList.remove('hidden');
    }
});
</script>

@endpush