<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\SellerMiddleware;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\UserMiddleware;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\SellerVerificationController;

// Route::get('/', [ProductController::class, 'home']);

Route::get("/logout", function(){
    Auth::guard('user')->logout();
    return redirect('/');
});

Route::get('/test', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    return 'Config cache cleared';
});

Route::get('/', [HomeController::class, 'home']);

Route::get('/all_product', [HomeController::class, 'all']);

Route::get('/product-detail/{id}', [ProductController::class, 'detail_show']);
Route::post('/product-detail/{id}', [CartController::class, 'create101'])->middleware(AuthMiddleware::class);
// Route::post('/product-detail/{id}', [CartController::class, 'create']);


Route::get('/cart',  [CartController::class, 'display']);

Route::post('/cart', [CartController::class, 'add_to_cart']);
Route::get('/delete-cart/{id}', [CartController::class, 'remove']);

Route::get('/delete-saved/{id}', [UserController::class, 'remove']);


Route::post('/order', [CartController::class, 'order']);


Route::get('/product-search/{product?}', [ProductController::class, 'search']);

Route::get('/success', function () {
    return view('product/success');
});

Route::get('/product/{cat}',  [ProductController::class, 'category']);


// user

Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
     ->middleware(['signed']) // Ensures URL wasn't tampered with
     ->name('verification.verify');
     
     
Route::get('/user/login', function(){
    return view("auth/user_login");
});

Route::get('/user/register', function(){
    return view("auth/user_register");
});
Route::post('/user/login', [UserController::class, 'login']);
Route::post('/user/register', [UserController::class, 'register']);




// Admin
Route::get('/admin/login', function(){
    return view("auth/admin_login");
});

Route::get('/admin/register', function(){
    return view("auth/admin_register");
});
Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/register', [AdminController::class, 'register']);


// seller
Route::get('/seller/login', function(){
    return view("auth/seller_login");
});

Route::get('/seller_email/verify/{id}/{hash}', [SellerVerificationController::class, 'verify'])
     ->middleware(['signed']) // Ensures URL wasn't tampered with
     ->name('verification.verify_seller');
     
     
Route::get('/seller/register', function(){
    return view("auth/seller_register");
});
Route::post('/seller/register', [SellerController::class, 'register']);
Route::post('/seller/login', [SellerController::class, 'login']);



//Logout Route
Route::get('/admin/logout', [AdminController::class, 'logout']);
Route::get('/seller/logout', [SellerController::class, 'logout']);
//dashboard




//user dashboard


Route::middleware([UserMiddleware::class])->group(function () {
    Route::get('/user/home', [UserController::class, 'index']);

    Route::get('/wallet', [UserController::class, 'top_up']);
    
    Route::get('/track', [UserController::class, 'track_item']);
    
    Route::get('/track/{id}', [UserController::class, 'track_detail']);
     
    Route::get('/saved', [UserController::class, 'saved_item']);
    
    Route::post('/saved', [UserController::class, 'add_to_saved']);

    // Route::get('/user/confirm_payment', [UserController::class, 'confirm']);

    Route::post('/paystack/redirect', [PaymentController::class, 'redirectToGateway'])->name('paystack.redirect');
    Route::get('/paystack/callback', [PaymentController::class, 'handleGatewayCallback'])->name('paystack.callback');
    
    
});



//admin

Route::middleware([AdminMiddleware::class])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index']);
    
    // admin user route
    Route::get('/admin-user', [AdminController::class, 'user']);

    // admin cart route

    Route::get('/admin/category', [CategoryController::class, 'index']);
    Route::post('/admin/category', [CategoryController::class, 'create']);
    Route::get('/delete-category/{id}', [CategoryController::class, 'destroy']);

    // admin order route
    Route::get('/admin/product', [ProductController::class, 'index']);
    Route::post('/admin/product', [ProductController::class, 'create']);
    Route::get('/delete-product/{id}', [ProductController::class, 'destroy']);

    // admin product route
    Route::get('/admin/order', [OrderController::class, 'index']);
    Route::get('/admin/order-detail/{id}', [OrderController::class, 'detail']);

    Route::get('/completion/{id}', [OrderController::class, 'complete']);
    Route::get('/completionP/{id}', [OrderController::class, 'completeP']);

    // admin category route
    Route::get('/admin/cart', [CartController::class, 'index']);

    Route::get('/admin/product-detail', [ProductController::class, 'detail']);

    Route::get('/admin/banner', [BannerController::class, 'create']);

    Route::post('/admin/banner', [BannerController::class, 'load_banner']);
    
});


//Seller

Route::middleware([SellerMiddleware::class])->group(function () {
    Route::get('/seller/dashboard', [SellerController::class, 'index']);
    // admin order route
    Route::get('/seller/product', [SellerController::class, 'product']);
    Route::post('/seller/product', [SellerController::class, 'create']);
    Route::get('/seller/delete-product/{id}', [SellerController::class, 'destroy']);
    // admin product route
    Route::get('/seller/order', [SellerController::class, 'order']);
    Route::get('/seller/order-detail/{id}', [SellerController::class, 'order_detail']);
    Route::get('/seller/cart', [CartController::class, 'seller_index']);

    
});

