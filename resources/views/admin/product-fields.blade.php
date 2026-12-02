
@php
    $product = $product ?? null;

    $managerId = 'product-images-' . ($product?->id ?? 'new');

    $currentCover = $product?->image_url;
    $currentCoverUrl = $currentCover
        ? (filter_var($currentCover, FILTER_VALIDATE_URL)
            ? $currentCover
            : asset('storage/' . $currentCover))
        : null;

    $currentGallery = $product?->images ?? [];
@endphp

{{-- Product name --}}
<label class="block text-sm font-bold">
    Name
    <input
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2"
        name="name"
        value="{{ old('name', $product->name ?? '') }}"
        required
    >
</label>

{{-- Short description --}}
<label class="block text-sm font-bold">
    Short description
    <textarea
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2"
        name="short_description"
        rows="2"
        maxlength="255"
        required
    >{{ old('short_description', $product->short_description ?? \Illuminate\Support\Str::limit($product->description ?? '', 180)) }}</textarea>
</label>

{{-- Full description --}}
<label class="block text-sm font-bold">
    Full description
    <textarea
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2"
        name="description"
        rows="2"
        required
    >{{ old('description', $product->description ?? '') }}</textarea>
</label>

@php
    $currentCategoryId = old('category_id', $product->category_id ?? '');
    $categoryFieldId = 'product-category-' . ($product->id ?? 'new');

    $hasCurrentCategoryOption =
        $product?->category &&
        (int) $currentCategoryId === (int) $product->category_id &&
        !$categories->contains('id', $product->category_id);
@endphp

{{-- Category --}}
<label class="block text-sm font-bold" for="{{ $categoryFieldId }}">
    Category

    <select
        id="{{ $categoryFieldId }}"
        name="category_id"
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2"
    >
        <option value="">Uncategorized</option>

        @if ($hasCurrentCategoryOption)
            <option value="{{ $product->category_id }}" selected>
                {{ $product->category->parent ? $product->category->parent->name . ' › ' : '' }}{{ $product->category->name }}
                (currently assigned)
            </option>
        @endif

        @foreach ($categories as $categoryOption)
            <option
                value="{{ $categoryOption->id }}"
                @selected((string) $currentCategoryId === (string) $categoryOption->id)
            >
                {{ $categoryOption->parent ? $categoryOption->parent->name . ' › ' : '' }}{{ $categoryOption->name }}
            </option>
        @endforeach
    </select>

    <small class="text-slate-500">
        Choose an active subcategory, or a main category with no subcategories.
    </small>
</label>

{{-- Regular price --}}
<label class="block text-sm font-bold">
    Regular Price (৳)

    <input
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2"
        type="number"
        name="price"
        step="0.01"
        min="0.01"
        value="{{ old('price', $product->price ?? '') }}"
        required
    >

    <small class="text-slate-500">Original price of the product.</small>
</label>

{{-- Sale price --}}
<label class="block text-sm font-bold">
    Sale Price (৳) — Optional

    <input
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2"
        type="number"
        name="sale_price"
        step="0.01"
        min="0.01"
        value="{{ old('sale_price', $product->sale_price ?? '') }}"
    >

    <small class="text-slate-500">
        Leave empty if the product has no offer. Sale price must be lower than regular price.
    </small>
</label>

{{-- Stock --}}
<label class="block text-sm font-bold">
    Stock quantity

    <input
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2"
        type="number"
        name="stock"
        min="0"
        max="999999"
        value="{{ old('stock', $product->stock ?? 0) }}"
        required
    >
</label>


{{-- =====================================================
     PRODUCT IMAGE MANAGER
====================================================== --}}

<div
    class="md:col-span-2 xl:col-span-3"
    data-product-image-manager
    data-gallery-limit="8"
>
    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5">

        <div class="mb-5">
            <h3 class="text-base font-bold text-slate-900">
                Product image manager
            </h3>

            <p class="mt-1 text-xs text-slate-500">
                Manage your main product photo and additional gallery images.
            </p>
        </div>


        {{-- COVER IMAGE --}}
        <div class="border-b border-slate-200 pb-6">

            <div class="mb-3">
                <h4 class="text-sm font-bold text-slate-800">
                    Main / Cover image
                </h4>

                <p class="mt-1 text-xs text-slate-500">
                    This image will be used as the main product thumbnail.
                </p>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-start">

                <div class="relative h-36 w-36 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-white">

                    <img
                        data-cover-preview
                        src="{{ $currentCoverUrl ?? '' }}"
                        alt="Product cover preview"
                        class="{{ $currentCoverUrl ? 'block' : 'hidden' }} h-full w-full object-cover"
                    >

                    <div
                        data-cover-placeholder
                        class="{{ $currentCoverUrl ? 'hidden' : 'flex' }} absolute inset-0 items-center justify-center text-center text-xs text-slate-400"
                    >
                        <div>
                            <span class="block text-3xl">＋</span>
                            No cover image
                        </div>
                    </div>

                    <span class="absolute bottom-2 left-2 rounded-md bg-slate-900/75 px-2 py-1 text-[10px] font-semibold text-white">
                        COVER
                    </span>
                </div>

                <div class="min-w-0 flex-1">

                    <label
                        for="{{ $managerId }}-cover"
                        class="flex min-h-36 cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-white px-4 py-5 text-center transition hover:border-rose-400 hover:bg-rose-50/40"
                    >
                        <span class="text-2xl text-rose-500">＋</span>

                        <span class="mt-2 text-sm font-semibold text-slate-700">
                            Choose cover image
                        </span>

                        <span class="mt-1 text-xs text-slate-500">
                            JPG, PNG, WEBP or GIF · Maximum 5 MB
                        </span>

                        <input
                            id="{{ $managerId }}-cover"
                            type="file"
                            name="image"
                            accept="image/jpeg,image/png,image/webp,image/gif"
                            class="hidden"
                            data-cover-input
                        >
                    </label>

                    <div class="mt-3 flex flex-wrap items-center gap-3">

                        <span
                            data-cover-filename
                            class="min-w-0 flex-1 truncate text-xs text-slate-500"
                        >
                            {{ $currentCover ? 'Current cover image' : 'No image selected' }}
                        </span>

                        <button
                            type="button"
                            data-remove-cover
                            class="rounded-lg border border-rose-200 bg-white px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50"
                        >
                            Remove cover
                        </button>

                        <input
                            type="checkbox"
                            name="remove_cover"
                            value="1"
                            class="hidden"
                            data-remove-cover-input
                        >
                    </div>

                </div>
            </div>
        </div>


        {{-- GALLERY IMAGES --}}
        <div class="pt-6">

            <div class="flex flex-wrap items-center justify-between gap-3">

                <div>
                    <h4 class="text-sm font-bold text-slate-800">
                        Additional gallery images
                    </h4>

                    <p class="mt-1 text-xs text-slate-500">
                        Add up to 8 additional photos. You can keep or remove existing images individually.
                    </p>
                </div>

                <span
                    data-gallery-counter
                    class="rounded-full bg-rose-100 px-3 py-1 text-xs font-bold text-rose-700"
                >
                    {{ count($currentGallery) }} / 8 images
                </span>
            </div>


            {{-- Upload area --}}
            <label
                for="{{ $managerId }}-gallery"
                class="mt-4 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-white px-4 py-7 text-center transition hover:border-rose-400 hover:bg-rose-50/40"
            >
                <span class="text-3xl text-rose-500">＋</span>

                <span class="mt-2 text-sm font-semibold text-slate-700">
                    Add gallery images
                </span>

                <span class="mt-1 text-xs text-slate-500">
                    Select one image or multiple images at once
                </span>

                <span class="mt-1 text-xs text-slate-400">
                    JPG, PNG, WEBP or GIF · Maximum 5 MB per image
                </span>

                <input
                    id="{{ $managerId }}-gallery"
                    type="file"
                    name="images[]"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    multiple
                    class="hidden"
                    data-gallery-input
                >
            </label>


            {{-- Existing saved gallery --}}
            <div class="mt-5" data-existing-gallery-section>

                <p class="mb-3 text-xs font-bold uppercase tracking-wide text-slate-500">
                    Saved gallery images
                </p>

                <div
                    class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5"
                    data-existing-gallery
                >

                    @foreach ($currentGallery as $galleryImage)
                        @php
                            $galleryImageUrl = filter_var($galleryImage, FILTER_VALIDATE_URL)
                                ? $galleryImage
                                : asset('storage/' . $galleryImage);
                        @endphp

                        <div
                            class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white"
                            data-existing-gallery-item
                        >
                            <img
                                src="{{ $galleryImageUrl }}"
                                alt="Product gallery image"
                                class="h-28 w-full object-cover"
                            >

                            <input
                                type="hidden"
                                name="existing_images[]"
                                value="{{ $galleryImage }}"
                            >

                            <button
                                type="button"
                                data-remove-existing-image
                                class="absolute right-2 top-2 flex h-7 w-7 items-center justify-center rounded-full bg-red-600 text-lg font-bold text-white shadow-md transition hover:bg-red-700"
                                aria-label="Remove saved image"
                            >
                                &times;
                            </button>

                            <div class="flex items-center justify-between gap-2 border-t border-slate-100 px-2 py-2">
                                <span class="truncate text-[11px] text-slate-500">Saved image</span>
                                <div class="flex shrink-0 gap-1">
                                    <button
                                        type="button"
                                        data-move-gallery-image="up"
                                        class="rounded border border-slate-200 px-1.5 py-1 text-[10px] font-semibold text-slate-600 transition hover:border-rose-200 hover:text-rose-600"
                                        aria-label="Move gallery image earlier"
                                    >
                                        Up
                                    </button>
                                    <button
                                        type="button"
                                        data-move-gallery-image="down"
                                        class="rounded border border-slate-200 px-1.5 py-1 text-[10px] font-semibold text-slate-600 transition hover:border-rose-200 hover:text-rose-600"
                                        aria-label="Move gallery image later"
                                    >
                                        Down
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>

                <p
                    data-no-existing-images
                    class="{{ count($currentGallery) ? 'hidden' : '' }} mt-2 text-xs text-slate-400"
                >
                    No saved gallery images.
                </p>
            </div>


            {{-- Newly selected gallery images --}}
            <div class="mt-5">

                <p class="mb-3 text-xs font-bold uppercase tracking-wide text-slate-500">
                    Newly selected images
                </p>

                <div
                    class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5"
                    data-new-gallery
                ></div>

                <p
                    data-no-new-images
                    class="mt-2 text-xs text-slate-400"
                >
                    No new images selected.
                </p>
            </div>

            {{-- Hidden marker tells the controller that existing images were managed --}}
            <input
                type="hidden"
                name="existing_images_present"
                value="1"
            >

        </div>
    </div>
</div>
