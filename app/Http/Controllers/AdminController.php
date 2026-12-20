<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\HeroSlide;
use App\Models\Order;
use App\Models\PolicyPage;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function login(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('is_admin', false) && $request->user()?->is_admin) {
            return to_route('admin.dashboard');
        }

        $request->session()->forget('is_admin');

        return view('admin.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = User::query()
            ->where('email', $credentials['email'])
            ->where('is_admin', true)
            ->first();

        if ($admin === null || ! Hash::check($credentials['password'], $admin->password)) {
            return back()->withErrors(['email' => 'Those admin login details are not correct.'])->onlyInput('email');
        }

        Auth::login($admin);
        $request->session()->regenerate();
        $request->session()->put('is_admin', true);

        return to_route('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('admin.login');
    }

    public function editPassword(): View
    {
        return view('admin.password-settings');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $admin = $request->user();
        abort_unless($admin instanceof User && $admin->is_admin, 403);

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(12)],
        ]);

        $admin->update(['password' => $validated['password']]);
        $request->session()->regenerate();

        return to_route('admin.password.edit')->with('success', 'Admin password updated successfully.');
    }

    public function dashboard(): View
    {
        $monthlySales = collect(range(5, 0))->map(function (int $monthsAgo): array {
            $date = now()->subMonths($monthsAgo);

            return ['label' => $date->format('M'), 'total' => (float) Order::where('status', 'complete')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->sum('total')];
        });
        $sourceCounts = Order::query()
            ->select('source')
            ->selectRaw('COUNT(*) as order_count')
            ->groupBy('source')
            ->pluck('order_count', 'source');
        $bestSellingProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.status', ['confirmed', 'shipped', 'complete'])
            ->select('order_items.product_name')
            ->selectRaw('SUM(order_items.quantity) as units_sold')
            ->selectRaw('SUM(order_items.price * order_items.quantity) as revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('units_sold')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'orderCount' => Order::count(),
            'pendingCount' => Order::where('status', 'new')->count(),
            'shippingCount' => Order::where('status', 'shipped')->count(),
            'confirmedCount' => Order::where('status', 'confirmed')->count(),
            'completeCount' => Order::where('status', 'complete')->count(),
            'cancelledCount' => Order::where('status', 'cancelled')->count(),
            'completedSales' => Order::where('status', 'complete')->sum('total'),
            'monthlySales' => $monthlySales,
            'sourceCounts' => $sourceCounts,
            'bestSellingProducts' => $bestSellingProducts,
        ]);
    }

    public function createOrder(): View
    {
        $siteSettings = SiteSetting::first();
        $deliveryOptionMode = (int) ($siteSettings?->delivery_option_mode ?? 1);
        $deliveryOptions = $deliveryOptionMode === 2
            ? [
                'option_1' => [
                    'name' => $siteSettings?->delivery_option_1_name ?: 'Delivery option 1',
                    'charge' => (float) ($siteSettings?->delivery_option_1_charge ?? $siteSettings?->delivery_charge ?? 0),
                ],
                'option_2' => [
                    'name' => $siteSettings?->delivery_option_2_name ?: 'Delivery option 2',
                    'charge' => (float) ($siteSettings?->delivery_option_2_charge ?? 0),
                ],
            ]
            : [
                'option_1' => [
                    'name' => $siteSettings?->delivery_option_1_name ?: 'Standard Delivery',
                    'charge' => (float) ($siteSettings?->delivery_option_1_charge ?? $siteSettings?->delivery_charge ?? 0),
                ],
            ];

        return view('admin.orders.create', [
            'products' => Product::query()
                ->where('is_active', true)
                ->where('stock', '>', 0)
                ->orderBy('name')
                ->get(),
            'deliveryOptionMode' => $deliveryOptionMode,
            'deliveryOptions' => $deliveryOptions,
            'deliveryCharge' => $deliveryOptionMode === 2 ? 0 : (float) $deliveryOptions['option_1']['charge'],
        ]);
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $siteSettings = SiteSetting::first();
        $deliveryOptionMode = (int) ($siteSettings?->delivery_option_mode ?? 1);
        $availableDeliveryOptions = $deliveryOptionMode === 2
            ? ['option_1', 'option_2']
            : ['option_1'];

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
            'mobile' => ['required', 'string', 'max:30'],
            'source' => ['required', Rule::in(['whatsapp', 'messenger', 'other'])],
            'source_details' => ['nullable', 'required_if:source,other', 'string', 'max:120'],
            'status' => ['required', Rule::in(['new', 'confirmed', 'shipped', 'cancelled', 'complete'])],
            'delivery_option' => [
                $deliveryOptionMode === 2 ? 'required' : 'nullable',
                'string',
                Rule::in($availableDeliveryOptions),
            ],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $deliveryOptionKey = $deliveryOptionMode === 2
            ? $data['delivery_option']
            : 'option_1';
        $deliveryOptionName = $deliveryOptionKey === 'option_2'
            ? ($siteSettings?->delivery_option_2_name ?: 'Delivery option 2')
            : ($siteSettings?->delivery_option_1_name ?: 'Standard Delivery');
        $deliveryCharge = $deliveryOptionKey === 'option_2'
            ? (float) ($siteSettings?->delivery_option_2_charge ?? 0)
            : (float) ($siteSettings?->delivery_option_1_charge ?? $siteSettings?->delivery_charge ?? 0);

        $order = DB::transaction(function () use ($data, $deliveryOptionName, $deliveryCharge): Order {
            $products = Product::query()
                ->whereIn('id', collect($data['items'])->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $orderItems = [];
            $subtotal = 0;

            foreach ($data['items'] as $index => $item) {
                $product = $products->get((int) $item['product_id']);

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items.'.$index.'.product_id' => 'The selected product is no longer available.',
                    ]);
                }

                $quantity = (int) $item['quantity'];
                if ($data['status'] !== 'cancelled' && $quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'items.'.$index.'.quantity' => 'Only '.$product->stock.' of '.$product->name.' left in stock.',
                    ]);
                }

                $unitPrice = $product->current_price;
                $subtotal += $unitPrice * $quantity;
                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $unitPrice,
                    'quantity' => $quantity,
                ];
            }

            $order = Order::create([
                'customer_name' => $data['customer_name'],
                'address' => $data['address'],
                'mobile' => $data['mobile'],
                'total' => $subtotal + $deliveryCharge,
                'delivery_option_name' => $deliveryOptionName,
                'delivery_charge' => $deliveryCharge,
                'status' => $data['status'],
                'source' => $data['source'],
                'source_details' => $data['source'] === 'other' ? $data['source_details'] : null,
            ]);
            $order->items()->createMany($orderItems);

            if ($data['status'] !== 'cancelled') {
                foreach ($orderItems as $item) {
                    $products->get($item['product_id'])->decrement('stock', $item['quantity']);
                }
            }

            return $order;
        });

        return to_route('admin.orders.new')
            ->with('success', 'Order #'.$order->id.' added.');
    }

    public function orders(string $status, Request $request): View
    {
        abort_unless(in_array($status, ['new', 'shipped', 'confirmed', 'cancelled', 'complete'], true), 404);

        // Validate the selected dates
        $filters = $request->validate([
            'from_date' => ['nullable', 'date_format:Y-m-d'],
            'to_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from_date'],
            'search' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', Rule::in(['website', 'whatsapp', 'messenger', 'other'])],
        ]);

        // Get orders for the selected status and date range
        $orders = Order::with('items')
            ->where('status', $status)
            ->when($filters['from_date'] ?? null, function ($query, $date) {
                $query->whereDate('created_at', '>=', $date);
            })
            ->when($filters['to_date'] ?? null, function ($query, $date) {
                $query->whereDate('created_at', '<=', $date);
            })
            ->when($filters['source'] ?? null, function ($query, $source) {
                $query->where('source', $source);
            })
            // Search by customer name or order ID
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%");

                    if (is_numeric($search)) {
                        $q->orWhere('id', $search);
                    }
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders', [
            'orders' => $orders,
            'status' => $status,
            'title' => match ($status) {
                'new' => 'New orders',
                'shipped' => 'Shipping orders',
                'confirmed' => 'Confirmed orders',
                'cancelled' => 'Cancelled orders',
                'complete' => 'Completed orders',
            },
        ]);
    }

    public function products(): View
    {
        return view('admin.products', [
            'products' => Product::with('category.parent')->latest()->get(),
            'categories' => Category::query()
                ->where(function (Builder $query): void {
                    $query->where(function (Builder $mainCategory): void {
                        $mainCategory->whereNull('parent_id')->doesntHave('children');
                    })->orWhere(function (Builder $subcategory): void {
                        $subcategory->whereNotNull('parent_id')
                            ->whereHas('parent', fn (Builder $parent) => $parent->whereNull('parent_id')->where('is_active', true))
                            ->doesntHave('children');
                    });
                })
                ->where('is_active', true)
                ->with('parent')
                ->orderBy('name')
                ->get(),
            'siteSettings' => SiteSetting::first(),
            'heroSlides' => HeroSlide::orderBy('sort_order')->get(),
        ]);
    }

    public function categories(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
        ]);
        $search = trim($filters['search'] ?? '');

        $categories = Category::query()
            ->whereNull('parent_id')
            ->withCount(['products', 'children'])
            ->with(['children' => fn (HasMany $query) => $query->withCount(['products', 'children'])->orderBy('name')])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhereHas('children', fn (Builder $children) => $children->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function createCategory(): View
    {
        return $this->categoryForm();
    }

    public function editCategory(Category $category): View
    {
        return $this->categoryForm($category);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $this->validateCategory($request);
        $image = $request->file('image')?->store('categories', 'public');

        Category::create([
            'name' => $data['name'],
            'slug' => $this->uniqueCategorySlug($data['name']),
            'description' => $data['description'] ?? null,
            'image' => $image,
            'parent_id' => $data['parent_id'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return to_route('admin.categories')->with('success', 'Category created successfully.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validateCategory($request, $category);
        $previousImage = $category->image;
        $newImage = $request->file('image')?->store('categories', 'public');

        $attributes = [
            'name' => $data['name'],
            'slug' => $this->uniqueCategorySlug($data['name'], $category),
            'description' => $data['description'] ?? null,
            'parent_id' => $data['parent_id'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($newImage !== null) {
            $attributes['image'] = $newImage;
        }

        $category->update($attributes);

        if ($newImage !== null) {
            $this->deleteStoredImage($previousImage);
        }

        return to_route('admin.categories')->with('success', 'Category updated successfully.');
    }

    public function toggleCategoryStatus(Category $category): RedirectResponse
    {
        $category->loadMissing('parent');

        if (! $category->is_active && $category->parent && ! $category->parent->is_active) {
            return back()->withErrors([
                'category' => 'Activate the main category before activating this subcategory.',
            ]);
        }

        $category->update(['is_active' => ! $category->is_active]);

        return back()->with('success', 'Category status updated.');
    }

    public function deleteCategory(Category $category): RedirectResponse
    {
        $image = $category->image;

        $deleted = DB::transaction(function () use ($category): bool {
            $lockedCategory = Category::query()->lockForUpdate()->findOrFail($category->id);

            if ($lockedCategory->products()->exists() || $lockedCategory->children()->exists()) {
                return false;
            }

            $lockedCategory->delete();

            return true;
        });

        if (! $deleted) {
            return back()->withErrors([
                'category' => 'This category cannot be deleted while it has products or subcategories. Reassign or remove them first.',
            ]);
        }

        $this->deleteStoredImage($image);

        return to_route('admin.categories')->with('success', 'Category deleted successfully.');
    }

    private function categoryForm(?Category $category = null): View
    {
        $parentCategories = Category::query()
            ->whereNull('parent_id')
            ->where(function (Builder $query) use ($category): void {
                $query->where('is_active', true);

                if ($category?->parent_id) {
                    $query->orWhereKey($category->parent_id);
                }
            })
            ->when(
                $category && $category->parent_id === null,
                fn (Builder $query) => $query->whereKeyNot($category->id)
            )
            ->orderBy('name')
            ->get();

        return view('admin.categories.form', [
            'category' => $category,
            'parentCategories' => $parentCategories,
            'hasChildren' => $category?->children()->exists() ?? false,
        ]);
    }

    /**
     * @return array{name: string, parent_id: int|null, description: string|null, image?: UploadedFile|null, is_active: bool|string|int}
     */
    private function validateCategory(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->whereNull('parent_id')),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ]);

        $parentId = isset($data['parent_id']) ? (int) $data['parent_id'] : null;

        if ($parentId !== null && $category && $parentId === $category->id) {
            throw ValidationException::withMessages([
                'parent_id' => 'A category cannot be its own parent.',
            ]);
        }

        if ($parentId !== null && $category?->children()->exists()) {
            throw ValidationException::withMessages([
                'parent_id' => 'A category with subcategories must remain a main category.',
            ]);
        }

        if ($parentId !== null) {
            $parent = Category::findOrFail($parentId);

            if (! $parent->is_active && $parentId !== $category?->parent_id) {
                throw ValidationException::withMessages([
                    'parent_id' => 'Choose an active main category.',
                ]);
            }
        }

        return $data;
    }

    private function uniqueCategorySlug(string $name, ?Category $category = null): string
    {
        $baseSlug = Str::slug($name) ?: 'category';
        $slug = $baseSlug;
        $suffix = 2;

        while (Category::query()
            ->where('slug', $slug)
            ->when($category, fn (Builder $query) => $query->where('id', '!=', $category->id))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        return $slug;
    }

    // public function updateSiteSettings(Request $request): RedirectResponse
    // {
    //     $data = $request->validate([
    //         'company_name' => ['nullable','string', 'max:120'],
    //         'hero_title' => ['nullable','string', 'max:180'],
    //         'hero_description' => ['nullable','string', 'max:1000'],
    //         'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
    //         'delivery_charge' => ['nullable','numeric', 'min:0', 'max:99999999.99'],
    //     ]);
    //     $settings = SiteSetting::firstOrCreate([]);

    //   // Handle image upload (unchanged)
    // if ($request->hasFile('hero_image')) {
    //     $this->deleteStoredImage($settings->hero_image);
    //     $data['hero_image'] = $request->file('hero_image')->store('site', 'public');
    // } else {
    //     unset($data['hero_image']);
    // }
    //     // Only update text fields the user actually filled in.
    //     // Empty string → skip (keep the old DB value).
    //     foreach (['company_name', 'hero_title', 'hero_description'] as $field) {
    //         if (! $request->filled($field)) {
    //             unset($data[$field]);
    //         }
    //     }
    //     $settings->update($data);

    //     return back()->with('success', 'Home page settings updated.');
    // }

    public function updateSiteSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['nullable', 'string', 'max:120'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'remove_logo' => ['sometimes', 'boolean'],
            'hero_title' => ['nullable', 'string', 'max:180'],
            'hero_description' => ['nullable', 'string', 'max:1000'],
            'header_description' => ['nullable', 'string', 'max:255'],
            'footer_description' => ['nullable', 'string', 'max:1000'],
            'social_links_present' => ['sometimes', 'accepted'],
            'social_links' => ['nullable', 'array', 'max:20'],
            'social_links.*' => ['array:name,url'],
            'social_links.*.name' => ['nullable', 'required_with:social_links.*.url', 'string', 'max:80'],
            'social_links.*.url' => ['nullable', 'required_with:social_links.*.name', 'url:http,https', 'max:2048'],

            'hero_images_manager_present' => ['sometimes', 'accepted'],
            'existing_hero_images' => ['sometimes', 'array', 'max:10'],
            'existing_hero_images.*' => ['integer', 'distinct', 'exists:hero_slides,id'],
            'existing_hero_images_active' => ['sometimes', 'array', 'max:10'],
            'existing_hero_images_active.*' => ['integer', 'distinct', 'exists:hero_slides,id'],
            'hero_images' => ['nullable', 'array', 'max:10'],
            'hero_images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'delivery_charge' => [
                'nullable',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],
            'delivery_option_mode' => ['sometimes', 'integer', 'in:1,2'],
            'delivery_option_1_name' => ['sometimes', 'required', 'string', 'max:120'],
            'delivery_option_1_charge' => ['sometimes', 'required', 'numeric', 'min:0', 'max:99999999.99'],
            'delivery_option_2_name' => ['required_if:delivery_option_mode,2', 'nullable', 'string', 'max:120'],
            'delivery_option_2_charge' => ['required_if:delivery_option_mode,2', 'nullable', 'numeric', 'min:0', 'max:99999999.99'],
        ]);

        $managingHeroImages = $request->boolean('hero_images_manager_present');
        $retainedHeroImageIds = array_map('intval', $data['existing_hero_images'] ?? []);
        $activeHeroImageIds = array_map('intval', $data['existing_hero_images_active'] ?? []);

        if ($managingHeroImages && count($retainedHeroImageIds) + count($request->file('hero_images', [])) > 10) {
            throw ValidationException::withMessages([
                'hero_images' => 'You can keep a maximum of 10 homepage images. Remove an image before adding another.',
            ]);
        }

        if ($managingHeroImages && array_diff($activeHeroImageIds, $retainedHeroImageIds) !== []) {
            throw ValidationException::withMessages([
                'existing_hero_images_active' => 'Only saved images kept in the manager can be shown on the homepage.',
            ]);
        }

        // Get or create homepage settings
        $settings = SiteSetting::firstOrCreate([]);
        $deliveryOptionMode = (int) ($data['delivery_option_mode'] ?? $settings->delivery_option_mode ?? 1);

        $data['delivery_option_mode'] = $deliveryOptionMode;
        $data['delivery_option_1_name'] = trim((string) ($data['delivery_option_1_name'] ?? $settings->delivery_option_1_name ?? 'Standard Delivery'));
        $data['delivery_option_1_charge'] = $data['delivery_option_1_charge'] ?? $data['delivery_charge'] ?? $settings->delivery_option_1_charge ?? 0;
        $data['delivery_charge'] = $data['delivery_option_1_charge'];

        if ($deliveryOptionMode === 1) {
            unset($data['delivery_option_2_name'], $data['delivery_option_2_charge']);
        }

        // Handle logo removal
        if ($request->boolean('remove_logo')) {

            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }

            $data['logo'] = null;
        }

        // Handle new logo upload
        if ($request->hasFile('logo')) {

            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }

            $data['logo'] = $request->file('logo')
                ->store('site/logo', 'public');
        }

        unset($data['remove_logo']);

        if ($request->boolean('social_links_present')) {
            $data['social_links'] = collect($data['social_links'] ?? [])
                ->filter(fn (array $socialLink): bool => filled($socialLink['name']) && filled($socialLink['url']))
                ->values()
                ->all();
        }

        unset($data['social_links_present']);
        unset(
            $data['hero_images_manager_present'],
            $data['existing_hero_images'],
            $data['existing_hero_images_active'],
            $data['hero_images']
        );

        // Save company information
        foreach (['company_name', 'hero_title', 'hero_description', 'delivery_option_mode', 'delivery_option_1_name', 'delivery_option_1_charge', 'delivery_option_2_name', 'delivery_option_2_charge'] as $field) {
            if (! $request->filled($field)) {
                unset($data[$field]);
            }
        }

        $settings->update($data);

        if ($managingHeroImages) {
            $removedImagePaths = [];
            $heroSlides = HeroSlide::query()->get()->keyBy('id');

            foreach ($heroSlides as $slide) {
                if (! in_array($slide->id, $retainedHeroImageIds, true)) {
                    $removedImagePaths[] = $slide->image;
                    $slide->delete();
                }
            }

            foreach ($retainedHeroImageIds as $sortOrder => $slideId) {
                $heroSlides->get($slideId)->update([
                    'sort_order' => $sortOrder,
                    'is_active' => in_array($slideId, $activeHeroImageIds, true),
                ]);
            }

            foreach ($request->file('hero_images', []) as $index => $image) {
                HeroSlide::create([
                    'image' => $image->store('hero', 'public'),
                    'sort_order' => count($retainedHeroImageIds) + $index,
                    'is_active' => true,
                ]);
            }

            foreach ($removedImagePaths as $path) {
                $this->deleteStoredImage($path);
            }
        } elseif ($request->hasFile('hero_images')) {
            $oldSlides = HeroSlide::all();

            foreach ($oldSlides as $slide) {
                $this->deleteStoredImage($slide->image);
            }

            HeroSlide::query()->delete();

            foreach ($request->file('hero_images') as $index => $image) {
                HeroSlide::create([
                    'image' => $image->store('hero', 'public'),
                    'sort_order' => $index,
                    'is_active' => true,
                ]);
            }
        }

        return back()->with('success', 'Homepage settings updated successfully.');
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:new,confirmed,shipped,cancelled,complete']]);
        DB::transaction(function () use ($order, $data): void {
            $this->adjustManualOrderStock($order, $data['status']);
            $order->update($data);
        });

        return back()->with('success', 'Order #'.$order->id.' marked as '.$data['status'].'.');
    }

    private function adjustManualOrderStock(Order $order, string $newStatus): void
    {
        $isCancelling = $order->status !== 'cancelled' && $newStatus === 'cancelled';
        $isReopening = $order->status === 'cancelled' && $newStatus !== 'cancelled';

        if ($order->source === 'website' || (! $isCancelling && ! $isReopening)) {
            return;
        }

        $quantities = $order->items()
            ->whereNotNull('product_id')
            ->selectRaw('product_id, SUM(quantity) as quantity')
            ->groupBy('product_id')
            ->pluck('quantity', 'product_id');
        $products = Product::query()
            ->whereIn('id', $quantities->keys())
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($isReopening) {
            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if ($product && $product->stock < (int) $quantity) {
                    throw ValidationException::withMessages([
                        'status' => 'There is not enough stock to reopen this order. Check '.$product->name.' inventory.',
                    ]);
                }
            }
        }

        foreach ($quantities as $productId => $quantity) {
            $product = $products->get($productId);

            if (! $product) {
                continue;
            }

            if ($isCancelling) {
                $product->increment('stock', (int) $quantity);
            } else {
                $product->decrement('stock', (int) $quantity);
            }
        }
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);

        if ($request->hasFile('image')) {
            $data['image_url'] = $request->file('image')->store('products', 'public');
        }

        $data['images'] = $this->storeProductImages($request);

        Product::create($data);

        return back()->with('success', 'Product added.');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $data = $this->validateProduct($request, $product);

        // Keep only saved gallery images that actually belong to this product.
        $oldGalleryImages = $product->images ?? [];

        if ($request->boolean('existing_images_present')) {
            $requestedImages = $request->input('existing_images', []);

            $keptGalleryImages = collect($requestedImages)
                ->filter(fn ($image) => in_array($image, $oldGalleryImages, true))
                ->unique()
                ->values()
                ->all();
        } else {
            // If the image manager marker is missing, preserve the existing gallery.
            $keptGalleryImages = $oldGalleryImages;
        }

        $newImageFiles = $request->file('images', []);
        $totalGalleryImages = count($keptGalleryImages) + count($newImageFiles);

        if ($totalGalleryImages > 8) {
            throw ValidationException::withMessages([
                'images' => 'A product can have a maximum of 8 gallery images.',
            ]);
        }

        $previousCoverImage = null;

        if ($request->hasFile('image')) {
            $previousCoverImage = $product->image_url;
            $data['image_url'] = $request->file('image')->store('products', 'public');
        } elseif ($request->boolean('remove_cover')) {
            $previousCoverImage = $product->image_url;
            $data['image_url'] = null;
        }

        // Store newly uploaded images without deleting the images being kept.
        $newGalleryImages = $this->storeProductImages($request);

        $data['images'] = array_merge($keptGalleryImages, $newGalleryImages);

        // Find images that the admin removed.
        $removedGalleryImages = array_diff(
            $oldGalleryImages,
            $keptGalleryImages
        );

        $product->update($data);

        // Delete replaced or removed files only after updating the product.
        $this->deleteStoredImage($previousCoverImage);
        $this->deleteProductImages($removedGalleryImages);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully.',
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                ],
            ]);
        }

        return back()->with('success', 'Product updated.');
    }

    public function deleteProduct(Product $product): RedirectResponse
    {
        $this->deleteStoredImage($product->image_url);
        $this->deleteProductImages($product->images ?? []);
        $product->delete();

        return back()->with('success', 'Product deleted.');
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0'],
            'sale_price' => [
                'nullable',
                'numeric',
                'min:0.01',
                'lt:price',
            ],
            'stock' => ['required', 'integer', 'min:0', 'max:999999'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],

            'existing_images_present' => ['sometimes', 'accepted'],
            'existing_images' => ['nullable', 'array', 'max:8'],
            'existing_images.*' => ['string', 'max:2048'],
            'remove_cover' => ['sometimes', 'boolean'],
        ]);

        if (! empty($data['category_id'])) {
            $category = Category::with('parent')->find($data['category_id']);
            $isCurrentCategory = $product && (int) $product->category_id === (int) $data['category_id'];
            $isActiveLeafCategory = $category
                && $category->is_active
                && (! $category->parent || $category->parent->is_active)
                && ! $category->children()->exists();

            if (! $isActiveLeafCategory && ! $isCurrentCategory) {
                throw ValidationException::withMessages([
                    'category_id' => 'Choose an active subcategory, or a main category without subcategories.',
                ]);
            }
        }

        unset(
            $data['image'],
            $data['images'],
            $data['existing_images'],
            $data['existing_images_present'],
            $data['remove_cover']
        );

        return $data;
    }

    /**
     * @return list<string>
     */
    private function storeProductImages(Request $request): array
    {
        return collect($request->file('images', []))
            ->map(fn (UploadedFile $image): string => $image->store('products', 'public'))
            ->all();
    }

    /**
     * @param  array<int, string>  $images
     */
    private function deleteProductImages(array $images): void
    {
        foreach ($images as $image) {
            $this->deleteStoredImage($image);
        }
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path && ! filter_var($path, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function deleteOrder(Order $order): RedirectResponse
    {
        // Only confirmed and cancelled,and completed orders can be deleted.
        abort_unless(
            in_array($order->status, ['confirmed', 'cancelled', 'complete'], true),
            403,
            'Only confirmed or cancelled, completed orders can be deleted.'
        );

        // Delete the order and its related items.
        DB::transaction(function () use ($order) {
            $order->items()->delete();

            $order->delete();
        });

        return back()->with(
            'success',
            'Order #'.$order->id.' deleted successfully.'
        );
    }
    // footer policy setting
    // =====================================================
    // POLICY SETTINGS PAGE
    // =====================================================

    // public function policiesSettings()
    // {
    //     $policies = PolicyPage::with('sections')
    //         ->get()
    //         ->keyBy('type');

    //     return view('admin.footer.policies-setting', compact('policies'));
    // }

    public function policiesSettings()
    {
        $defaultPolicies = [
            'privacy' => 'Privacy Policy',
            'refund' => 'Refund Policy',
            'terms' => 'Terms & Conditions',
        ];

        foreach ($defaultPolicies as $type => $title) {
            PolicyPage::firstOrCreate(
                ['type' => $type],
                ['title' => $title, 'introduction' => null]
            );
        }

        $policies = PolicyPage::with('sections')
            ->whereIn('type', array_keys($defaultPolicies))
            ->get()
            ->keyBy('type');

        return view('admin.footer.policies-setting', compact('policies'));
    }

    // public function policiesSettings()
    // {
    //     // Default policy pages
    //     $defaultPolicies = [
    //         'privacy' => 'Privacy Policy',
    //         'refund' => 'Refund Policy',
    //         'terms' => 'Terms & Conditions',
    //     ];

    //     // Create policy pages if they do not exist
    //     foreach ($defaultPolicies as $type => $title) {
    //         PolicyPage::firstOrCreate(
    //             ['type' => $type],
    //             [
    //                 'title' => $title,
    //                 'introduction' => null,
    //             ]
    //         );
    //     }

    //     // Load all policies with their sections
    //     $policies = PolicyPage::with('sections')
    //         ->whereIn('type', array_keys($defaultPolicies))
    //         ->get()
    //         ->keyBy('type');

    //     return view('admin.footer.policies-setting', compact('policies'));
    // }

    // =====================================================
    // UPDATE POLICY SETTINGS
    // =====================================================

    // =====================================================
    // UPDATE POLICY SETTINGS
    // =====================================================

    public function updatePolicies(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'policies' => ['required', 'array'],

            'policies.privacy.title' => ['required', 'string', 'max:255'],
            'policies.privacy.introduction' => ['nullable', 'string'],

            'policies.refund.title' => ['required', 'string', 'max:255'],
            'policies.refund.introduction' => ['nullable', 'string'],

            'policies.terms.title' => ['required', 'string', 'max:255'],
            'policies.terms.introduction' => ['nullable', 'string'],

            'policies.*.sections' => ['nullable', 'array'],
            'policies.*.sections.*.id' => ['nullable', 'integer'],
            'policies.*.sections.*.title' => ['required', 'string', 'max:255'],
            'policies.*.sections.*.description' => ['required', 'string'],
        ]);

        DB::transaction(function () use ($validated) {

            foreach (['privacy', 'refund', 'terms'] as $type) {

                $data = $validated['policies'][$type];

                // Find the policy page
                $policy = PolicyPage::firstOrCreate(
                    ['type' => $type],
                    [
                        'title' => $data['title'],
                        'introduction' => $data['introduction'] ?? null,
                    ]
                );

                // Update policy title and introduction
                $policy->update([
                    'title' => $data['title'],
                    'introduction' => $data['introduction'] ?? null,
                ]);

                // Get submitted sections
                $sections = $data['sections'] ?? [];

                $keepSectionIds = [];

                // Automatic sorting
                $sortOrder = 0;

                foreach ($sections as $sectionData) {

                    // Existing section
                    if (! empty($sectionData['id'])) {

                        $section = $policy->sections()
                            ->where('id', $sectionData['id'])
                            ->firstOrFail();

                        $section->update([
                            'title' => $sectionData['title'],
                            'description' => $sectionData['description'],
                            'sort_order' => $sortOrder,
                        ]);
                    } else {

                        // New section
                        $section = $policy->sections()->create([
                            'title' => $sectionData['title'],
                            'description' => $sectionData['description'],
                            'sort_order' => $sortOrder,
                        ]);
                    }

                    $keepSectionIds[] = $section->id;

                    $sortOrder++;
                }

                // Delete sections removed from the editor
                if (! empty($keepSectionIds)) {

                    $policy->sections()
                        ->whereNotIn('id', $keepSectionIds)
                        ->delete();
                } else {

                    // If no sections remain, delete all sections
                    $policy->sections()->delete();
                }
            }
        });

        return redirect()
            ->route('admin.footer.policies')
            ->with('success', 'Policies updated successfully!');
    }

    // ================================
    // CONTACT MESSAGES
    // ================================

    public function contactMessages()
    {
        $messages = ContactMessage::latest()
            ->paginate(15);

        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.contact-messages.index', compact(
            'messages',
            'unreadCount'
        ));
    }

    public function showContactMessage(ContactMessage $contactMessage)
    {
        // Mark the message as read when admin opens it
        if (! $contactMessage->is_read) {
            $contactMessage->update([
                'is_read' => true,
            ]);
        }

        return view('admin.contact-messages.show', compact('contactMessage'));
    }

    public function deleteContactMessage(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', 'Contact message deleted successfully.');
    }
}
