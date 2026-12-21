<section id="category-bar"
    class="sticky top-[128px] z-40 border-b border-[#e4e8e2] bg-[#fbfbf7]/95 shadow-[0_4px_14px_rgba(38,49,45,0.04)] backdrop-blur-md lg:top-[76px]"
    aria-label="Product categories">

    <div class="mx-auto w-full px-4 sm:px-6 lg:px-10">

        {{-- DESKTOP CATEGORY NAVIGATION --}}
        <div class="hidden items-center gap-2 lg:flex">

            {{-- LEFT ARROW (JS toggles hidden/flex) --}}
            <button
                type="button"
                data-category-scroll-left
                aria-label="Scroll categories left"
                class="hidden h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#dde4dd] bg-white text-[#2f5d50] transition hover:border-[#b9c8bd] hover:bg-[#eef2ed] disabled:cursor-not-allowed disabled:opacity-40"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                    stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
            </button>

            {{-- CATEGORY LIST --}}
            <nav
                id="desktop-category-scroll"
                aria-label="Shop by category"
                class="flex min-w-0 flex-1 flex-nowrap items-center gap-2 overflow-x-auto overflow-y-hidden whitespace-nowrap py-3 scroll-smooth"
                style="scrollbar-width: none; -ms-overflow-style: none;"
            >

                {{-- HOME --}}
                <a href="{{ route('home') }}"
                    class="shrink-0 rounded-full px-4 py-2.5 text-sm font-bold text-[#2f5d50] transition hover:bg-[#eef2ed]">
                    Home
                </a>

                @foreach ($navigationCategories as $category)

                    <div class="group relative shrink-0" data-category-group>

                        {{-- MAIN CATEGORY --}}
                        <a href="{{ route('categories.show', ['category' => $category->slug]) }}"
                            class="inline-flex items-center gap-1.5 rounded-full px-4 py-2.5 text-sm font-semibold text-[#5c6863] transition hover:bg-[#eef2ed] hover:text-[#2f5d50]">

                            <span>{{ $category->name }}</span>

                            @if ($category->children->isNotEmpty())
                                <svg
                                    class="h-3.5 w-3.5 shrink-0 text-[#87938c] transition-transform duration-200 group-hover:rotate-180 group-hover:text-[#2f5d50]"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                </svg>
                            @endif
                        </a>

                        {{-- SUBCATEGORY DROPDOWN --}}
                        @if ($category->children->isNotEmpty())

                            {{-- Outer wrapper has pt-2 so there is no hover gap between link and panel --}}
                            <div data-category-dropdown
                                class="invisible fixed left-0 top-0 z-[999] w-60 pt-2 opacity-0 transition-opacity duration-150 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">

                                <div class="rounded-xl border border-[#e4e8e2] bg-white p-2 shadow-[0_12px_32px_rgba(38,49,45,0.14)]">

                                    @foreach ($category->children as $subcategory)
                                        <a href="{{ route('categories.show', ['category' => $subcategory->slug]) }}"
                                            class="flex items-center justify-between rounded-lg px-4 py-3 text-sm font-medium text-[#5c6863] transition hover:bg-[#eef2ed] hover:text-[#2f5d50]">

                                            <span>{{ $subcategory->name }}</span>

                                            <svg class="h-3.5 w-3.5 text-[#a0aaa3]"
                                                fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                                            </svg>
                                        </a>
                                    @endforeach

                                </div>
                            </div>

                        @endif

                    </div>

                @endforeach

            </nav>

            {{-- RIGHT ARROW (JS toggles hidden/flex) --}}
            <button
                type="button"
                data-category-scroll-right
                aria-label="Scroll categories right"
                class="hidden h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#dde4dd] bg-white text-[#2f5d50] transition hover:border-[#b9c8bd] hover:bg-[#eef2ed] disabled:cursor-not-allowed disabled:opacity-40"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                    stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                </svg>
            </button>

        </div>

    </div>
</section>


{{-- =====================================================
     MOBILE CATEGORY DRAWER
     Open it from the header with a button: id="header-category-toggle"
===================================================== --}}

<div id="mobile-category-drawer"
    class="fixed inset-0 z-[100] hidden lg:hidden"
    aria-hidden="true">

    {{-- BACKDROP --}}
    <button type="button"
        id="close-category-backdrop"
        class="absolute inset-0 bg-[#26312d]/50"
        aria-label="Close categories">
    </button>

    {{-- DRAWER PANEL --}}
    <div id="mobile-category-panel"
        class="absolute inset-y-0 left-0 flex w-[85%] max-w-sm -translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300">

        {{-- DRAWER HEADER --}}
        <div class="flex items-center justify-between border-b border-[#e4e8e2] px-5 py-4">

            <div>
                <h2 class="text-lg font-extrabold text-[#26312d]">Shop Categories</h2>
                <p class="text-xs text-[#69756f]">Explore our collection</p>
            </div>

            <button type="button"
                id="close-category-menu"
                class="grid h-9 w-9 place-items-center rounded-full bg-[#eef2ed] text-[#5c6863] transition hover:bg-[#e6ede7] hover:text-[#2f5d50]"
                aria-label="Close category menu">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>

        </div>

        {{-- SCROLLABLE CATEGORY LIST --}}
        <nav class="flex-1 overflow-y-auto overscroll-contain p-4">

            <a href="{{ route('home') }}"
                class="mb-3 flex rounded-lg bg-[#eef2ed] px-3 py-3 text-sm font-bold text-[#2f5d50]">
                Home / All Products
            </a>

            @foreach ($navigationCategories as $category)

                <div class="mb-3">

                    <a href="{{ route('categories.show', ['category' => $category->slug]) }}"
                        class="flex items-center justify-between rounded-lg px-3 py-3 text-sm font-semibold text-[#3f4a45] transition hover:bg-[#eef2ed] hover:text-[#2f5d50]">

                        <span>{{ $category->name }}</span>

                        @if ($category->children->isNotEmpty())
                            <span class="text-[#87938c]">+</span>
                        @endif
                    </a>

                    @if ($category->children->isNotEmpty())
                        <div class="ml-3 mt-1 space-y-1 border-l-2 border-[#dde4dd] pl-3">

                            @foreach ($category->children as $subcategory)
                                <a href="{{ route('categories.show', ['category' => $subcategory->slug]) }}"
                                    class="block rounded-md px-3 py-2.5 text-xs font-medium text-[#69756f] transition hover:bg-[#eef2ed] hover:text-[#2f5d50]">
                                    {{ $subcategory->name }}
                                </a>
                            @endforeach

                        </div>
                    @endif

                </div>

            @endforeach

        </nav>

        <div class="shrink-0 border-t border-[#e4e8e2] bg-white p-4">
            <a href="{{ route('login') }}"
                class="flex items-center justify-between rounded-xl border border-[#dde4dd] bg-[#eef2ed] px-4 py-3 transition hover:border-[#b9c8bd] hover:bg-[#e6ede7]">
                <span class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-white text-[#2f5d50]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 21a7 7 0 0 1 14 0"></path>
                        </svg>
                    </span>
                    <span>
                        <span class="block text-sm font-bold text-[#26312d]">Login / Sign up</span>
                        <span class="block text-xs text-[#69756f]">Access your account</span>
                    </span>
                </span>
                <svg class="h-4 w-4 text-[#69756f]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"></path>
                </svg>
            </a>
        </div>

    </div>
</div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================
       DESKTOP: scroll arrows + dropdown positioning
    ===================================================== */
    const categoryTrack = document.getElementById('desktop-category-scroll');
    const scrollLeftButton = document.querySelector('[data-category-scroll-left]');
    const scrollRightButton = document.querySelector('[data-category-scroll-right]');

    if (categoryTrack && scrollLeftButton && scrollRightButton) {

        function updateCategoryScrollButtons() {
            const maxScroll = categoryTrack.scrollWidth - categoryTrack.clientWidth;
            const hasOverflow = maxScroll > 1;

            [scrollLeftButton, scrollRightButton].forEach(function (btn) {
                btn.classList.toggle('hidden', !hasOverflow);
                btn.classList.toggle('flex', hasOverflow);
            });

            scrollLeftButton.disabled = categoryTrack.scrollLeft <= 1;
            scrollRightButton.disabled = maxScroll - categoryTrack.scrollLeft <= 1;
        }

        function scrollCategories(direction) {
            categoryTrack.scrollBy({
                left: direction * Math.max(categoryTrack.clientWidth * 0.75, 160),
                behavior: 'smooth',
            });
        }

        scrollLeftButton.addEventListener('click', function () { scrollCategories(-1); });
        scrollRightButton.addEventListener('click', function () { scrollCategories(1); });

        categoryTrack.addEventListener('scroll', updateCategoryScrollButtons, { passive: true });
        window.addEventListener('resize', updateCategoryScrollButtons);
        updateCategoryScrollButtons();

        if (document.fonts) {
            document.fonts.ready.then(updateCategoryScrollButtons);
        }

        // Dropdowns are position:fixed so the scroll container can't clip them.
        // NOTE: the section has backdrop-blur, which makes it the containing block
        // for fixed children. So we measure the real origin instead of assuming
        // the viewport (0,0).
        const groups = document.querySelectorAll('#desktop-category-scroll [data-category-group]');

        groups.forEach(function (group) {
            const link = group.querySelector(':scope > a');
            const dropdown = group.querySelector(':scope > [data-category-dropdown]');

            if (!link || !dropdown) return;

            function positionDropdown() {
                // reset so we can read the containing-block origin
                dropdown.style.left = '0px';
                dropdown.style.top = '0px';
                const origin = dropdown.getBoundingClientRect();

                const linkRect = link.getBoundingClientRect();
                const width = dropdown.offsetWidth || 240;

                // keep the dropdown inside the viewport (8px margin)
                const viewportLeft = Math.max(8, Math.min(linkRect.left, window.innerWidth - width - 8));

                dropdown.style.left = (viewportLeft - origin.left) + 'px';
                dropdown.style.top = (linkRect.bottom - origin.top) + 'px';
            }

            function isActive() {
                return group.matches(':hover') || group.contains(document.activeElement);
            }

            group.addEventListener('mouseenter', positionDropdown);
            group.addEventListener('focusin', positionDropdown);

            categoryTrack.addEventListener('scroll', function () {
                if (isActive()) positionDropdown();
            }, { passive: true });

            window.addEventListener('resize', function () {
                if (isActive()) positionDropdown();
            });

            // Escape closes the dropdown (for keyboard users)
            group.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && group.contains(document.activeElement)) {
                    document.activeElement.blur();
                }
            });
        });
    }

    /* =====================================================
       MOBILE DRAWER
    ===================================================== */
    const openButton = document.getElementById('open-category-menu');
    const headerCategoryButton = document.getElementById('header-category-toggle');
    const closeButton = document.getElementById('close-category-menu');
    const backdrop = document.getElementById('close-category-backdrop');
    const drawer = document.getElementById('mobile-category-drawer');
    const panel = document.getElementById('mobile-category-panel');

    if (!closeButton || !backdrop || !drawer || !panel) {
        return;
    }

    let closeTimer = null;

    function setExpanded(value) {
        openButton?.setAttribute('aria-expanded', value);
        headerCategoryButton?.setAttribute('aria-expanded', value);
    }

    function openDrawer() {
        clearTimeout(closeTimer); // prevents a pending close from hiding the drawer again

        drawer.classList.remove('hidden');
        drawer.setAttribute('aria-hidden', 'false');
        setExpanded('true');
        document.body.classList.add('overflow-hidden');

        requestAnimationFrame(function () {
            panel.classList.remove('-translate-x-full');
        });
    }

    function closeDrawer() {
        panel.classList.add('-translate-x-full');
        drawer.setAttribute('aria-hidden', 'true');
        setExpanded('false');
        document.body.classList.remove('overflow-hidden');

        clearTimeout(closeTimer);
        closeTimer = setTimeout(function () {
            drawer.classList.add('hidden');
        }, 300);
    }

    openButton?.addEventListener('click', openDrawer);
    headerCategoryButton?.addEventListener('click', openDrawer);
    closeButton.addEventListener('click', closeDrawer);
    backdrop.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !drawer.classList.contains('hidden')) {
            closeDrawer();
        }
    });

    // If the window grows to desktop size while the drawer is open, close it
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024 && !drawer.classList.contains('hidden')) {
            closeDrawer();
        }
    });
});
</script>
@endpush