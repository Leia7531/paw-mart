<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ShopController;
use App\Mail\HelloMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ContactController;

/*-
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::post('/testroute', function () {
    Mail::to('zrekfatima1@gmail.com')->send(new HelloMail());
    return 'send';
})->name('send-email');

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::view('/about-us', 'posts.about-us')->name('aboutus');
Route::view('/contact-us', 'posts.contact-us')->name('contact-us');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::view('/cart', 'posts.cart')->name('cart'); 
Route::view('/ordershistory', 'posts.ordershistory')->name('ordershistory'); 
Route::view('/checkout', 'posts.checkout')->name('checkout'); 
Route::view('/empty-cart', 'posts.empty-cart')->name('empty');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Route::middleware(['auth:web'])->group(function () {
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route::get('/shop', \App\Http\Controllers\CategoryController::class)->name('categories.index');
// Route::get('/shop/{id}', [\App\Http\Controllers\CategoryController::class, 'show'])->name('categories.show');
// Route::get('/shop', \App\Http\Controllers\SpeciesController::class)->name('Species.index');
// Route::get('/shop', [\App\Http\Controllers\SpeciesController::class, 'show'])->name('species.show');
// Route::get('/shop', [\App\Http\Controllers\ProductController::class, 'index'])->name('shop.index');
Route::get('/product/{id}', [\App\Http\Controllers\ProductController::class, 'show'])->name('product.details');

Route::middleware(['auth:web'])->group(function () {
    // Route::get('/shipping-address', [\App\Http\Controllers\ShippingAddressController::class, 'index'])->name('shipping.index');
    // Route::post('/shipping-address', [\App\Http\Controllers\ShippingAddressController::class, 'store'])->name('shipping.store');
    // Route::put('/shipping-address/{id}', [\App\Http\Controllers\ShippingAddressController::class, 'update'])->name('shipping.update');
    // Route::delete('/shipping-address/{id}', [\App\Http\Controllers\ShippingAddressController::class, 'destroy'])->name('shipping.destroy');
    // Route::get('/checkout', [\App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
    // Route::post('/checkout', [\App\Http\Controllers\CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');
    // Route::get('/checkout', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');   
    // Route::get('/checkout', [\App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');

    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.remove');

    // Wishlist Routes
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.add');
    Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy'])->name('wishlist.remove');
    Route::get('/api/counts', function () {
        $cartCount = Auth::guard('web')->check() ? \App\Models\Cart::where('user_id', Auth::id())->first()?->cartItems->count() ?? 0 : 0;
        $wishlistCount = Auth::guard('web')->check() ? \App\Models\WishList::where('user_id', Auth::id())->first()?->wishlistItems->count() ?? 0 : 0;

        return response()->json([
            'cart_count' => $cartCount,
            'wishlist_count' => $wishlistCount,
        ]);
    })->name('api.counts');

    Route::get('/checkout', [\App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [\App\Http\Controllers\CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');

    Route::get('/ordershistory', [\App\Http\Controllers\OrderController::class, 'index'])->name('ordershistory');
    Route::get('/orders/{id}', [\App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');
});
Route::post('/contact/send', [\App\Http\Controllers\FrontendController::class, 'sendEmail'])->name('contact.send');

// Route::middleware('auth')->group(function(){
// Route::get('/admin/products', [\App\Http\Controllers\ProductController::class, 'adminIndex'])->name('admin.products.index');
// Route::get('/admin/products/create', [\App\Http\Controllers\ProductController::class, 'create'])->name('admin.products.create');
// Route::post('/admin/products', [\App\Http\Controllers\ProductController::class, 'store'])->name('admin.products.store');
// Route::get('/admin/products/{id}/edit', [\App\Http\Controllers\ProductController::class, 'edit'])->name('admin.products.edit');
// Route::put('/admin/products/{id}', [\App\Http\Controllers\ProductController::class, 'update'])->name('admin.products.update');
// Route::delete('/admin/products/{id}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('admin.products.destroy');
// });