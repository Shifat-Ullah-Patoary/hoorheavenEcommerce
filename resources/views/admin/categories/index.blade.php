@extends('layouts.admin')

@section('admin-content')
    @php
        $primaryButton = 'inline-flex items-center justify-center rounded-lg bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-600';
        $secondaryButton = 'inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50';
    @endphp

    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.15em] text-rose-500">Catalog</p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">Categories</h1>
                <p class="mt-2 text-sm text-slate-500">Organize products into main categories and subcategories.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="{{ $primaryButton }}">Add category</a>
        </header>

        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="get" action="{{ route('admin.categories') }}" class="flex flex-col gap-3 sm:flex-row">
            <label class="sr-only" for="category-search">Search categories</label>
            <input id="category-search" name="search" type="search" value="{{ $search }}"
                placeholder="Search category names..."
                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-rose-400 focus:ring-4 focus:ring-rose-50 sm:max-w-md">
            <button type="submit" class="{{ $secondaryButton }}">Search</button>
            @if ($search !== '')
                <a href="{{ route('admin.categories') }}" class="{{ $secondaryButton }}">Clear</a>
            @endif
        </form>

        <div class="space-y-4">
            @forelse ($categories as $category)
                @php
                    $associatedProductCount = $category->products_count + $category->children->sum('products_count');
                    $cannotDeleteMain = $category->products_count > 0 || $category->children_count > 0;
                @endphp
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:p-5">
                        @if ($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt=""
                                class="h-16 w-16 shrink-0 rounded-xl border border-slate-100 object-cover">
                        @else
                            <div class="grid h-16 w-16 shrink-0 place-items-center rounded-xl bg-rose-50 text-2xl text-rose-300" aria-hidden="true">✦</div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-bold text-slate-900">{{ $category->name }}</h2>
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $category->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <p class="mt-1 truncate text-sm text-slate-500">/{{ $category->slug }}</p>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $associatedProductCount }} {{ \Illuminate\Support\Str::plural('product', $associatedProductCount) }}
                            </p>
                        </div>

                        <div class="flex flex-col items-start gap-2 sm:items-end">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="{{ $secondaryButton }}">Edit</a>
                                <form method="post" action="{{ route('admin.categories.status', $category) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="{{ $secondaryButton }}">
                                        {{ $category->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                <form method="post" action="{{ route('admin.categories.delete', $category) }}"
                                    onsubmit="return confirm('Delete this category? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" @disabled($cannotDeleteMain)
                                        title="{{ $cannotDeleteMain ? 'Reassign its products and remove subcategories before deleting.' : 'Delete category' }}"
                                        class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-50 disabled:cursor-not-allowed disabled:opacity-50">
                                        Delete
                                    </button>
                                </form>
                            </div>
                            @if ($cannotDeleteMain)
                                <p class="text-xs text-amber-700">Delete unavailable while this category has products or subcategories.</p>
                            @endif
                        </div>
                    </div>

                    @if ($category->children->isNotEmpty())
                        <div class="border-t border-slate-100 bg-slate-50/70">
                            @foreach ($category->children as $subcategory)
                                @php($cannotDeleteSubcategory = $subcategory->products_count > 0 || $subcategory->children_count > 0)
                                <div class="flex flex-col gap-3 border-b border-slate-100 px-4 py-4 last:border-b-0 sm:flex-row sm:items-center sm:pl-10">
                                    @if ($subcategory->image)
                                        <img src="{{ asset('storage/' . $subcategory->image) }}" alt=""
                                            class="h-10 w-10 shrink-0 rounded-lg border border-slate-200 object-cover">
                                    @else
                                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-white text-lg text-rose-300" aria-hidden="true">✦</div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-slate-300" aria-hidden="true">↳</span>
                                            <h3 class="font-semibold text-slate-800">{{ $subcategory->name }}</h3>
                                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $subcategory->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                                {{ $subcategory->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                        <p class="mt-1 pl-5 text-xs text-slate-500">/{{ $subcategory->slug }} · {{ $subcategory->products_count }} {{ \Illuminate\Support\Str::plural('product', $subcategory->products_count) }}</p>
                                    </div>
                                    <div class="flex flex-col items-start gap-2 sm:items-end">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.categories.edit', $subcategory) }}" class="{{ $secondaryButton }}">Edit</a>
                                            <form method="post" action="{{ route('admin.categories.status', $subcategory) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="{{ $secondaryButton }}">
                                                    {{ $subcategory->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                            <form method="post" action="{{ route('admin.categories.delete', $subcategory) }}"
                                                onsubmit="return confirm('Delete this subcategory? This cannot be undone.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" @disabled($cannotDeleteSubcategory)
                                                    title="{{ $cannotDeleteSubcategory ? 'Reassign its products before deleting.' : 'Delete subcategory' }}"
                                                    class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-50 disabled:cursor-not-allowed disabled:opacity-50">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                        @if ($cannotDeleteSubcategory)
                                            <p class="text-xs text-amber-700">Reassign products before deleting this subcategory.</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <p class="font-semibold text-slate-700">{{ $search !== '' ? 'No matching categories' : 'No categories yet' }}</p>
                    <p class="mt-1 text-sm text-slate-500">Add a category to start organizing your products.</p>
                </div>
            @endforelse
        </div>

        {{ $categories->links() }}
    </div>
@endsection
