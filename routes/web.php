<?php

use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderPdfController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'home'])->name('home');
Route::get('/category/{category:slug}', [StoreController::class, 'showCategory'])->name('categories.show');
Route::get('/products/{productId}', [StoreController::class, 'redirectLegacyProduct'])
    ->whereNumber('productId')
    ->name('products.legacy');
Route::get('/products/{product:slug}', [StoreController::class, 'showProduct'])->name('products.show');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/buy-now/{product}', [StoreController::class, 'buyNow'])->name('buy.now');
Route::get('/cart', [StoreController::class, 'cart'])->name('cart');
Route::put('/cart', [StoreController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/checkout', [StoreController::class, 'proceedToCartCheckout'])->name('cart.checkout');
Route::post('/cart/{product}', [StoreController::class, 'addToCart'])->name('cart.add');
Route::delete('/cart/{product}', [StoreController::class, 'removeCartItem'])->name('cart.remove');
Route::patch('/cart/{product}', [StoreController::class, 'updateCartItem'])->name('cart.item.update');
Route::get('/checkout', [StoreController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [StoreController::class, 'placeOrder'])->name('checkout.place');

Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'authenticate'])->middleware('throttle:login')->name('admin.authenticate');
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders/create', [AdminController::class, 'createOrder'])->name('orders.create');
    Route::post('/orders', [AdminController::class, 'storeOrder'])->name('orders.store');
    Route::get('/orders/new', [AdminController::class, 'orders'])->defaults('status', 'new')->name('orders.new');
    Route::get('/orders/shipping', [AdminController::class, 'orders'])->defaults('status', 'shipped')->name('orders.shipping');
    Route::get('/orders/confirmed', [AdminController::class, 'orders'])->defaults('status', 'confirmed')->name('orders.confirmed');
    Route::get('/orders/cancelled', [AdminController::class, 'orders'])->defaults('status', 'cancelled')->name('orders.cancelled');
    Route::get('/orders/complete', [AdminController::class, 'orders'])->defaults('status', 'complete')->name('orders.complete');
    Route::delete('/orders/{order}', [AdminController::class, 'deleteOrder'])->name('orders.delete');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::put('/settings', [AdminController::class, 'updateSiteSettings'])->name('settings.update');
    Route::get('/password', [AdminController::class, 'editPassword'])->name('password.edit');
    Route::put('/password', [AdminController::class, 'updatePassword'])->name('password.update');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::put('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::get('/categories/create', [AdminController::class, 'createCategory'])->name('categories.create');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::get('/categories/{category}/edit', [AdminController::class, 'editCategory'])->name('categories.edit');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::patch('/categories/{category}/status', [AdminController::class, 'toggleCategoryStatus'])->name('categories.status');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');

    // Policy Settings
    Route::get('/footer/policies', [AdminController::class, 'policiesSettings'])
        ->name('footer.policies');

    Route::post('/footer/policies', [AdminController::class, 'updatePolicies'])
        ->name('footer.policies.update');

    // Contact Messages
    Route::get('/contact-messages', [AdminController::class, 'contactMessages'])
        ->name('contact-messages.index');

    Route::get('/contact-messages/{contactMessage}', [AdminController::class, 'showContactMessage'])
        ->name('contact-messages.show');

    Route::delete('/contact-messages/{contactMessage}', [AdminController::class, 'deleteContactMessage'])
        ->name('contact-messages.destroy');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/sales', [ReportController::class, 'sales'])
        ->name('reports.sales');

    // Order Report
    Route::get('/reports/orders', [ReportController::class, 'orders'])
        ->name('reports.orders');

    // Product & Inventory Report
    Route::get('/reports/products', [ReportController::class, 'products'])
        ->name('reports.products');

    // Category Report
    Route::get('/reports/categories', [ReportController::class, 'categories'])
        ->name('reports.categories');

    // Customer Report
    Route::get('/reports/customers', [ReportController::class, 'customers'])
        ->name('reports.customers');

    // Financial Report
    Route::get('/reports/financial', [ReportController::class, 'financial'])
        ->name('reports.financial');

    // Delivery & Fulfillment Report
    Route::get('/reports/delivery', [ReportController::class, 'delivery'])
        ->name('reports.delivery');

    // Export Sales Report to PDF
    Route::get('/reports/sales/pdf', [ReportController::class, 'salesPdf'])
        ->name('reports.sales.pdf');
});

Route::get('/orders/{order}/download-pdf', [OrderPdfController::class, 'download'])
    ->name('orders.pdf');

Route::get('/policies/privacy', [StoreController::class, 'privacyPolicy'])
    ->name('policy.privacy');

Route::get('/policies/terms', [StoreController::class, 'termsAndConditions'])
    ->name('policy.terms');

Route::get('/policies/refund', [StoreController::class, 'refundPolicy'])
    ->name('policy.refund');

// Contact Us page
Route::view('/contact', 'contactus.contactusview')
    ->name('contact');

// Submit contact message
Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.submit');
