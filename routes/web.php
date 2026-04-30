<?php

use Illuminate\Support\Facades\Route;

// Controllers Frontend
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\frontend\ProductController;
use App\Http\Controllers\frontend\ContactController;
use App\Http\Controllers\frontend\CartController;
use App\Http\Controllers\frontend\UserController;

// Controllers Backend
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\CategoriesController;
use App\Http\Controllers\Backend\ProductAdminController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\BannerController;
use App\Http\Controllers\Backend\ContactAdminController;
use App\Http\Controllers\Backend\MenuController;
use App\Http\Controllers\Backend\OrderController;
use App\Http\Controllers\Backend\PostController;
use App\Http\Controllers\Backend\TopicController;
use App\Http\Controllers\Backend\UserAdminController;

/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES (Giao diện người dùng)
|--------------------------------------------------------------------------
*/

// Trang chủ
Route::get('/', [HomeController::class, 'index'])->name('site.home');

// Sản phẩm
Route::get('product', [ProductController::class, 'index'])->name('site.product.index');
Route::get('san-pham/{slug}', [ProductController::class, 'detail'])->name('site.product.detail');
Route::get('san-pham/modal/{id}', [ProductController::class, 'modal'])->name('site.product.modal');
Route::get('products/filter/{category}', [ProductController::class, 'filterByCategory']);

// Route tìm kiếm sản phẩm
Route::get('tim-kiem', [ProductController::class, 'search'])->name('site.product.search');

// Liên hệ
Route::get('contact', [ContactController::class, 'index'])->name('site.contact.index');
Route::post('contact/submit', [ContactController::class, 'store'])->name('site.contact.store');

// Giỏ hàng
Route::prefix('cart')->as('site.cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::get('add/{id}', [CartController::class, 'add'])->name('add');
    Route::patch('update', [CartController::class, 'update'])->name('update');  
    Route::delete('remove', [CartController::class, 'destroy'])->name('remove');
    Route::post('checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::get('thanks', [CartController::class, 'thanks'])->name('thanks');
});

//Tks
Route::get('thanks', [CartController::class, 'thanks'])->name('site.cart.thanks');

// Xác thực User (Login/Register)
Route::get('login', [AuthController::class, 'loginUser'])->name('site.user.login');
Route::post('login', [AuthController::class, 'dologin'])->name('site.user.dologin');
Route::get('register', [UserController::class, 'register'])->name('site.user.register');
Route::post('register', [UserController::class, 'doregister'])->name('site.user.doregister');

// Các chức năng cần đăng nhập (User)
Route::middleware(['auth'])->group(function () {
    Route::get('ho-so', [UserController::class, 'profile'])->name('site.user.profile');
    Route::put('ho-so/cap-nhat', [UserController::class, 'updateProfile'])->name('site.user.profile.update');
    Route::get('logout', [AuthController::class, 'logout'])->name('site.user.logout');
});

/*
|--------------------------------------------------------------------------
| BACKEND ROUTES (Giao diện quản trị)
|--------------------------------------------------------------------------
*/

// Auth Admin 
Route::get('admin/login', [AuthController::class, 'loginAdmin'])->name('admin.login');
Route::post('admin/login', [AuthController::class, 'dologin'])->name('admin.dologin');

Route::prefix('admin')->as('admin.')->middleware('login-admin')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Quản lý Sản phẩm (Product)
    Route::prefix('product')->as('product.')->group(function () {
        Route::get('status/{id}', [ProductAdminController::class, 'status'])->name('status');
        Route::get('trash', [ProductAdminController::class, 'trash'])->name('trash');
        Route::post('restore/{id}', [ProductAdminController::class, 'restore'])->name('restore');
        Route::delete('force/{id}', [ProductAdminController::class, 'forceDelete'])->name('forceDelete');
    });
    Route::resource('product', ProductAdminController::class)->except(['show']);

    // Quản lý Thương hiệu (Brand)
    Route::prefix('brand')->as('brand.')->group(function () {
        Route::get('status/{id}', [BrandController::class, 'status'])->name('status');
        Route::get('trash', [BrandController::class, 'trash'])->name('trash');
        Route::post('restore/{id}', [BrandController::class, 'restore'])->name('restore');
        Route::delete('force-delete/{id}', [BrandController::class, 'forceDelete'])->name('forceDelete');
    });
    Route::resource('brand', BrandController::class);

    // Quản lý Danh mục (Category)
    Route::prefix('cate')->as('cate.')->group(function () {
        Route::get('status/{id}', [CategoriesController::class, 'status'])->name('status');
        Route::get('trash', [CategoriesController::class, 'trash'])->name('trash');
        Route::post('restore/{id}', [CategoriesController::class, 'restore'])->name('restore');
        Route::delete('force/{id}', [CategoriesController::class, 'forceDelete'])->name('forceDelete');
    });
    Route::resource('cate', CategoriesController::class);

    // Quản lý Banner
    Route::prefix('banner')->as('banner.')->group(function () {
        Route::get('status/{id}', [BannerController::class, 'status'])->name('status');
        Route::get('trash', [BannerController::class, 'trash'])->name('trash');
        Route::post('restore/{id}', [BannerController::class, 'restore'])->name('restore');
        Route::delete('force-delete/{id}', [BannerController::class, 'forceDelete'])->name('forceDelete');
    });
    Route::resource('banner', BannerController::class);

    // Quản lý Liên hệ (Contact)
    Route::prefix('contact')->as('contact.')->group(function () {
        Route::get('trash', [ContactAdminController::class, 'trash'])->name('trash');
    });
    Route::resource('contact', ContactAdminController::class);

    // Quản lý Đơn hàng (Order)
    Route::prefix('order')->as('order.')->group(function () {
        Route::get('trash', [OrderController::class, 'trash'])->name('trash');
    });
    Route::resource('order', OrderController::class);

    // Quản lý Bài viết (Post)
    Route::prefix('post')->as('post.')->group(function () {
        Route::get('trash', [PostController::class, 'trash'])->name('trash');
    });
    Route::resource('post', PostController::class);

    // Quản lý Chủ đề (Topic)
    Route::prefix('topic')->as('topic.')->group(function () {
        Route::get('trash', [TopicController::class, 'trash'])->name('trash');
    });
    Route::resource('topic', TopicController::class);

    // Quản lý Người dùng (User)
    Route::prefix('user')->as('user.')->group(function () {
        Route::get('trash', [UserAdminController::class, 'trash'])->name('trash');
    });
    Route::resource('user', UserAdminController::class);

    // Quản lý Menu
    Route::prefix('menu')->as('menu.')->group(function () {
        Route::get('trash', [MenuController::class, 'trash'])->name('trash');
    });
    Route::resource('menu', MenuController::class);

    // Logout
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});