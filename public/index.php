<?php
// ============================================================
//  GIFTLY — Front Controller
//  Works on InfinityFree, Hostinger, or any shared PHP host
// ============================================================

// ROOT = the project root (one level above public/)
define('ROOT', dirname(__DIR__));

require_once ROOT . '/app.php';

// ── ROUTES ───────────────────────────────────────────────

// Public
Router::get('/',                    [HomeController::class, 'index']);
Router::get('/shop',                [ShopController::class, 'index']);
Router::get('/shop/{category}',     [ShopController::class, 'category']);
Router::get('/product/{slug}',      [ProductController::class, 'show']);
Router::get('/search',              [ShopController::class, 'search']);

// Cart
Router::get('/cart',                [CartController::class, 'show']);
Router::post('/cart/add',           [CartController::class, 'add']);
Router::post('/cart/update',        [CartController::class, 'update']);
Router::post('/cart/remove',        [CartController::class, 'remove']);
Router::post('/cart/clear',         [CartController::class, 'clear']);
Router::post('/cart/coupon',        [CartController::class, 'applyCoupon']);

// Checkout
Router::get('/checkout',            [CheckoutController::class, 'show']);
Router::post('/checkout/place',     [CheckoutController::class, 'place']);
Router::get('/order/{id}',          [CheckoutController::class, 'confirmation']);

// Auth
Router::get('/login',               [AuthController::class, 'loginForm']);
Router::post('/login',              [AuthController::class, 'login']);
Router::get('/register',            [AuthController::class, 'registerForm']);
Router::post('/register',           [AuthController::class, 'register']);
Router::get('/logout',              [AuthController::class, 'logout']);
Router::get('/forgot-password',     [AuthController::class, 'forgotForm']);
Router::post('/forgot-password',    [AuthController::class, 'forgot']);

// Customer Account
Router::get('/account',             [AccountController::class, 'dashboard']);
Router::get('/account/orders',      [AccountController::class, 'orders']);
Router::get('/account/order/{id}',  [AccountController::class, 'orderDetail']);
Router::get('/account/wishlist',    [AccountController::class, 'wishlist']);
Router::post('/account/wishlist',   [AccountController::class, 'toggleWishlist']);
Router::get('/account/addresses',   [AccountController::class, 'addresses']);
Router::post('/account/addresses',  [AccountController::class, 'saveAddress']);
Router::post('/account/addresses/delete', [AccountController::class, 'deleteAddress']);
Router::get('/account/profile',     [AccountController::class, 'profile']);
Router::post('/account/profile',    [AccountController::class, 'saveProfile']);
Router::post('/account/password',   [AccountController::class, 'changePassword']);

// Geo
Router::post('/geo/set',            [GeoController::class, 'set']);
Router::get('/geo/countries',       [GeoController::class, 'countries']);

// Admin
Router::get('/admin',               [AdminController::class, 'dashboard']);
Router::get('/admin/orders',        [AdminController::class, 'orders']);
Router::get('/admin/order/{id}',    [AdminController::class, 'orderDetail']);
Router::post('/admin/order/{id}/status', [AdminController::class, 'updateStatus']);
Router::get('/admin/products',      [AdminController::class, 'products']);
Router::get('/admin/products/new',  [AdminController::class, 'newProduct']);
Router::post('/admin/products/new', [AdminController::class, 'saveProduct']);
Router::get('/admin/products/{id}/edit', [AdminController::class, 'editProduct']);
Router::post('/admin/products/{id}/edit', [AdminController::class, 'updateProduct']);
Router::post('/admin/products/{id}/delete', [AdminController::class, 'deleteProduct']);
Router::get('/admin/customers',     [AdminController::class, 'customers']);
Router::get('/admin/coupons',       [AdminController::class, 'coupons']);
Router::post('/admin/coupons/new',  [AdminController::class, 'saveCoupon']);
Router::post('/admin/coupons/{id}/delete', [AdminController::class, 'deleteCoupon']);
Router::get('/admin/avatar/{product_id}', [AdminController::class, 'avatarConfig']);
Router::post('/admin/avatar/{product_id}', [AdminController::class, 'saveAvatarConfig']);

// ── DISPATCH ─────────────────────────────────────────────
$method = $_SERVER['REQUEST_METHOD'];
$uri    = $_SERVER['REQUEST_URI'];
Router::dispatch($method, $uri);
