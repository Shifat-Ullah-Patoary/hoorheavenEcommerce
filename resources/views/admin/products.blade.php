@extends('layouts.admin')

@section('admin-content')

    @php
        // Shared classes so every field looks the same
        $label = 'block text-sm font-semibold text-slate-700';
        $input =
            'mt-1.5 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100';
        $hint = 'mt-1.5 text-xs text-slate-500';
        $btnPrimary =
            'inline-flex items-center justify-center rounded-lg bg-rose-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-300 focus:ring-offset-2';
        $btnDanger =
            'inline-flex items-center justify-center rounded-lg border border-rose-200 bg-white px-4 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-200';

        // Tabs
        $tabs = [
            'header' => 'Header settings',
            'footer' => 'Footer settings',
            'products' => 'Products',
        ];

        // If validation failed, open the tab that holds the failing field
        $errorTab = null;
        if ($errors->any()) {
            $keys = collect($errors->keys());
            $has = fn(array $prefixes) => $keys->contains(
                fn($key) => collect($prefixes)->contains(fn($prefix) => str_starts_with($key, $prefix)),
            );

            $errorTab = $has(['social_links', 'footer_description'])
                ? 'footer'
                : ($has([
                    'company_name', 'delivery_charge', 'delivery_option_mode', 'delivery_option_1_name',
                    'delivery_option_1_charge', 'delivery_option_2_name', 'delivery_option_2_charge',
                    'logo', 'remove_logo', 'hero_title',
                    'header_description', 'hero_description', 'hero_images', 'existing_hero_images',
                ])
                    ? 'header'
                    : 'products');
        }
        $startTab = $errorTab ?? 'header';

        $socialLinks = old('social_links', $siteSettings?->social_links ?? []);
        $socialLinks = is_array($socialLinks) ? $socialLinks : [];
        $socialLinks = array_values(array_filter($socialLinks, 'is_array'));
        $socialLinks = count($socialLinks) > 0 ? $socialLinks : [['name' => '', 'url' => '']];
        $deliveryOptionMode = (int) old('delivery_option_mode', $siteSettings?->delivery_option_mode ?? 1);
    @endphp

    <div class="space-y-6" data-tabs data-error-tab="{{ $errorTab }}">

        {{-- PAGE HEADER --}}
        <header>
            <p class="text-xs font-bold uppercase tracking-[.15em] text-rose-500">Store settings</p>
            <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Manage home page</h1>
            <p class="mt-2 text-slate-500">Update your header, footer and products.</p>
        </header>

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700" role="alert">
                <p class="font-semibold">Please fix the following:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- =====================================================
         TAB BAR
    ====================================================== --}}
        <div class="border-b border-slate-200">
            <div role="tablist" aria-label="Home page settings" class="-mb-px flex gap-1 overflow-x-auto">
                @foreach ($tabs as $tabId => $tabLabel)
                    <button type="button" role="tab" id="tab-{{ $tabId }}" data-tab="{{ $tabId }}"
                        aria-controls="panel-{{ $tabId }}" aria-selected="{{ $tabId === $startTab ? 'true' : 'false' }}"
                        tabindex="{{ $tabId === $startTab ? '0' : '-1' }}"
                        class="inline-flex items-center gap-2 whitespace-nowrap border-b-2 px-4 py-3 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300
                            {{ $tabId === $startTab
                                ? 'border-rose-500 text-rose-600'
                                : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-700' }}">
                        {{ $tabLabel }}
                        @if ($tabId === 'products')
                            <span class="rounded-full bg-rose-50 px-2 py-0.5 text-xs font-bold text-rose-600">
                                {{ $products->count() }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>


        {{-- =====================================================
         HEADER + FOOTER SETTINGS (one form, two tabs)
         Both tabs save together, so nothing is lost when you switch tabs.
    ====================================================== --}}
        <form class="sweet-confirm-form" id="settings-form" enctype="multipart/form-data" method="post"
            action="{{ route('admin.settings.update') }}"
            data-confirm-message="Are you sure you want to save your settings?">
            @csrf
            @method('PUT')

            {{-- ---------- TAB 1: HEADER ---------- --}}
            <section id="panel-header" role="tabpanel" aria-labelledby="tab-header" data-tab-panel="header"
                @if ($startTab !== 'header') hidden @endif
                class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="text-lg font-bold text-slate-900">Header settings</h2>
                    <p class="mt-1 text-sm text-slate-500">Company details, logo, homepage banner and delivery charge.</p>
                </div>

                <div class="space-y-6 p-6">

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="company_name" class="{{ $label }}">Company name (header and footer)</label>
                            <input id="company_name" name="company_name" class="{{ $input }}"
                                value="{{ old('company_name', $siteSettings?->company_name ?? 'Company Name') }}">
                        </div>

                        <fieldset class="md:col-span-2 rounded-xl border border-slate-200 p-4">
                            <legend class="px-2 text-sm font-bold text-slate-700">Number of delivery options</legend>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-3">
                                    <input type="radio" name="delivery_option_mode" value="1"
                                        @checked($deliveryOptionMode === 1) data-delivery-option-mode>
                                    <span class="text-sm font-semibold text-slate-700">1 Delivery Option</span>
                                </label>
                                <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-3">
                                    <input type="radio" name="delivery_option_mode" value="2"
                                        @checked($deliveryOptionMode === 2) data-delivery-option-mode>
                                    <span class="text-sm font-semibold text-slate-700">2 Delivery Options</span>
                                </label>
                            </div>
                        </fieldset>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2" data-delivery-option-one>
                        <div>
                            <label for="delivery_option_1_name" class="{{ $label }}">Delivery option 1 name</label>
                            <input id="delivery_option_1_name" name="delivery_option_1_name" class="{{ $input }}"
                                maxlength="120" required
                                value="{{ old('delivery_option_1_name', $siteSettings?->delivery_option_1_name ?? 'Standard Delivery') }}">
                        </div>
                        <div>
                            <label for="delivery_option_1_charge" class="{{ $label }}">Delivery option 1 charge (৳)</label>
                            <input id="delivery_option_1_charge" name="delivery_option_1_charge" type="number" min="0"
                                step="0.01" max="99999999.99" required class="{{ $input }}"
                                value="{{ old('delivery_option_1_charge', $siteSettings?->delivery_option_1_charge ?? $siteSettings?->delivery_charge ?? 0) }}">
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2" data-delivery-option-two
                        @if ($deliveryOptionMode !== 2) hidden @endif>
                        <div>
                            <label for="delivery_option_2_name" class="{{ $label }}">Delivery option 2 name</label>
                            <input id="delivery_option_2_name" name="delivery_option_2_name" class="{{ $input }}"
                                maxlength="120" @if ($deliveryOptionMode === 2) required @endif
                                value="{{ old('delivery_option_2_name', $siteSettings?->delivery_option_2_name ?? '') }}">
                        </div>
                        <div>
                            <label for="delivery_option_2_charge" class="{{ $label }}">Delivery option 2 charge (৳)</label>
                            <input id="delivery_option_2_charge" name="delivery_option_2_charge" type="number" min="0"
                                step="0.01" max="99999999.99" @if ($deliveryOptionMode === 2) required @endif class="{{ $input }}"
                                value="{{ old('delivery_option_2_charge', $siteSettings?->delivery_option_2_charge ?? 0) }}">
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="hero_title" class="{{ $label }}">Header title</label>
                            <input id="hero_title" name="hero_title" class="{{ $input }}"
                                value="{{ old('hero_title', $siteSettings?->hero_title ?? '') }}">
                        </div>

                        <div>
                            <label for="header_description" class="{{ $label }}">Header company description</label>
                            <input id="header_description" name="header_description" class="{{ $input }}"
                                value="{{ old('header_description', $siteSettings?->header_description) }}">
                        </div>
                    </div>

                    <div>
                        <label for="hero_description" class="{{ $label }}">Homepage banner description</label>
                        <textarea id="hero_description" name="hero_description" rows="3" class="{{ $input }}">{{ old('hero_description', $siteSettings?->hero_description ?? '') }}</textarea>
                    </div>

                    {{-- LOGO MANAGER --}}
                    <div class="border-t border-slate-100 pt-6" data-logo-manager>

                        <div>
                            <h3 class="text-base font-bold text-slate-900">Company logo</h3>
                            <p class="{{ $hint }}">
                                Upload your company logo. It will appear in the website header instead of the default
                                heart icon.
                            </p>
                        </div>

                        <div
                            class="mt-4 flex flex-col gap-5 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center">

                            {{-- Logo preview --}}
                            <div
                                class="flex h-28 w-40 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white p-3">
                                <img data-logo-preview
                                    src="{{ $siteSettings?->logo ? asset('storage/' . $siteSettings->logo) : '' }}"
                                    alt="Company logo preview"
                                    class="{{ $siteSettings?->logo ? '' : 'hidden' }} max-h-full max-w-full object-contain">

                                <div data-logo-placeholder
                                    class="{{ $siteSettings?->logo ? 'hidden' : '' }} text-center">
                                    <span class="text-3xl text-rose-400">♡</span>
                                    <p class="mt-1 text-xs text-slate-400">No logo uploaded</p>
                                </div>
                            </div>

                            {{-- Upload controls --}}
                            <div class="min-w-0 flex-1">
                                <label for="logo" class="{{ $label }}">Upload or replace logo</label>

                                <input type="file" name="logo" id="logo"
                                    accept="image/png,image/jpeg,image/webp" data-logo-input
                                    class="mt-2 block w-full rounded-lg border border-dashed border-slate-300 bg-white px-3 py-3 text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-rose-100 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-rose-600 hover:file:bg-rose-200">

                                <p class="{{ $hint }}">
                                    PNG, JPG, JPEG or WebP. Maximum size: 2 MB. Transparent PNG logos are recommended.
                                </p>

                                <p data-logo-filename class="mt-2 text-xs font-medium text-emerald-600"></p>

                                @if ($siteSettings?->logo)
                                    <label
                                        class="mt-3 inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-rose-600">
                                        <input type="checkbox" name="remove_logo" value="1" data-remove-logo
                                            class="rounded border-slate-300 text-rose-500 focus:ring-rose-400">
                                        Remove current logo
                                    </label>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- HOMEPAGE BANNER IMAGES --}}
                    <section class="border-t border-slate-100 pt-6" data-hero-image-manager>
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Homepage banner images</h3>
                                <p class="{{ $hint }}">Manage the images in your homepage slider. Reorder, hide, or
                                    remove saved images, or add new ones.</p>
                            </div>
                            <span id="hero-image-counter"
                                class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                {{ $heroSlides->count() }} / 10 images
                            </span>
                        </div>

                        <input type="hidden" name="hero_images_manager_present" value="1">

                        <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <label for="hero_images" class="block text-sm font-semibold text-slate-800">Add banner
                                images</label>
                            <p class="mt-1 text-xs text-slate-500">JPG, PNG, or WebP. Up to 5 MB each and 10 images
                                total.</p>
                            <input id="hero_images" name="hero_images[]" type="file" multiple
                                accept="image/jpeg,image/png,image/webp"
                                class="mt-3 block w-full rounded-lg border border-dashed border-slate-300 bg-white px-3 py-4 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-rose-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-rose-600 hover:border-rose-300 hover:file:bg-rose-200">
                            <p class="mt-2 text-xs text-slate-500" data-hero-image-remaining></p>
                        </div>

                        <div class="mt-6">
                            <h4 class="text-sm font-semibold text-slate-800">Saved images</h4>
                            <p class="mt-1 text-xs text-slate-500">Use the arrows to change slide order. Hidden images
                                stay saved but won't appear in the homepage slider.</p>

                            <ul id="hero-saved-images"
                                class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
                                @forelse ($heroSlides as $slide)
                                    <li class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
                                        data-saved-hero-image>
                                        <input type="hidden" name="existing_hero_images[]" value="{{ $slide->id }}">
                                        <img src="{{ asset('storage/' . $slide->image) }}"
                                            alt="Homepage banner {{ $loop->iteration }}"
                                            class="h-28 w-full bg-slate-100 object-cover">
                                        <div class="space-y-3 p-3">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-xs font-semibold text-slate-600"
                                                    data-hero-image-number>Image {{ $loop->iteration }}</span>
                                                <label
                                                    class="inline-flex items-center gap-2 text-xs font-medium text-slate-600">
                                                    <input type="checkbox" name="existing_hero_images_active[]"
                                                        value="{{ $slide->id }}" @checked($slide->is_active)
                                                        class="rounded border-slate-300 text-rose-500 focus:ring-rose-400">
                                                    Show on homepage
                                                </label>
                                            </div>
                                            <div class="flex items-center justify-between gap-2">
                                                <div class="flex gap-1">
                                                    <button type="button" data-move-hero-image="up"
                                                        class="rounded-md border border-slate-200 px-2 py-1 text-xs font-semibold text-slate-600 transition hover:border-rose-200 hover:text-rose-600"
                                                        aria-label="Move image {{ $loop->iteration }} earlier">Up</button>
                                                    <button type="button" data-move-hero-image="down"
                                                        class="rounded-md border border-slate-200 px-2 py-1 text-xs font-semibold text-slate-600 transition hover:border-rose-200 hover:text-rose-600"
                                                        aria-label="Move image {{ $loop->iteration }} later">Down</button>
                                                </div>
                                                <button type="button" data-remove-hero-image
                                                    class="rounded-md px-2 py-1 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">
                                                    Remove
                                                </button>
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <li class="col-span-full rounded-xl border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500"
                                        data-no-saved-hero-images>
                                        No homepage banner images yet. Add images above to get started.
                                    </li>
                                @endforelse
                            </ul>
                        </div>

                        <div class="mt-6" data-new-hero-images-section hidden>
                            <h4 class="text-sm font-semibold text-slate-800">New images to add</h4>
                            <ul id="hero-file-list" class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
                            </ul>
                        </div>
                    </section>
                </div>

                <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4">
                    <p class="hidden text-xs text-slate-500 sm:block">Header and footer settings are saved together.</p>
                    <button type="submit" class="{{ $btnPrimary }} ml-auto">Save settings</button>
                </div>
            </section>


            {{-- ---------- TAB 2: FOOTER ---------- --}}
            <section id="panel-footer" role="tabpanel" aria-labelledby="tab-footer" data-tab-panel="footer"
                @if ($startTab !== 'footer') hidden @endif
                class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="text-lg font-bold text-slate-900">Footer settings</h2>
                    <p class="mt-1 text-sm text-slate-500">Footer description and social media links.</p>
                </div>

                <div class="space-y-6 p-6">

                    <div>
                        <label for="footer_description" class="{{ $label }}">Footer company description</label>
                        <textarea id="footer_description" name="footer_description" rows="3" maxlength="1000"
                            class="{{ $input }}">{{ old('footer_description', $siteSettings?->footer_description ?? "Thoughtfully selected baby essentials for your little one's comfort, care and happiness.") }}</textarea>
                    </div>

                    <div class="border-t border-slate-100 pt-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Social media links</h3>
                                <p class="{{ $hint }}">Add a platform name and its full https:// or http:// URL.
                                </p>
                            </div>
                            <button type="button" id="add-social-link" class="{{ $btnDanger }}">Add social link</button>
                        </div>

                        <input type="hidden" name="social_links_present" value="1">
                        <div id="social-links" class="mt-4 space-y-3" data-next-index="{{ count($socialLinks) }}">
                            @foreach ($socialLinks as $index => $socialLink)
                                <div class="grid gap-3 rounded-xl border border-slate-200 p-4 sm:grid-cols-[1fr_2fr_auto]"
                                    data-social-link-row>
                                    <div>
                                        <label for="social-link-name-{{ $loop->index }}"
                                            class="{{ $label }}">Platform</label>
                                        <input id="social-link-name-{{ $loop->index }}"
                                            name="social_links[{{ $loop->index }}][name]" class="{{ $input }}"
                                            maxlength="80"
                                            value="{{ is_scalar($socialLink['name'] ?? null) ? $socialLink['name'] : '' }}"
                                            placeholder="e.g. Facebook">
                                    </div>
                                    <div>
                                        <label for="social-link-url-{{ $loop->index }}"
                                            class="{{ $label }}">URL</label>
                                        <input id="social-link-url-{{ $loop->index }}"
                                            name="social_links[{{ $loop->index }}][url]" type="url"
                                            class="{{ $input }}" maxlength="2048"
                                            value="{{ is_scalar($socialLink['url'] ?? null) ? $socialLink['url'] : '' }}"
                                            placeholder="https://example.com/your-page">
                                    </div>
                                    <div class="flex items-end">
                                        <button type="button" data-remove-social-link
                                            class="{{ $btnDanger }}">Remove</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <template id="social-link-template">
                            <div class="grid gap-3 rounded-xl border border-slate-200 p-4 sm:grid-cols-[1fr_2fr_auto]"
                                data-social-link-row>
                                <div>
                                    <label for="social-link-name-__INDEX__" class="{{ $label }}">Platform</label>
                                    <input id="social-link-name-__INDEX__" name="social_links[__INDEX__][name]"
                                        class="{{ $input }}" maxlength="80" placeholder="e.g. Facebook">
                                </div>
                                <div>
                                    <label for="social-link-url-__INDEX__" class="{{ $label }}">URL</label>
                                    <input id="social-link-url-__INDEX__" name="social_links[__INDEX__][url]"
                                        type="url" class="{{ $input }}" maxlength="2048"
                                        placeholder="https://example.com/your-page">
                                </div>
                                <div class="flex items-end">
                                    <button type="button" data-remove-social-link
                                        class="{{ $btnDanger }}">Remove</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4">
                    <p class="hidden text-xs text-slate-500 sm:block">Header and footer settings are saved together.</p>
                    <button type="submit" class="{{ $btnPrimary }} ml-auto">Save settings</button>
                </div>
            </section>
        </form>


        {{-- =====================================================
         TAB 3: PRODUCTS
    ====================================================== --}}
        <div id="panel-products" role="tabpanel" aria-labelledby="tab-products" data-tab-panel="products"
            @if ($startTab !== 'products') hidden @endif class="space-y-8">

            {{-- ADD PRODUCT --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="text-lg font-bold text-slate-900">Add a product</h2>
                    <p class="mt-1 text-sm text-slate-500">New products appear at the top of your home page.</p>
                </div>

                <form class="sweet-confirm-form" enctype="multipart/form-data" method="post"
                    action="{{ route('admin.products.store') }}"
                    data-confirm-message="Are you sure you want to add this product?">
                    @csrf

                    <div class="grid gap-4 p-6 md:grid-cols-2 md:items-end xl:grid-cols-3">
                        @include('admin.product-fields')
                    </div>

                    <div class="flex justify-end border-t border-slate-100 bg-slate-50 px-6 py-4">
                        <button type="submit" class="{{ $btnPrimary }}">Add product</button>
                    </div>
                </form>
            </section>


            {{-- CURRENT PRODUCTS --}}
            <section>

                <div class="mb-4 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Current products</h2>
                        <p class="mt-1 text-sm text-slate-500">Edit details, or remove a product from your shop.</p>
                    </div>
                    <span class="rounded-full bg-rose-50 px-3 py-1 text-sm font-semibold text-rose-600">
                        {{ $products->count() }}
                        {{ \Illuminate\Support\Str::plural('product', $products->count()) }}
                    </span>
                </div>

                {{-- Search products by name --}}
                <div class="mb-4">
                    <div class="relative max-w-md">
                        <input type="search" id="productSearch" placeholder="Search product by name..."
                            class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-4 text-sm text-slate-700 shadow-sm outline-none transition focus:border-rose-400 focus:ring-4 focus:ring-rose-50">

                        <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16 16 4 4"></path>
                        </svg>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse ($products as $product)
                        <article data-product-name="{{ strtolower($product->name) }}"
                            class="product-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                            {{-- Update form --}}
                            <form id="product-update-{{ $product->id }}"
                                class="sweet-confirm-form ajax-product-update" enctype="multipart/form-data"
                                method="post" action="{{ route('admin.products.update', $product) }}"
                                data-confirm-message="Are you sure you want to save these product changes?">
                                @csrf
                                @method('PUT')

                                <div class="flex flex-col gap-5 p-6 lg:flex-row">

                                    {{-- Thumbnails --}}
                                    <div class="flex shrink-0 flex-wrap gap-2 lg:w-44">
                                        @forelse ($product->imageGallery() as $image)
                                            <img src="{{ filter_var($image, FILTER_VALIDATE_URL) ? $image : asset('storage/' . $image) }}"
                                                alt="{{ $product->name }}"
                                                class="h-16 w-16 rounded-xl border border-slate-200 bg-slate-100 object-cover">
                                        @empty
                                            <div
                                                class="grid h-16 w-16 place-items-center rounded-xl border border-slate-200 bg-slate-100 text-2xl text-slate-300">
                                                ✦</div>
                                        @endforelse
                                    </div>

                                    <div class="grid flex-1 gap-4 md:grid-cols-2 md:items-end xl:grid-cols-3">
                                        @include('admin.product-fields', ['product' => $product])
                                    </div>
                                </div>
                            </form>

                            {{-- Action buttons --}}
                            <div
                                class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 bg-slate-50 px-6 py-3">

                                <button type="submit" form="product-update-{{ $product->id }}"
                                    class="{{ $btnPrimary }}">
                                    Save changes
                                </button>

                                <form id="product-delete-{{ $product->id }}" class="sweet-confirm-form"
                                    method="post" action="{{ route('admin.products.delete', $product) }}"
                                    data-action-type="delete"
                                    data-confirm-message="This product will be permanently deleted. You cannot undo this action.">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="{{ $btnDanger }}">Delete product</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                            <p class="font-semibold text-slate-700">No products yet</p>
                            <p class="mt-1 text-sm text-slate-500">Add your first product above and it will show on
                                the home page.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

    </div>

@endsection


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* =====================================================
               TABS (Header / Footer / Products)
            ===================================================== */
            const tabsRoot = document.querySelector('[data-tabs]');
            const tabButtons = Array.from(document.querySelectorAll('[data-tab]'));
            const tabPanels = Array.from(document.querySelectorAll('[data-tab-panel]'));
            const settingsForm = document.getElementById('settings-form');
            const tabNames = tabButtons.map(button => button.dataset.tab);
            const activeClasses = ['border-rose-500', 'text-rose-600'];
            const inactiveClasses = ['border-transparent', 'text-slate-500', 'hover:border-slate-300',
                'hover:text-slate-700'
            ];

            function activateTab(name, options = {}) {
                if (!tabNames.includes(name)) {
                    name = tabNames[0];
                }

                tabButtons.forEach(button => {
                    const isActive = button.dataset.tab === name;

                    button.setAttribute('aria-selected', String(isActive));
                    button.tabIndex = isActive ? 0 : -1;
                    button.classList.remove(...(isActive ? inactiveClasses : activeClasses));
                    button.classList.add(...(isActive ? activeClasses : inactiveClasses));

                    if (isActive && options.focus) {
                        button.focus();
                    }
                });

                tabPanels.forEach(panel => {
                    panel.hidden = panel.dataset.tabPanel !== name;
                });

                try {
                    sessionStorage.setItem('homeSettingsTab', name);
                } catch (error) {}

                history.replaceState(null, '', '#' + name);
            }

            if (tabsRoot && tabButtons.length) {
                // Priority: failed validation > URL hash > last tab used > first tab
                let savedTab = null;

                try {
                    savedTab = sessionStorage.getItem('homeSettingsTab');
                } catch (error) {}

                activateTab(
                    tabsRoot.dataset.errorTab ||
                    location.hash.slice(1) ||
                    savedTab ||
                    tabNames[0]
                );

                tabButtons.forEach((button, index) => {
                    button.addEventListener('click', () => activateTab(button.dataset.tab));

                    // Arrow keys / Home / End move between tabs
                    button.addEventListener('keydown', event => {
                        const keys = {
                            ArrowRight: (index + 1) % tabButtons.length,
                            ArrowLeft: (index - 1 + tabButtons.length) % tabButtons.length,
                            Home: 0,
                            End: tabButtons.length - 1
                        };

                        if (event.key in keys) {
                            event.preventDefault();
                            activateTab(tabButtons[keys[event.key]].dataset.tab, {
                                focus: true
                            });
                        }
                    });
                });

                // If the browser blocks a save because a hidden field is invalid
                // (for example a bad social URL), jump to the tab that holds it.
                if (settingsForm) {
                    settingsForm.addEventListener('invalid', event => {
                        const panel = event.target.closest('[data-tab-panel]');

                        if (panel && panel.hidden) {
                            activateTab(panel.dataset.tabPanel);
                        }
                    }, true);
                }
            }


            /* =====================================================
               DELIVERY OPTIONS
            ===================================================== */
            const deliveryModeInputs = Array.from(document.querySelectorAll('[data-delivery-option-mode]'));
            const deliveryOptionTwo = document.querySelector('[data-delivery-option-two]');
            const deliveryOptionTwoName = document.getElementById('delivery_option_2_name');
            const deliveryOptionTwoCharge = document.getElementById('delivery_option_2_charge');

            function updateDeliveryOptionVisibility() {
                const selectedMode = deliveryModeInputs.find(input => input.checked);
                const showTwoOptions = selectedMode?.value === '2';

                if (deliveryOptionTwo) {
                    deliveryOptionTwo.hidden = !showTwoOptions;
                }

                if (deliveryOptionTwoName) {
                    deliveryOptionTwoName.required = showTwoOptions;
                }

                if (deliveryOptionTwoCharge) {
                    deliveryOptionTwoCharge.required = showTwoOptions;
                }
            }

            deliveryModeInputs.forEach(input => input.addEventListener('change', updateDeliveryOptionVisibility));
            updateDeliveryOptionVisibility();


            /* =====================================================
               COMPANY LOGO MANAGER
            ===================================================== */
            const logoInput = document.querySelector('[data-logo-input]');
            const logoPreview = document.querySelector('[data-logo-preview]');
            const logoPlaceholder = document.querySelector('[data-logo-placeholder]');
            const logoFilename = document.querySelector('[data-logo-filename]');
            const removeLogoCheckbox = document.querySelector('[data-remove-logo]');

            if (logoInput && logoPreview && logoPlaceholder) {

                let logoPreviewUrl = null;

                logoInput.addEventListener('change', function() {

                    const file = this.files[0];

                    if (!file) return;

                    if (logoPreviewUrl) {
                        URL.revokeObjectURL(logoPreviewUrl);
                    }

                    logoPreviewUrl = URL.createObjectURL(file);

                    logoPreview.src = logoPreviewUrl;
                    logoPreview.classList.remove('hidden');
                    logoPlaceholder.classList.add('hidden');

                    if (logoFilename) {
                        logoFilename.textContent = file.name;
                    }

                    // New upload cancels logo removal
                    if (removeLogoCheckbox) {
                        removeLogoCheckbox.checked = false;
                    }
                });

                // If removal is selected, clear the new upload
                if (removeLogoCheckbox) {
                    removeLogoCheckbox.addEventListener('change', function() {

                        if (this.checked) {

                            logoInput.value = '';

                            if (logoPreviewUrl) {
                                URL.revokeObjectURL(logoPreviewUrl);
                                logoPreviewUrl = null;
                            }

                            logoPreview.removeAttribute('src');
                            logoPreview.classList.add('hidden');
                            logoPlaceholder.classList.remove('hidden');

                            if (logoFilename) {
                                logoFilename.textContent = '';
                            }
                        }
                    });
                }
            }


            /* =====================================================
               NORMAL FORM CONFIRMATIONS
            ===================================================== */
            document.querySelectorAll('.sweet-confirm-form:not(.ajax-product-update)').forEach(form => {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();

                    const isDelete = form.dataset.actionType === 'delete';

                    Swal.fire({
                        title: isDelete ? 'Are you sure?' : 'Confirm your action?',
                        text: form.dataset.confirmMessage,
                        icon: isDelete ? 'warning' : 'question',
                        showCancelButton: true,
                        confirmButtonColor: isDelete ? '#e11d48' : '#f43f5e',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: isDelete ? 'Yes, delete it!' : 'Yes, continue',
                        cancelButtonText: 'Cancel',
                        reverseButtons: true
                    }).then(result => {
                        if (result.isConfirmed) {
                            HTMLFormElement.prototype.submit.call(form);
                        }
                    });
                });
            });


            /* =====================================================
               AJAX PRODUCT UPDATES
            ===================================================== */
            document.querySelectorAll('.ajax-product-update').forEach(form => {

                form.addEventListener('submit', async function(event) {
                    event.preventDefault();

                    const result = await Swal.fire({
                        title: 'Save product changes?',
                        text: 'Are you sure you want to update this product?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#f43f5e',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Yes, save changes',
                        cancelButtonText: 'Cancel',
                        reverseButtons: true
                    });

                    if (!result.isConfirmed) {
                        return;
                    }

                    Swal.fire({
                        title: 'Updating product...',
                        text: 'Please wait.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => Swal.showLoading()
                    });

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: new FormData(form)
                        });

                        const data = await response.json();

                        if (!response.ok) {

                            // Laravel validation errors
                            if (response.status === 422 && data.errors) {
                                const errorMessages = Object.values(data.errors).flat();

                                throw new Error(errorMessages.join('\n'));
                            }

                            throw new Error(data.message || 'Something went wrong.');
                        }

                        // Update the product name used by the search bar
                        const productCard = form.closest('.product-card');

                        if (productCard && data.product) {
                            productCard.dataset.productName = data.product.name.toLowerCase();
                        }

                        // The page reloads and reopens on the Products tab
                        Swal.fire({
                            title: 'Updated!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonColor: '#f43f5e'
                        }).then(() => window.location.reload());

                    } catch (error) {

                        Swal.fire({
                            title: 'Update failed!',
                            text: error.message || 'Please try again.',
                            icon: 'error',
                            confirmButtonColor: '#f43f5e'
                        });
                    }
                });
            });


            /* =====================================================
               PRODUCT IMAGE MANAGER
               (runs once per manager; it used to sit inside the
               AJAX forEach above, which attached its listeners
               once per product)
            ===================================================== */
            document.querySelectorAll('[data-product-image-manager]').forEach(manager => {

                const coverInput = manager.querySelector('[data-cover-input]');
                const coverPreview = manager.querySelector('[data-cover-preview]');
                const coverPlaceholder = manager.querySelector('[data-cover-placeholder]');
                const coverFilename = manager.querySelector('[data-cover-filename]');
                const removeCoverButton = manager.querySelector('[data-remove-cover]');
                const removeCoverInput = manager.querySelector('[data-remove-cover-input]');

                const galleryInput = manager.querySelector('[data-gallery-input]');
                const existingGallery = manager.querySelector('[data-existing-gallery]');
                const newGallery = manager.querySelector('[data-new-gallery]');
                const galleryCounter = manager.querySelector('[data-gallery-counter]');
                const noExistingImages = manager.querySelector('[data-no-existing-images]');
                const noNewImages = manager.querySelector('[data-no-new-images]');

                const galleryLimit = Number(manager.dataset.galleryLimit || 8);

                let selectedFiles = [];
                let coverPreviewUrl = null;
                const originalCoverUrl = coverPreview.getAttribute('src') || '';
                let coverWasReplaced = false;

                function existingImageCount() {
                    return existingGallery.querySelectorAll('[data-existing-gallery-item]').length;
                }

                function updateGalleryCounter() {
                    const total = existingImageCount() + selectedFiles.length;

                    galleryCounter.textContent = `${total} / ${galleryLimit} images`;

                    galleryCounter.classList.toggle('bg-rose-100', total <= galleryLimit);
                    galleryCounter.classList.toggle('text-rose-700', total <= galleryLimit);
                    galleryCounter.classList.toggle('bg-red-100', total > galleryLimit);
                    galleryCounter.classList.toggle('text-red-700', total > galleryLimit);

                    noExistingImages.classList.toggle('hidden', existingImageCount() > 0);
                    noNewImages.classList.toggle('hidden', selectedFiles.length > 0);
                }

                function updateExistingGalleryOrder() {
                    const items = Array.from(existingGallery.querySelectorAll(
                        '[data-existing-gallery-item]'));

                    items.forEach((item, index) => {
                        const moveUpButton = item.querySelector('[data-move-gallery-image="up"]');
                        const moveDownButton = item.querySelector('[data-move-gallery-image="down"]');

                        moveUpButton.disabled = index === 0;
                        moveDownButton.disabled = index === items.length - 1;
                        moveUpButton.classList.toggle('opacity-40', moveUpButton.disabled);
                        moveDownButton.classList.toggle('opacity-40', moveDownButton.disabled);
                        moveUpButton.setAttribute('aria-label',
                            `Move gallery image ${index + 1} earlier`);
                        moveDownButton.setAttribute('aria-label',
                            `Move gallery image ${index + 1} later`);
                    });
                }

                function updateGalleryInput() {
                    const transfer = new DataTransfer();

                    selectedFiles.forEach(file => {
                        transfer.items.add(file);
                    });

                    galleryInput.files = transfer.files;
                }

                function renderNewGallery() {

                    newGallery.innerHTML = '';

                    selectedFiles.forEach((file, index) => {

                        const imageUrl = URL.createObjectURL(file);

                        const item = document.createElement('div');

                        item.className =
                            'group relative overflow-hidden rounded-xl border border-rose-200 bg-white';

                        const image = document.createElement('img');

                        image.src = imageUrl;
                        image.alt = file.name;
                        image.className = 'h-28 w-full object-cover';

                        image.onload = () => URL.revokeObjectURL(imageUrl);

                        const removeButton = document.createElement('button');

                        removeButton.type = 'button';
                        removeButton.innerHTML = '&times;';
                        removeButton.setAttribute('aria-label', 'Remove selected image');

                        removeButton.className =
                            'absolute right-2 top-2 flex h-7 w-7 items-center justify-center rounded-full bg-red-600 text-lg font-bold text-white shadow-md transition hover:bg-red-700';

                        const footer = document.createElement('div');
                        const filename = document.createElement('span');
                        const moveButtons = document.createElement('div');

                        footer.className =
                            'flex items-center justify-between gap-2 border-t border-slate-100 px-2 py-2';

                        filename.className = 'min-w-0 truncate text-[11px] text-slate-500';
                        filename.textContent = file.name;

                        moveButtons.className = 'flex shrink-0 gap-1';

                        ['up', 'down'].forEach(direction => {
                            const moveButton = document.createElement('button');

                            moveButton.type = 'button';
                            moveButton.textContent = direction === 'up' ? 'Up' : 'Down';
                            moveButton.disabled = direction === 'up' ?
                                index === 0 :
                                index === selectedFiles.length - 1;
                            moveButton.setAttribute(
                                'aria-label',
                                `Move selected image ${direction === 'up' ? 'earlier' : 'later'}`
                            );
                            moveButton.className =
                                'rounded border border-slate-200 px-1.5 py-1 text-[10px] font-semibold text-slate-600 transition hover:border-rose-200 hover:text-rose-600 disabled:opacity-40';
                            moveButton.addEventListener('click', () => {
                                const targetIndex = direction === 'up' ? index - 1 :
                                    index + 1;

                                if (targetIndex < 0 || targetIndex >= selectedFiles
                                    .length) {
                                    return;
                                }

                                [selectedFiles[index], selectedFiles[targetIndex]] = [
                                    selectedFiles[targetIndex], selectedFiles[index]
                                ];
                                updateGalleryInput();
                                renderNewGallery();
                            });

                            moveButtons.appendChild(moveButton);
                        });

                        footer.append(filename, moveButtons);

                        removeButton.addEventListener('click', () => {

                            selectedFiles.splice(index, 1);

                            updateGalleryInput();
                            renderNewGallery();
                            updateGalleryCounter();
                        });

                        item.append(image, removeButton, footer);

                        newGallery.appendChild(item);
                    });

                    updateGalleryCounter();
                }


                /* ---------- Cover image preview ---------- */
                coverInput.addEventListener('change', function() {

                    const file = this.files[0];

                    if (!file) return;

                    if (coverPreviewUrl) {
                        URL.revokeObjectURL(coverPreviewUrl);
                    }

                    coverPreviewUrl = URL.createObjectURL(file);

                    coverPreview.src = coverPreviewUrl;
                    coverPreview.classList.remove('hidden');
                    coverPlaceholder.classList.add('hidden');

                    coverFilename.textContent = file.name;

                    // A new cover image replaces the old one.
                    removeCoverInput.checked = false;
                    coverWasReplaced = true;
                });


                removeCoverButton.addEventListener('click', () => {

                    coverInput.value = '';

                    if (coverPreviewUrl) {
                        URL.revokeObjectURL(coverPreviewUrl);
                        coverPreviewUrl = null;
                    }

                    if (coverWasReplaced && originalCoverUrl) {

                        // Restore the original saved cover.
                        coverPreview.src = originalCoverUrl;
                        coverPreview.classList.remove('hidden');
                        coverPlaceholder.classList.add('hidden');

                        coverFilename.textContent = 'Current cover image';
                        removeCoverInput.checked = false;

                    } else {

                        coverPreview.removeAttribute('src');
                        coverPreview.classList.add('hidden');
                        coverPlaceholder.classList.remove('hidden');

                        coverFilename.textContent = 'No image selected';

                        // Only remove the saved image if there was one.
                        removeCoverInput.checked = Boolean(originalCoverUrl);
                    }

                    coverWasReplaced = false;
                });


                /* ---------- Add gallery images ---------- */
                galleryInput.addEventListener('change', function() {

                    const incomingFiles = Array.from(this.files);

                    const availableSlots =
                        galleryLimit - existingImageCount() - selectedFiles.length;

                    if (availableSlots <= 0) {

                        this.value = '';
                        updateGalleryInput();

                        Swal.fire({
                            title: 'Gallery limit reached',
                            text: `You can keep a maximum of ${galleryLimit} gallery images.`,
                            icon: 'warning',
                            confirmButtonColor: '#f43f5e'
                        });

                        return;
                    }

                    const validFiles = incomingFiles.filter(file => {

                        const isDuplicate = selectedFiles.some(existing =>
                            existing.name === file.name &&
                            existing.size === file.size &&
                            existing.lastModified === file.lastModified
                        );

                        return !isDuplicate;
                    });

                    const acceptedFiles = validFiles.slice(0, availableSlots);

                    selectedFiles.push(...acceptedFiles);

                    if (validFiles.length > availableSlots) {

                        Swal.fire({
                            title: 'Gallery limit reached',
                            text: `Only ${availableSlots} more image(s) can be added.`,
                            icon: 'warning',
                            confirmButtonColor: '#f43f5e'
                        });
                    }

                    this.value = '';
                    updateGalleryInput();
                    renderNewGallery();
                });


                /* ---------- Remove / reorder saved gallery images ---------- */
                existingGallery.addEventListener('click', event => {

                    const removeButton = event.target.closest('[data-remove-existing-image]');
                    const moveButton = event.target.closest('[data-move-gallery-image]');

                    if (removeButton) {
                        removeButton.closest('[data-existing-gallery-item]').remove();
                        updateExistingGalleryOrder();
                        updateGalleryCounter();

                        return;
                    }

                    if (!moveButton) {
                        return;
                    }

                    const items = Array.from(existingGallery.querySelectorAll(
                        '[data-existing-gallery-item]'));
                    const item = moveButton.closest('[data-existing-gallery-item]');
                    const index = items.indexOf(item);

                    if (moveButton.dataset.moveGalleryImage === 'up' && index > 0) {
                        existingGallery.insertBefore(item, items[index - 1]);
                    } else if (moveButton.dataset.moveGalleryImage === 'down' && index < items.length -
                        1) {
                        existingGallery.insertBefore(items[index + 1], item);
                    }

                    updateExistingGalleryOrder();
                });


                updateExistingGalleryOrder();
                updateGalleryCounter();
            });


            /* =====================================================
               HOMEPAGE BANNER IMAGES
            ===================================================== */
            const heroManager = document.querySelector('[data-hero-image-manager]');
            const heroInput = document.getElementById('hero_images');
            const savedHeroImages = document.getElementById('hero-saved-images');
            const newHeroImages = document.getElementById('hero-file-list');
            const newHeroImagesSection = document.querySelector('[data-new-hero-images-section]');
            const heroImageCounter = document.getElementById('hero-image-counter');
            const heroImageRemaining = document.querySelector('[data-hero-image-remaining]');

            if (heroManager && heroInput && savedHeroImages && newHeroImages && heroImageCounter &&
                heroImageRemaining) {
                let selectedHeroFiles = [];

                function savedHeroImageItems() {
                    return Array.from(savedHeroImages.querySelectorAll('[data-saved-hero-image]'));
                }

                function renderSavedHeroState() {
                    const savedItems = savedHeroImageItems();
                    const existingPlaceholder = savedHeroImages.querySelector('[data-no-saved-hero-images]');

                    if (savedItems.length === 0 && !existingPlaceholder) {
                        const placeholder = document.createElement('li');
                        placeholder.className =
                            'col-span-full rounded-xl border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500';
                        placeholder.dataset.noSavedHeroImages = '';
                        placeholder.textContent = 'No homepage banner images yet. Add images above to get started.';
                        savedHeroImages.appendChild(placeholder);
                    } else if (savedItems.length > 0 && existingPlaceholder) {
                        existingPlaceholder.remove();
                    }

                    savedItems.forEach((item, index) => {
                        const moveUpButton = item.querySelector('[data-move-hero-image="up"]');
                        const moveDownButton = item.querySelector('[data-move-hero-image="down"]');

                        item.querySelector('[data-hero-image-number]').textContent = `Image ${index + 1}`;
                        moveUpButton.disabled = index === 0;
                        moveDownButton.disabled = index === savedItems.length - 1;
                        moveUpButton.setAttribute('aria-label', `Move image ${index + 1} earlier`);
                        moveDownButton.setAttribute('aria-label', `Move image ${index + 1} later`);
                        moveUpButton.classList.toggle('opacity-40', moveUpButton.disabled);
                        moveDownButton.classList.toggle('opacity-40', moveDownButton.disabled);
                    });
                }

                function updateHeroImageCounter() {
                    const total = savedHeroImageItems().length + selectedHeroFiles.length;
                    const remaining = Math.max(0, 10 - total);

                    heroImageCounter.textContent = `${total} / 10 images`;
                    heroImageRemaining.textContent = remaining > 0 ?
                        `${remaining} image${remaining === 1 ? '' : 's'} available.` :
                        'Image limit reached. Remove an image before adding more.';
                    heroImageRemaining.classList.toggle('text-rose-600', remaining === 0);
                    heroImageRemaining.classList.toggle('text-slate-500', remaining > 0);
                }

                function updateHeroInputFiles() {
                    const transfer = new DataTransfer();

                    selectedHeroFiles.forEach(file => transfer.items.add(file));
                    heroInput.files = transfer.files;
                }

                function renderNewHeroImages() {
                    newHeroImages.innerHTML = '';
                    newHeroImagesSection.hidden = selectedHeroFiles.length === 0;

                    selectedHeroFiles.forEach((file, index) => {
                        const item = document.createElement('li');
                        const image = document.createElement('img');
                        const imageUrl = URL.createObjectURL(file);
                        const removeButton = document.createElement('button');
                        const filename = document.createElement('p');

                        item.className = 'overflow-hidden rounded-xl border border-rose-200 bg-white shadow-sm';
                        image.src = imageUrl;
                        image.alt = file.name;
                        image.className = 'h-28 w-full object-cover';
                        image.onload = () => URL.revokeObjectURL(imageUrl);

                        removeButton.type = 'button';
                        removeButton.dataset.removeNewHeroImage = String(index);
                        removeButton.className =
                            'w-full border-t border-slate-100 px-3 py-2 text-left text-xs font-semibold text-rose-600 transition hover:bg-rose-50';
                        removeButton.textContent = 'Remove selected image';

                        filename.className = 'truncate px-3 pt-2 text-xs text-slate-500';
                        filename.textContent = file.name;

                        item.append(image, filename, removeButton);
                        newHeroImages.appendChild(item);
                    });

                    updateHeroImageCounter();
                }

                heroInput.addEventListener('change', function() {
                    const incomingFiles = Array.from(this.files);
                    const availableSlots = Math.max(0, 10 - savedHeroImageItems().length - selectedHeroFiles
                        .length);
                    const uniqueFiles = incomingFiles.filter(file => !selectedHeroFiles.some(selectedFile =>
                        selectedFile.name === file.name &&
                        selectedFile.size === file.size &&
                        selectedFile.lastModified === file.lastModified
                    ));

                    selectedHeroFiles.push(...uniqueFiles.slice(0, availableSlots));

                    if (uniqueFiles.length > availableSlots) {
                        Swal.fire({
                            title: 'Image limit reached',
                            text: `Only ${availableSlots} more image${availableSlots === 1 ? '' : 's'} can be added.`,
                            icon: 'warning',
                            confirmButtonColor: '#f43f5e'
                        });
                    }

                    this.value = '';
                    updateHeroInputFiles();
                    renderNewHeroImages();
                });

                newHeroImages.addEventListener('click', event => {
                    const removeButton = event.target.closest('[data-remove-new-hero-image]');

                    if (!removeButton) {
                        return;
                    }

                    selectedHeroFiles.splice(Number(removeButton.dataset.removeNewHeroImage), 1);
                    updateHeroInputFiles();
                    renderNewHeroImages();
                });

                savedHeroImages.addEventListener('click', event => {
                    const removeButton = event.target.closest('[data-remove-hero-image]');
                    const moveButton = event.target.closest('[data-move-hero-image]');

                    if (removeButton) {
                        removeButton.closest('[data-saved-hero-image]').remove();
                        renderSavedHeroState();
                        updateHeroImageCounter();
                        return;
                    }

                    if (!moveButton) {
                        return;
                    }

                    const items = savedHeroImageItems();
                    const item = moveButton.closest('[data-saved-hero-image]');
                    const index = items.indexOf(item);

                    if (moveButton.dataset.moveHeroImage === 'up' && index > 0) {
                        savedHeroImages.insertBefore(item, items[index - 1]);
                    } else if (moveButton.dataset.moveHeroImage === 'down' && index < items.length - 1) {
                        savedHeroImages.insertBefore(items[index + 1], item);
                    }

                    renderSavedHeroState();
                });

                renderSavedHeroState();
                updateHeroImageCounter();
            }


            /* =====================================================
               SOCIAL LINKS
            ===================================================== */
            const socialLinks = document.getElementById('social-links');
            const addSocialLink = document.getElementById('add-social-link');
            const socialLinkTemplate = document.getElementById('social-link-template');

            if (socialLinks && addSocialLink && socialLinkTemplate) {
                addSocialLink.addEventListener('click', () => {
                    const index = Number(socialLinks.dataset.nextIndex);
                    const row = socialLinkTemplate.content.cloneNode(true);

                    row.querySelectorAll('[id], [for], [name]').forEach(element => {
                        ['id', 'for', 'name'].forEach(attribute => {
                            if (element.hasAttribute(attribute)) {
                                element.setAttribute(
                                    attribute,
                                    element.getAttribute(attribute).replaceAll('__INDEX__', index)
                                );
                            }
                        });
                    });

                    socialLinks.appendChild(row);
                    socialLinks.dataset.nextIndex = index + 1;
                });

                socialLinks.addEventListener('click', event => {
                    const removeButton = event.target.closest('[data-remove-social-link]');

                    if (removeButton) {
                        removeButton.closest('[data-social-link-row]').remove();
                    }
                });
            }


            /* =====================================================
               SEARCH PRODUCTS BY NAME
            ===================================================== */
            const productSearch = document.getElementById('productSearch');

            if (productSearch) {
                productSearch.addEventListener('input', function() {
                    const searchValue = this.value.trim().toLowerCase().replace(/\s+/g, '');

                    document.querySelectorAll('.product-card').forEach(card => {
                        const productName = card.dataset.productName.replace(/\s+/g, '');

                        card.style.display = productName.includes(searchValue) ? '' : 'none';
                    });
                });
            }
        });
    </script>
@endpush