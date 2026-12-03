
@extends('layouts.admin')

@section('admin-content')

<div class="space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2">
                <a href="{{ route('admin.reports.index') }}"
                   class="text-sm font-semibold text-rose-500 hover:text-rose-600">
                    Reports
                </a>
                <span class="text-slate-400">/</span>
                <span class="text-sm text-slate-500">Category Report</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Category Report
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Review category structure, product distribution, and inventory value.
            </p>
        </div>

        <button type="button"
                onclick="window.print()"
                class="rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">
            Print Report
        </button>
    </div>


    {{-- STATISTICS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Categories</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-800">
                {{ number_format($totalCategories) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">All main and subcategories</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Main Categories</p>
            <h2 class="mt-2 text-3xl font-bold text-indigo-600">
                {{ number_format($mainCategories) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Top-level categories</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Subcategories</p>
            <h2 class="mt-2 text-3xl font-bold text-amber-500">
                {{ number_format($subCategories) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Categories under a parent</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Active Categories</p>
            <h2 class="mt-2 text-3xl font-bold text-emerald-600">
                {{ number_format($activeCategories) }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">Currently active categories</p>
        </div>

    </div>


    {{-- FILTERS --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-4">
            <h2 class="text-base font-bold text-slate-800">
                Filter Categories
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Find categories by name, type, or status.
            </p>
        </div>

        <form action="{{ route('admin.reports.categories') }}"
              method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

            {{-- Search --}}
            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Search Category
                </label>

                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Enter category name..."
                       class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
            </div>

            {{-- Category Type --}}
            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Category Type
                </label>

                <select name="category_type"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">

                    <option value="">All Categories</option>

                    <option value="main" @selected($categoryType === 'main')>
                        Main Categories
                    </option>

                    <option value="sub" @selected($categoryType === 'sub')>
                        Subcategories
                    </option>
                </select>
            </div>

            {{-- Status --}}
            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Category Status
                </label>

                <select name="status"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-100">

                    <option value="">All Statuses</option>

                    <option value="active" @selected($status === 'active')>
                        Active
                    </option>

                    <option value="inactive" @selected($status === 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

            {{-- Buttons --}}
            <div class="flex items-end gap-2">
                <button type="submit"
                        class="flex-1 rounded-lg bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-600">
                    Apply Filters
                </button>

                <a href="{{ route('admin.reports.categories') }}"
                   class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>

        </form>
    </div>


    {{-- CATEGORY TABLE --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-base font-bold text-slate-800">
                Category Performance
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Showing {{ $categories->firstItem() ?? 0 }}
                to {{ $categories->lastItem() ?? 0 }}
                of {{ number_format($categories->total()) }} categories
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-bold">Category</th>
                        <th class="px-5 py-4 font-bold">Type</th>
                        <th class="px-5 py-4 font-bold">Parent Category</th>
                        <th class="px-5 py-4 font-bold">Products</th>
                        <th class="px-5 py-4 font-bold">Total Stock</th>
                        <th class="px-5 py-4 font-bold">Inventory Value</th>
                        <th class="px-5 py-4 font-bold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($categories as $category)

                        <tr class="transition hover:bg-slate-50">

                            {{-- Category Name --}}
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $category->name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Category ID: #{{ $category->id }}
                                </p>
                            </td>

                            {{-- Type --}}
                            <td class="px-5 py-4">
                                @if($category->parent_id === null)
                                    <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-600">
                                        Main Category
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-600">
                                        Subcategory
                                    </span>
                                @endif
                            </td>

                            {{-- Parent --}}
                            <td class="px-5 py-4 text-slate-600">
                                {{ $category->parent?->name ?? '—' }}
                            </td>

                            {{-- Products --}}
                            <td class="px-5 py-4">
                                <span class="font-semibold text-slate-800">
                                    {{ number_format($category->report_product_count) }}
                                </span>
                            </td>

                            {{-- Stock --}}
                            <td class="px-5 py-4">
                                <span class="font-semibold text-slate-800">
                                    {{ number_format($category->report_total_stock) }}
                                </span>
                                <span class="text-xs text-slate-400">units</span>
                            </td>

                            {{-- Inventory Value --}}
                            <td class="px-5 py-4 font-semibold text-slate-800">
                                ৳{{ number_format($category->report_inventory_value, 2) }}
                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4">
                                @if($category->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-600">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-500">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="font-semibold text-slate-700">
                                    No categories found
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Try changing your search or filter criteria.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($categories->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $categories->links() }}
            </div>
        @endif

    </div>

</div>


{{-- PRINT STYLES --}}
@push('styles')
<style>
    @media print {
        body {
            background: white !important;
        }

        button,
        form,
        nav,
        aside {
            display: none !important;
        }

        .shadow-sm {
            box-shadow: none !important;
        }

        .overflow-x-auto {
            overflow: visible !important;
        }

        table {
            min-width: 100% !important;
        }

        @page {
            size: landscape;
            margin: 12mm;
        }
    }
</style>
@endpush

@endsection
