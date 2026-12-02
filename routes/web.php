<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\ArticleCategoryController as AdminArticleCategoryController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FoodCategoryController as AdminFoodCategoryController;
use App\Http\Controllers\Admin\FoodController as AdminFoodController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BmiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MeasurementController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/makanan', [FoodController::class, 'index'])->name('foods.index');
Route::get('/makanan/{food}', [FoodController::class, 'show'])->name('foods.show');
Route::get('/kalkulator-imt', [BmiController::class, 'index'])->name('bmi.index');
Route::post('/kalkulator-imt', [BmiController::class, 'calculate'])->name('bmi.calculate');

// Autentikasi User (guard: web)
Route::middleware('guest:web')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth:web')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::resource('pemantauan', MeasurementController::class)
        ->only(['index', 'store', 'update', 'destroy']);
});

// Panel Admin (guard: admin)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login']);
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('artikel', AdminArticleController::class)->except(['show']);
        Route::resource('kategori-artikel', AdminArticleCategoryController::class)
            ->only(['index', 'store', 'update', 'destroy']);
        Route::resource('makanan', AdminFoodController::class)->except(['show']);
        Route::resource('kategori-makanan', AdminFoodCategoryController::class)
            ->only(['index', 'store', 'update', 'destroy']);
        Route::resource('pengguna', AdminUserController::class)
            ->only(['index', 'edit', 'update', 'destroy']);
    });
});
