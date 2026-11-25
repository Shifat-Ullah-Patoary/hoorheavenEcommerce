@php
    $product = $product ?? null;
@endphp

<label class="block text-sm font-bold">
    Name<input class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2" name="name"
        value="{{ old('name', $product->name ?? '') }}" required></label><label class="block text-sm font-bold">Short
    description
    <textarea class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2" name="short_description"
        rows="2" maxlength="255" required>{{ old('short_description', $product->short_description ?? \Illuminate\Support\Str::limit($product->description ?? '', 180)) }}</textarea>
</label><label class="block text-sm font-bold">Full description
    <textarea class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2" name="description"
        rows="2" required>{{ old('description', $product->description ?? '') }}</textarea>
</label>
@php
    $currentCategoryId = old('category_id', $product->category_id ?? '');
    $categoryFieldId = 'product-category-' . ($product->id ?? 'new');
    $hasCurrentCategoryOption =
        $product?->category &&
        (int) $currentCategoryId === (int) $product->category_id &&
        !$categories->contains('id', $product->category_id);
@endphp
<label class="block text-sm font-bold" for="{{ $categoryFieldId }}">Category
    <select id="{{ $categoryFieldId }}" name="category_id"
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2">
        <option value="">Uncategorized</option>
        @if ($hasCurrentCategoryOption)
            <option value="{{ $product->category_id }}" selected>
                {{ $product->category->parent ? $product->category->parent->name . ' › ' : '' }}{{ $product->category->name }}
                (currently assigned)
            </option>
        @endif
        @foreach ($categories as $categoryOption)
            <option value="{{ $categoryOption->id }}" @selected((string) $currentCategoryId === (string) $categoryOption->id)>
                {{ $categoryOption->parent ? $categoryOption->parent->name . ' › ' : '' }}{{ $categoryOption->name }}
            </option>
        @endforeach
    </select>
    <small class="text-slate-500">Choose an active subcategory, or a main category with no subcategories.</small>
</label>
{{-- <label class="block text-sm font-bold">Price<input
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2" type="number"
        name="price" step="0.01" min="0" value="{{ old('price', $product->price ?? '') }}"
        required></label> --}}

        {{-- Regular Price --}}
<label class="block text-sm font-bold">
    Regular Price (৳)

    <input
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2"
        type="number"
        name="price"
        step="0.01"
        min="0.01"
        value="{{ old('price', $product->price ?? '') }}"
        required>

    <small class="text-slate-500">
        Original price of the product.
    </small>
</label>

{{-- Sale Price --}}
<label class="block text-sm font-bold">
    Sale Price (৳) — Optional

    <input
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2"
        type="number"
        name="sale_price"
        step="0.01"
        min="0.01"
        value="{{ old('sale_price', $product->sale_price ?? '') }}">

    <small class="text-slate-500">
        Leave empty if the product has no offer.
        Sale price must be lower than the regular price.
    </small>
</label>
        
        <label class="block text-sm font-bold">Stock quantity<input
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2" type="number"
        name="stock" min="0" max="999999" value="{{ old('stock', $product->stock ?? 0) }}"
        required></label><label class="block text-sm font-bold">Cover image<input
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2" type="file"
        name="image" accept="image/jpeg,image/png,image/webp,image/gif">
    @if (!empty($product->image_url))
        <small class="text-slate-500">Choose a new image to replace the current one.</small>
    @endif
</label><label class="block text-sm font-bold">Gallery images<input
        class="mt-1 block w-full rounded-lg border border-orange-100 bg-orange-50 px-3 py-2" type="file"
        name="images[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
    <small class="text-slate-500">Up to 8 extra product photos. Uploading replaces the current gallery.</small>
</label>
