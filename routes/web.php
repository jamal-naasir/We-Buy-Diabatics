<?php

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\MetaController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DurationController;
use App\Http\Controllers\Admin\ProductVariantController;

Route::get('/test-email', function() {
    Mail::raw('SMTP2Go Test Email', function($message) {
        $message->to('fozianadeem786786@gmail.com')
                ->subject('SMTP Configuration Test');
    });
    return 'Test email sent';
});
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/faqs', [HomeController::class, 'faqs'])->name('faqs');
Route::get('/checkout', [HomeController::class, 'checkout'])->name('checkout');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/sms-terms', [HomeController::class, 'sms_terms'])->name('sms_terms');
Route::get('/privacy-policy', [HomeController::class, 'privacy_policy'])->name('privacy_policy');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'sendEmail'])->name('contact.send');

Route::get('/brands', [HomeController::class,'brands'])->name('brands');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('customers.order');

Route::get('/brand/{brand:slug}', [HomeController::class, 'BrandProducts'])->name('brand.products');
Route::get('/product/{product:slug}', [HomeController::class, 'ProductVariants'])->name('product.variants');
Route::get('/category/{category:slug}', [HomeController::class, 'CategoryProducts'])->name('category.products');
Route::get('/guest/{order}/{hash}', [HomeController::class, 'confirm_orders'])->name('guest.order');
Route::get('/generate-pdf/{order}/{hash}', [HomeController::class, 'generatePDF']);
Route::delete('/orders/{order}/cancel', [OrderController::class, 'cancel'])
    ->name('orders.cancel');


require __DIR__.'/auth.php';

Route::get('/dashboard', [HomeController::class,'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');
Route::resource('tickets', TicketController::class);
Route::put('tickets/{ticket}/review', [TicketController::class, 'ticketReview'])
    ->name('tickets.review');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ADMIN ROUTES
Route::middleware(['auth', 'is.admin'])->prefix('admin')->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('brands', BrandController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('durations', DurationController::class);
    Route::resource('metadata', MetaController::class)->except(['show']);

    Route::get('metadata/{pageName}/edit', [MetaController::class, 'edit'])->name('meta.edit');
    Route::put('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');
    Route::resource('customers', CustomerController::class)->parameters([
        'customers' => 'user'
    ]);
    Route::post('/orders/{order}/generate-shipping-label', [OrderController::class, 'generateShippingLabel'])->name('orders.label');
    Route::get('/orders/{order}/track-shipment', [OrderController::class, 'trackShipment'])->name('orders.track');

    Route::get('products/{product}/variants', [ProductVariantController::class, 'index'])->name('products.variants.index');
    Route::post('/products/{product}/variants', [ProductVariantController::class, 'store'])->name('products.variants.store');
    Route::put('/products/{product}/variants/{variant}', [ProductVariantController::class, 'update'])->name('products.variants.update');
    Route::delete('/products/{product}/variants/{variant}', [ProductVariantController::class, 'destroy'])->name('products.variants.destroy');
    Route::patch('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
});

// CUSTOMER ROUTES
Route::middleware(['auth', 'is.customer'])->group(function () {
    Route::get('/customer/orders', [HomeController::class, 'customer_orders'])->name('customer.orders');
    Route::get('/customer/confirm/{order}', [HomeController::class, 'confirm_orders'])->name('customer.confirm');

    Route::get('/customer/orders/{order}', [HomeController::class, 'orders_show'])->name('customer.orders.show');

});
