@extends('layouts.admin')

@section('admin-content')
    @php
        $label = 'block text-sm font-semibold text-slate-700';
        $input = 'mt-1.5 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100';
        $primaryButton = 'inline-flex items-center justify-center rounded-lg bg-rose-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-600';
        $formAction = $category ? route('admin.categories.update', $category) : route('admin.categories.store');
    @endphp

    <div class="mx-auto max-w-3xl space-y-6">
        <header>
            <a href="{{ route('admin.categories') }}" class="text-sm font-semibold text-rose-600 hover:text-rose-700">← Categories</a>
            <p class="mt-5 text-xs font-bold uppercase tracking-[.15em] text-rose-500">Catalog</p>
            <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">
                {{ $category ? 'Edit category' : 'Add category' }}
            </h1>
            <p class="mt-2 text-sm text-slate-500">Create a main category or place a subcategory under an existing main category.</p>
        </header>

        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="post" action="{{ $formAction }}" enctype="multipart/form-data"
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @csrf
            @if ($category)
                @method('PUT')
            @endif

            <div class="space-y-5 p-5 sm:p-7">
                <div>
                    <label class="{{ $label }}" for="name">Category name</label>
                    <input id="name" name="name" value="{{ old('name', $category?->name) }}" maxlength="120"
                        required class="{{ $input }}" autocomplete="off">
                    <p class="mt-1.5 text-xs text-slate-500">A unique, search-friendly URL slug is generated from this name.</p>
                </div>

                <div>
                    <label class="{{ $label }}" for="parent_id">Parent category</label>
                    <select id="parent_id" name="parent_id" @disabled($hasChildren) class="{{ $input }}">
                        <option value="">None — this is a main category</option>
                        @foreach ($parentCategories as $parentCategory)
                            <option value="{{ $parentCategory->id }}"
                                @selected((string) old('parent_id', $category?->parent_id ?? '') === (string) $parentCategory->id)>
                                {{ $parentCategory->name }}
                            </option>
                        @endforeach
                    </select>
                    @if ($hasChildren)
                        <p class="mt-1.5 text-xs text-slate-500">Main categories with subcategories must remain at the top level.</p>
                    @else
                        <p class="mt-1.5 text-xs text-slate-500">Leave empty to create a main category.</p>
                    @endif
                </div>

                <div>
                    <label class="{{ $label }}" for="description">Description</label>
                    <textarea id="description" name="description" rows="4" maxlength="2000"
                        class="{{ $input }}">{{ old('description', $category?->description) }}</textarea>
                </div>

                <div>
                    <label class="{{ $label }}" for="image">Category image</label>
                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                        class="{{ $input }}">
                    <p class="mt-1.5 text-xs text-slate-500">JPG, PNG or WebP, up to 2 MB. Uploading a new image replaces the old one.</p>
                    @if ($category?->image)
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                            class="mt-3 h-24 w-24 rounded-xl border border-slate-200 object-cover">
                    @endif
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <label for="is_active" class="flex cursor-pointer items-start gap-3">
                        <input type="hidden" name="is_active" value="0">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                            @checked((bool) old('is_active', $category?->is_active ?? true))
                            class="mt-0.5 h-4 w-4 rounded border-slate-300 text-rose-500 focus:ring-rose-300">
                        <span>
                            <span class="block text-sm font-semibold text-slate-800">Active category</span>
                            <span class="mt-1 block text-xs text-slate-500">Active categories can appear in the storefront navigation and product assignment options.</span>
                        </span>
                    </label>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 px-5 py-4 sm:flex-row sm:justify-end sm:px-7">
                <a href="{{ route('admin.categories') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cancel</a>
                <button type="submit" class="{{ $primaryButton }}">{{ $category ? 'Save changes' : 'Create category' }}</button>
            </div>
        </form>
    </div>
@endsection
