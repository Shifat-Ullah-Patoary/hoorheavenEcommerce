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
    @endphp

    <div class="space-y-8">

        {{-- PAGE HEADER --}}
        <header>
            <p class="text-xs font-bold uppercase tracking-[.15em] text-rose-500">Store settings</p>
            <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Manage home page</h1>
            <p class="mt-2 text-slate-500">Update company details, your banner, delivery charge and products.</p>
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
         1. HOMEPAGE HEADER & DELIVERY
    ====================================================== --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-lg font-bold text-slate-900">Company, header and footer</h2>
                <p class="mt-1 text-sm text-slate-500">Update your company details, social links, banner images and delivery charge.</p>
            </div>

            <form class="sweet-confirm-form" enctype="multipart/form-data" method="post"
                action="{{ route('admin.settings.update') }}"
                data-confirm-message="Are you sure you want to save your homepage settings?">
                @csrf
                @method('PUT')

                <div class="space-y-6 p-6">

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="company_name" class="{{ $label }}">Company name (header and footer)</label>
                            <input id="company_name" name="company_name" class="{{ $input }}"
                                value="{{ old('company_name', $siteSettings?->company_name ?? 'Little Nest') }}">
                        </div>

                        <div>
                            <label for="delivery_charge" class="{{ $label }}">Delivery charge (৳)</label>
                            <input id="delivery_charge" name="delivery_charge" type="number" min="0" step="0.01"
                                class="{{ $input }}"
                                value="{{ old('delivery_charge', $siteSettings?->delivery_charge ?? 0) }}">
                            <p class="{{ $hint }}">Added to every order.</p>
                        </div>
                    </div>

                    <div>
                        <label for="hero_title" class="{{ $label }}">Header title</label>
                        <input id="hero_title" name="hero_title" class="{{ $input }}"
                            value="{{ old('hero_title', $siteSettings?->hero_title ?? '') }}">
                    </div>

                    <div>
                        <label for="header_description" class="{{ $label }}">Header company description</label>
                        <input id="header_description" name="header_description" class="{{ $input }}"
                            value="{{ old('header_description', $siteSettings?->header_description ?? 'baby shop') }}">
                    </div>

                    <div>
                        <label for="hero_description" class="{{ $label }}">Homepage banner description</label>
                        <textarea id="hero_description" name="hero_description" rows="3" class="{{ $input }}">{{ old('hero_description', $siteSettings?->hero_description ?? '') }}</textarea>
                    </div>

                    <div class="border-t border-slate-100 pt-6">
                        <h3 class="text-base font-bold text-slate-900">Footer details</h3>
                        <div class="mt-4">
                            <label for="footer_description" class="{{ $label }}">Footer company description</label>
                            <textarea id="footer_description" name="footer_description" rows="3" maxlength="1000"
                                class="{{ $input }}">{{ old('footer_description', $siteSettings?->footer_description ?? "Thoughtfully selected baby essentials for your little one's comfort, care and happiness.") }}</textarea>
                        </div>

                        @php
                            $socialLinks = old('social_links', $siteSettings?->social_links ?? []);
                            $socialLinks = is_array($socialLinks) ? $socialLinks : [];
                            $socialLinks = array_values(array_filter($socialLinks, 'is_array'));
                            $socialLinks = count($socialLinks) > 0 ? $socialLinks : [['name' => '', 'url' => '']];
                        @endphp

                        <div class="mt-6">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h4 class="{{ $label }}">Social media links</h4>
                                    <p class="{{ $hint }}">Add a platform name and its full https:// or http:// URL.</p>
                                </div>
                                <button type="button" id="add-social-link"
                                    class="{{ $btnDanger }}">Add social link</button>
                            </div>

                            <input type="hidden" name="social_links_present" value="1">
                            <div id="social-links" class="mt-4 space-y-3" data-next-index="{{ count($socialLinks) }}">
                                @foreach ($socialLinks as $index => $socialLink)
                                    <div class="grid gap-3 rounded-xl border border-slate-200 p-4 sm:grid-cols-[1fr_2fr_auto]"
                                        data-social-link-row>
                                        <div>
                                            <label for="social-link-name-{{ $loop->index }}" class="{{ $label }}">Platform</label>
                                            <input id="social-link-name-{{ $loop->index }}"
                                                name="social_links[{{ $loop->index }}][name]" class="{{ $input }}"
                                                maxlength="80" value="{{ is_scalar($socialLink['name'] ?? null) ? $socialLink['name'] : '' }}"
                                                placeholder="e.g. Facebook">
                                        </div>
                                        <div>
                                            <label for="social-link-url-{{ $loop->index }}" class="{{ $label }}">URL</label>
                                            <input id="social-link-url-{{ $loop->index }}"
                                                name="social_links[{{ $loop->index }}][url]" type="url" class="{{ $input }}"
                                                maxlength="2048" value="{{ is_scalar($socialLink['url'] ?? null) ? $socialLink['url'] : '' }}"
                                                placeholder="https://example.com/your-page">
                                        </div>
                                        <div class="flex items-end">
                                            <button type="button" data-remove-social-link
                                                class="{{ $btnDanger }}">Remove</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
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
                                <button type="button" data-remove-social-link class="{{ $btnDanger }}">Remove</button>
                            </div>
                        </div>
                    </template>

                    {{-- Header images --}}
                    <div class="border-t border-slate-100 pt-6">
                        <label for="hero_images" class="{{ $label }}">Header images</label>
                        <p class="{{ $hint }} !mt-1">Select several at once (up to 10, 5 MB each). Saving new
                            images replaces the current ones.</p>

                        <input id="hero_images" name="hero_images[]" type="file" multiple
                            accept="image/jpeg,image/png,image/webp"
                            class="mt-3 block w-full rounded-lg border border-dashed border-slate-300 bg-slate-50 px-3 py-4 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-rose-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-rose-600 hover:border-rose-300 hover:file:bg-rose-200">

                        {{-- Newly selected files (filled by script) --}}
                        <ul id="hero-file-list" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-5"></ul>

                        {{-- Current images (pass $heroSlides from the controller) --}}
                        @if (!empty($heroSlides) && $heroSlides->isNotEmpty())
                            <p class="mt-5 text-sm font-semibold text-slate-700">Current header images</p>
                            <div class="mt-2 grid grid-cols-3 gap-2 sm:grid-cols-5 lg:grid-cols-6">
                                @foreach ($heroSlides as $slide)
                                    <img src="{{ asset('storage/' . $slide->image) }}" alt=""
                                        class="h-16 w-full rounded-lg border border-slate-200 object-cover">
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex justify-end border-t border-slate-100 bg-slate-50 px-6 py-4">
                    <button type="submit" class="{{ $btnPrimary }}">Save homepage settings</button>
                </div>
            </form>
        </section>


        {{-- =====================================================
         2. ADD PRODUCT
    ====================================================== --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-lg font-bold text-slate-900">Add a product</h2>
                <p class="mt-1 text-sm text-slate-500">New products appear at the top of your home page.</p>
            </div>

            <form 
            class="sweet-confirm-form" enctype="multipart/form-data" method="post"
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


        {{-- =====================================================
         3. CURRENT PRODUCTS
    ====================================================== --}}
        <section>

            <div class="mb-4 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Current products</h2>
                    <p class="mt-1 text-sm text-slate-500">Edit details, or remove a product from your shop.</p>
                </div>
                <span class="rounded-full bg-rose-50 px-3 py-1 text-sm font-semibold text-rose-600">
                    {{ $products->count() }} {{ \Illuminate\Support\Str::plural('product', $products->count()) }}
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
                        <form 
                        id="product-update-{{ $product->id }}"
                        class="sweet-confirm-form ajax-product-update" enctype="multipart/form-data" method="post"
                            action="{{ route('admin.products.update', $product) }}"
                            data-confirm-message="Are you sure you want to save these product changes?">
                            @csrf
                            @method('PUT')

                            <div class="flex flex-col gap-5 p-6 lg:flex-row">

                                {{-- Thumbnail --}}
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

                            {{-- <div class="flex items-center justify-end border-t border-slate-100 bg-slate-50 px-6 py-3">
                                <button type="submit" class="{{ $btnPrimary }}">Save changes</button>
                            </div> --}}
                        </form>

                        {{-- Action buttons --}}
                        <div
                            class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 bg-slate-50 px-6 py-3">

                            {{-- Save changes button --}}
                            <button type="submit" form="product-update-{{ $product->id }}"
                                class="{{ $btnPrimary }}">
                                Save changes
                            </button>

                            {{-- Delete product form --}}
                            <form id="product-delete-{{ $product->id }}" class="sweet-confirm-form" method="post"
                                action="{{ route('admin.products.delete', $product) }}" data-action-type="delete"
                                data-confirm-message="This product will be permanently deleted. You cannot undo this action.">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="{{ $btnDanger }}">
                                    Delete product
                                </button>
                            </form>

                        </div>

                    </article>

                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                        <p class="font-semibold text-slate-700">No products yet</p>
                        <p class="mt-1 text-sm text-slate-500">Add your first product above and it will show on the home
                            page.</p>
                    </div>
                @endforelse
            </div>
        </section>

    </div>

@endsection


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* ---------- Normal form confirmations ---------- */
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


            /* ---------- AJAX product updates ---------- */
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

                    // Show loading message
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

                        Swal.fire({
                            title: 'Updated!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonColor: '#f43f5e'
                        });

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


            /* ---------- Header image previews ---------- */
            const input = document.getElementById('hero_images');
            const list = document.getElementById('hero-file-list');

            if (input && list) {
                input.addEventListener('change', () => {

                    list.querySelectorAll('img').forEach(img => {
                        URL.revokeObjectURL(img.src);
                    });

                    list.innerHTML = '';

                    [...input.files].forEach(file => {
                        const li = document.createElement('li');
                        li.className =
                        'overflow-hidden rounded-lg border border-slate-200 bg-white';

                        const img = document.createElement('img');
                        img.src = URL.createObjectURL(file);
                        img.alt = '';
                        img.className = 'h-20 w-full object-cover';

                        const name = document.createElement('p');
                        name.className = 'truncate px-2 py-1 text-xs text-slate-600';
                        name.textContent = file.name;

                        li.append(img, name);
                        list.appendChild(li);
                    });
                });
            }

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

        });
        /* ---------- Search products by name ---------- */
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
    </script>
@endpush
