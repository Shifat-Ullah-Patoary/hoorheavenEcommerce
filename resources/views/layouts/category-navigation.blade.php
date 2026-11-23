<section class="relative z-40 border-b border-rose-100 bg-white shadow-sm" aria-label="Product categories">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Mobile Category Toggle --}}
        <button type="button"
            class="flex w-full items-center justify-between py-3 text-sm font-bold text-slate-700 lg:hidden"
            aria-controls="category-navigation-menu" aria-expanded="false"
            onclick="
        const menu = document.getElementById('category-navigation-menu');
        const isOpen = this.getAttribute('aria-expanded') === 'true';

        this.setAttribute('aria-expanded', String(!isOpen));
        menu.classList.toggle('hidden', isOpen);
        menu.classList.toggle('flex', !isOpen);
    ">

            Browse categories

            <svg class="h-4 w-4 transition-transform" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
            </svg>
        </button>

        {{-- Category Navigation --}}
        <nav id="category-navigation-menu" aria-label="Shop by category"
            class="hidden flex-col gap-1 border-t border-slate-100 py-2
       lg:flex lg:flex-row lg:flex-wrap lg:items-center lg:gap-2
       lg:border-0 lg:py-3">

            {{-- All Products --}}
            <a href="{{ route('home') }}"
                class="shrink-0 rounded-full px-4 py-2.5 text-sm font-bold
                       text-rose-600 transition hover:bg-rose-50">
                Home
            </a>

            @foreach ($navigationCategories as $category)
                <div
                    class="group relative flex w-full flex-wrap items-center gap-1
                            lg:w-auto lg:flex-nowrap">

                    {{-- Main Category --}}
                    <a href="{{ route('categories.show', ['category' => $category->slug]) }}"
                        class="min-w-0 flex-1 break-words rounded-full px-4 py-2.5
                               text-sm font-semibold text-slate-600 transition
                               hover:bg-rose-50 hover:text-rose-600
                               lg:flex-none lg:whitespace-nowrap">

                        {{ $category->name }}
                    </a>

                    {{-- Subcategory Dropdown --}}
                    @if ($category->children->isNotEmpty())
                     <button type="button"
    class="grid h-9 w-9 shrink-0 place-items-center rounded-full
           text-slate-500 transition hover:bg-rose-50
           hover:text-rose-600"
    aria-label="Show {{ $category->name }} subcategories"
    aria-expanded="false"
    onclick="
        const submenu = this.parentElement.querySelector('[data-submenu]');
        const isOpen = this.getAttribute('aria-expanded') === 'true';

        this.setAttribute('aria-expanded', String(!isOpen));

        submenu.classList.toggle('hidden', isOpen);
        submenu.classList.toggle('flex', !isOpen);

        this.querySelector('svg').classList.toggle('rotate-180', !isOpen);
    ">

    <svg class="h-4 w-4 transition-transform"
        fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="m6 9 6 6 6-6" />
    </svg>
</button>

                        <div data-submenu
                            class="hidden w-full flex-col gap-1 rounded-xl
                                   border border-slate-100 bg-white p-2 shadow-xl

                                   lg:absolute lg:left-0 lg:top-full lg:z-50
                                   lg:mt-2 lg:w-64 lg:group-hover:flex
                                   lg:group-focus-within:flex">

                            @foreach ($category->children as $subcategory)
                                <a href="{{ route('categories.show', ['category' => $subcategory->slug]) }}"
                                    class="rounded-lg px-3 py-2.5 text-sm font-medium
                                           text-slate-600 transition hover:bg-rose-50
                                           hover:text-rose-600">

                                    {{ $subcategory->name }}
                                </a>
                            @endforeach

                        </div>
                    @endif

                </div>
            @endforeach

        </nav>
    </div>
</section>
