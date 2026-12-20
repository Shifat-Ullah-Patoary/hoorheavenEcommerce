<?php

namespace App\Http\Controllers;

use App\Mail\NewOrderMail;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Order;
use App\Models\PolicyPage;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function home(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->query('search'));
        $siteSettings = SiteSetting::first();
        $companyName = $this->companyName($siteSettings);

        $products = Product::where('is_active', true)
            ->when($search, fn (Builder $query) => $query->where(
                fn (Builder $query) => $query
                    ->where('name', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%')
            ))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        // If this is an AJAX request, return only the next batch of products.
        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.product-items', compact('products'))->render(),
                'next_page_url' => $products->nextPageUrl(),
            ]);
        }

        return view('welcome', [
            'products' => $products,
            'search' => $search,
            'siteSettings' => $siteSettings,
            'heroSlides' => HeroSlide::where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'metaTitle' => Str::limit($companyName, 60),
            'metaDescription' => $this->buildMetaDescription(
                $siteSettings?->footer_description ?: 'Shop best products and everyday essentials.',
                null,
                $companyName
            ),
            'metaKeywords' => $this->buildMetaKeywords([
                $companyName,
                'baby products',
                'baby essentials',
                'online baby store',
            ]),
            'canonicalUrl' => route('home'),
        ]);
    }

    // public function showCategory(Category $category): View
    // {
    //     abort_unless($category->is_active, 404);

    //     $category->load([
    //         'parent',
    //         'children' => fn (HasMany $query) => $query->where('is_active', true),
    //     ]);

    //     if ($category->parent && ! $category->parent->is_active) {
    //         abort(404);
    //     }

    //     // Load all active parent categories and their active subcategories.
    //     $categories = Category::whereNull('parent_id')
    //         ->where('is_active', true)
    //         ->with([
    //             'children' => fn(HasMany $query) => $query
    //                 ->where('is_active', true)
    //                 ->orderBy('name'),
    //         ])
    //         ->orderBy('name')
    //         ->get();

    //     $categoryIds = $category->parent_id === null
    //         ? $category->children->pluck('id')->prepend($category->id)
    //         : collect([$category->id]);

    //     $products = Product::query()
    //         ->where('is_active', true)
    //         ->whereIn('category_id', $categoryIds)
    //         ->latest()
    //         ->paginate(12);

    //     return view('categories.show', [
    //         'category' => $category,
    //         'products' => $products,
    //         'title' => $category->name,
    //         'siteSettings' => SiteSetting::first(),
    //     ]);
    // }

    public function showCategory(Request $request, Category $category): View
    {
        abort_unless($category->is_active, 404);

        $filters = $request->validate([
            'sort' => ['nullable', 'in:newest,price_low,price_high'],
            'available' => ['nullable', 'boolean'],
            'on_sale' => ['nullable', 'boolean'],
        ]);

        $category->load([
            'parent',
            'children' => fn (HasMany $query) => $query->where('is_active', true),
        ]);

        if ($category->parent && ! $category->parent->is_active) {
            abort(404);
        }

        // Load all active parent categories and their active subcategories.
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->with([
                'children' => fn (HasMany $query) => $query
                    ->where('is_active', true)
                    ->orderBy('name'),
            ])
            ->orderBy('name')
            ->get();

        $categoryIds = $category->parent_id === null
            ? $category->children->pluck('id')->prepend($category->id)
            : collect([$category->id]);

        $productsQuery = Product::query()
            ->where('is_active', true)
            ->whereIn('category_id', $categoryIds)
            ->when($filters['available'] ?? false, fn (Builder $query) => $query->where('stock', '>', 0))
            ->when($filters['on_sale'] ?? false, fn (Builder $query) => $query
                ->whereNotNull('sale_price')
                ->where('sale_price', '>', 0)
                ->whereColumn('sale_price', '<', 'price'));

        match ($filters['sort'] ?? 'newest') {
            'price_low' => $productsQuery->orderByRaw(
                'CASE WHEN sale_price IS NOT NULL AND sale_price > 0 AND sale_price < price THEN sale_price ELSE price END ASC'
            ),
            'price_high' => $productsQuery->orderByRaw(
                'CASE WHEN sale_price IS NOT NULL AND sale_price > 0 AND sale_price < price THEN sale_price ELSE price END DESC'
            ),
            default => $productsQuery->latest(),
        };

        $products = $productsQuery->paginate(12)->withQueryString();
        $siteSettings = SiteSetting::first();
        $companyName = $this->companyName($siteSettings);

        return view('categories.show', [
            'category' => $category,
            'categories' => $categories,
            'products' => $products,
            'filters' => $filters,
            'metaTitle' => Str::limit($category->name.' | '.$companyName, 60),
            'metaDescription' => $this->buildMetaDescription(
                $category->name,
                $category->description,
                $companyName
            ),
            'metaKeywords' => $this->buildMetaKeywords([
                $category->name,
                $category->name.' online',
                $companyName,
            ]),
            'canonicalUrl' => route('categories.show', ['category' => $category->slug]),
            'siteSettings' => $siteSettings,
        ]);
    }

    public function redirectLegacyProduct(int $productId): RedirectResponse
    {
        $product = Product::findOrFail($productId);
        abort_unless($product->is_active, 404);

        return to_route('products.show', $product, 301);
    }

    public function showProduct(Product $product): View
    {
        abort_unless($product->is_active, 404);
        $product->loadMissing('category');

        $relatedProducts = Product::query()
            ->where('is_active', true)
            ->whereKeyNot($product->getKey())
            ->when($product->category_id, fn (Builder $query) => $query->where('category_id', $product->category_id))
            ->latest()
            ->limit(4)
            ->get();
        $siteSettings = SiteSetting::first();
        $companyName = $this->companyName($siteSettings);

        return view('products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'siteSettings' => $siteSettings,
            'metaTitle' => Str::limit($product->name.' | '.$companyName, 60),
            'metaDescription' => $this->buildMetaDescription(
                $product->name,
                $product->short_description ?: $product->description,
                $companyName
            ),
            'metaKeywords' => $this->buildMetaKeywords([
                $product->name,
                $product->category?->name,
                $companyName,
                'buy '.$product->name.' online',
            ]),
            'metaType' => 'product',
            'canonicalUrl' => route('products.show', $product),
        ]);
    }

    private function companyName(?SiteSetting $siteSettings): string
    {
        return $siteSettings?->company_name ?: (string) config('app.name', 'Online Store');
    }

    private function buildMetaDescription(string $subject, ?string $details, string $companyName): string
    {
        $description = Str::squish(strip_tags($details ?? ''));
        $metaDescription = rtrim(trim($subject), " \t\n\r\0\x0B.!?");

        if ($description !== '') {
            $metaDescription .= '. '.rtrim($description, " \t\n\r\0\x0B.!?");
        }

        return Str::limit(Str::squish($metaDescription.'. Shop online at '.$companyName.'.'), 160);
    }

    /**
     * @param  array<int, string|null>  $keywords
     */
    private function buildMetaKeywords(array $keywords): string
    {
        return collect($keywords)
            ->filter(fn (?string $keyword): bool => filled($keyword))
            ->map(fn (string $keyword): string => trim($keyword))
            ->unique(fn (string $keyword): string => Str::lower($keyword))
            ->implode(', ');
    }

    // public function addToCart(Request $request, Product $product): RedirectResponse
    // {
    //     $cart = $request->session()->get('cart', []);
    //     $cart[$product->id] = min(99, ($cart[$product->id] ?? 0) + max(1, (int) $request->input('quantity', 1)));
    //     $request->session()->put('cart', $cart);

    //     return back()->with('success', $product->name . ' added to your cart.');
    // }

    public function addToCart(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:99'],
        ]);
        $cart = $request->session()->get('cart', []);
        $quantity = (int) ($cart[$product->id] ?? 0) + (int) ($validated['quantity'] ?? 1);
        $this->ensureStockAvailable($product, $quantity);

        $cart[$product->id] = $quantity;

        $request->session()->put('cart', $cart);

        // If the request comes from JavaScript
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $product->name.' added to your cart.',
                'cartCount' => array_sum($cart),
            ]);
        }

        // Normal form submission
        return back()->with('success', $product->name.' added to your cart.');
    }

    public function buyNow(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:99'],
        ]);
        $quantity = (int) ($validated['quantity'] ?? 1);
        $this->ensureStockAvailable($product, $quantity);
        $request->session()->put('buy_now', [$product->id => $quantity]);

        return to_route('checkout')->with('success', $product->name.' added to your order.');
    }

    public function cart(Request $request): View|JsonResponse
    {
        if (! $request->expectsJson()) {
            $request->session()->forget('buy_now');
        }

        $cart = $request->session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        // $subtotal = collect($cart)->sum(fn ($quantity, $id) => $products->get($id)?->price * $quantity);
        $subtotal = collect($cart)->sum(
            fn ($quantity, $id) => ($products->get($id)?->current_price ?? 0) * $quantity
        );
        $deliveryCharge = (float) (SiteSetting::first()?->delivery_charge ?? 0);
        $total = $subtotal + $deliveryCharge;

        if ($request->expectsJson()) {
            return response()->json([
                'cartCount' => array_sum($cart),
                'subtotal' => $subtotal,
                'total' => $total,
                'html' => view('partials.cart-drawer-items', compact('cart', 'products'))->render(),
            ]);
        }

        return view('cart', compact('cart', 'products', 'subtotal', 'deliveryCharge', 'total'));
    }

    public function removeCartItem(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        if ($request->expectsJson()) {
            $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
            $subtotal = collect($cart)->sum(
                fn ($quantity, $id) => ($products->get($id)?->current_price ?? 0) * $quantity
            );

            return response()->json([
                'success' => true,
                'cartCount' => array_sum($cart),
                'subtotal' => $subtotal,
                'html' => view('partials.cart-drawer-items', compact('cart', 'products'))->render(),
            ]);
        }

        return to_route('cart')->with('success', 'Product removed from your cart.');
    }

    public function updateCartItem(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);
        $quantity = (int) $validated['quantity'];
        $this->ensureStockAvailable($product, $quantity);

        $cart = $request->session()->get('cart', []);
        $cart[$product->id] = $quantity;
        $request->session()->put('cart', $cart);

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $subtotal = collect($cart)->sum(
            fn ($cartQuantity, $id) => ($products->get($id)?->current_price ?? 0) * $cartQuantity
        );

        return response()->json([
            'success' => true,
            'cartCount' => array_sum($cart),
            'subtotal' => $subtotal,
            'html' => view('partials.cart-drawer-items', compact('cart', 'products'))->render(),
        ]);
    }

    public function updateCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'quantities' => ['array'],
            'quantities.*' => ['integer', 'min:0', 'max:99'],
            'remove_product' => ['nullable', 'integer'],
        ]);
        $quantities = $validated['quantities'] ?? [];
        if ($validated['remove_product'] ?? null) {
            unset($quantities[$validated['remove_product']]);
        }

        $products = Product::whereIn('id', array_keys($quantities))->get()->keyBy('id');
        foreach ($quantities as $productId => $quantity) {
            if ($quantity === 0) {
                continue;
            }

            $product = $products->get($productId);
            if (! $product) {
                throw ValidationException::withMessages([
                    'quantities.'.$productId => 'This product is no longer available. Remove it from your cart.',
                ]);
            }

            $this->ensureStockAvailable($product, (int) $quantity, 'quantities.'.$productId);
        }

        $cart = collect($quantities)->filter(fn ($quantity) => $quantity > 0)->all();
        $request->session()->put('cart', $cart);
        $request->session()->forget('buy_now');

        // If customer clicked Proceed to checkout
        if ($request->has('proceed_to_checkout')) {
            return to_route('checkout');
        }

        return to_route('cart')->with('success', ($validated['remove_product'] ?? null) ? 'Product removed from your cart.' : 'Cart updated.');
    }

    public function proceedToCartCheckout(Request $request): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return to_route('cart')->with('error', 'Your cart is empty.');
        }

        $request->session()->forget('buy_now');

        return to_route('checkout');
    }

    // public function checkout(Request $request): View|RedirectResponse
    // {
    //     if (empty($request->session()->get('cart', []))) {
    //         return to_route('home')->with('error', 'Add an item before checking out.');
    //     }

    //     return view('checkout', ['deliveryCharge' => (float) (SiteSetting::first()?->delivery_charge ?? 0)]);
    // }

    public function checkout(Request $request): View|RedirectResponse
    {
        $placedOrderId = $request->session()->get('placed_order_id');
        $placedOrder = is_numeric($placedOrderId)
            ? Order::with('items')->find((int) $placedOrderId)
            : null;
        // If a just-placed order exists, show the success view.
        if ($placedOrder) {

            $subtotal = $placedOrder->items->sum(
                fn ($item) => $item->price * $item->quantity
            );

            $deliveryCharge = $placedOrder->delivery_charge !== null
                ? (float) $placedOrder->delivery_charge
                : (float) $placedOrder->total - $subtotal;
            $pdfUrl = route('orders.pdf', ['order' => $placedOrder->id]);

            return view('checkout', [
                'placedOrder' => $placedOrder,
                'cart' => [],
                'products' => collect(),
                'subtotal' => $subtotal,
                'deliveryCharge' => $deliveryCharge,
                'total' => $placedOrder->total,
                'pdfUrl' => $pdfUrl,
            ]);
        }
        // if ($placedOrder) {
        //     return view('checkout', [
        //         'placedOrder'    => $placedOrder,
        //         'cart'           => [],
        //         'products'       => collect(),
        //         'subtotal'       => 0,
        //         'deliveryCharge' => 0,
        //         'total'          => $placedOrder->total,
        //     ]);
        // }

        // Otherwise normal checkout flow
        $cart = $request->session()->get('buy_now')
            ?? $request->session()->get('cart', []);
        // if (empty($cart)) {
        //     return to_route('home')->with('error', 'Add an item before checking out.');
        // }

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $subtotal = collect($cart)->sum(
            fn ($qty, $id) => ($products->get($id)?->current_price ?? 0) * $qty
        );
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
        $deliveryCharge = $deliveryOptionMode === 2
            ? 0
            : (float) $deliveryOptions['option_1']['charge'];
        $total = $subtotal + $deliveryCharge;

        return view('checkout', compact(
            'cart',
            'products',
            'subtotal',
            'deliveryCharge',
            'total',
            'deliveryOptionMode',
            'deliveryOptions'
        ));
    }

    public function placeOrder(Request $request): RedirectResponse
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
            'delivery_option' => [
                $deliveryOptionMode === 2 ? 'required' : 'nullable',
                'string',
                Rule::in($availableDeliveryOptions),
            ],
        ]);

        $buyNow = $request->session()->get('buy_now');
        $cart = $buyNow ?? $request->session()->get('cart', []);
        abort_if(empty($cart), 422, 'Your cart is empty.');

        $deliveryOptionKey = $deliveryOptionMode === 2
            ? $data['delivery_option']
            : 'option_1';
        $deliveryOptionName = $deliveryOptionKey === 'option_2'
            ? ($siteSettings?->delivery_option_2_name ?: 'Delivery option 2')
            : ($siteSettings?->delivery_option_1_name ?: 'Standard Delivery');
        $deliveryCharge = $deliveryOptionKey === 'option_2'
            ? (float) ($siteSettings?->delivery_option_2_charge ?? 0)
            : (float) ($siteSettings?->delivery_option_1_charge ?? $siteSettings?->delivery_charge ?? 0);

        $order = DB::transaction(function () use ($data, $cart, $deliveryOptionName, $deliveryCharge): Order {
            $products = Product::whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $items = [];
            $subtotal = 0;
            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);
                if (! $product) {
                    throw ValidationException::withMessages([
                        'cart' => 'A product in your cart is no longer available. Please review your cart.',
                    ]);
                }

                $quantity = (int) $quantity;
                $this->ensureStockAvailable($product, $quantity, 'cart');
                $subtotal += $product->current_price * $quantity;
                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->current_price,
                    'quantity' => $quantity,
                ];
            }
            $order = Order::create([
                ...$data,
                'user_id' => Auth::id(),
                'total' => $subtotal + $deliveryCharge,
                'delivery_option_name' => $deliveryOptionName,
                'delivery_charge' => $deliveryCharge,
            ]);
            $order->items()->createMany($items);

            foreach ($cart as $productId => $quantity) {
                $products->get($productId)->decrement('stock', (int) $quantity);
            }

            return $order;
        });

        if ($buyNow) {
            $request->session()->forget('buy_now');
        } else {
            $request->session()->forget('cart');
        }

        // Flash the placed order so the checkout page knows to show the success state
        $request->session()->flash('placed_order_id', $order->id);

        $adminEmail = config('mail.from.address');
        if ($adminEmail) {
            Mail::to($adminEmail)->send(new NewOrderMail($order->load('items')));
        }

        return to_route('checkout')
            ->with('success', 'Order placed successfully.');
    }

    private function ensureStockAvailable(Product $product, int $quantity, string $field = 'quantity'): void
    {
        if (! $product->is_active) {
            throw ValidationException::withMessages([
                $field => $product->name.' is no longer available.',
            ]);
        }

        if ($quantity > 99) {
            throw ValidationException::withMessages([
                $field => 'You can order up to 99 of this product at a time.',
            ]);
        }

        if ($quantity > $product->stock) {
            $message = $product->stock === 0
                ? $product->name.' is out of stock.'
                : 'Only '.$product->stock.' of '.$product->name.' left in stock.';

            throw ValidationException::withMessages([$field => $message]);
        }
    }

    // footer policy pages
    public function privacyPolicy()
    {
        $policy = PolicyPage::with('sections')
            ->where('type', 'privacy')
            ->firstOrFail();

        return view('policies.privacy-policy', compact('policy'));
    }

    public function refundPolicy()
    {
        $policy = PolicyPage::with('sections')
            ->where('type', 'refund')
            ->firstOrFail();

        return view('policies.refund-policy', compact('policy'));
    }

    public function termsAndConditions()
    {
        $policy = PolicyPage::with('sections')
            ->where('type', 'terms')
            ->firstOrFail();

        return view('policies.terms-and-conditions', compact('policy'));
    }
}
