<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\ArticleCategoryController as AdminArticleCategoryController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExerciseController as AdminExerciseController;
use App\Http\Controllers\Admin\FoodCategoryController as AdminFoodCategoryController;
use App\Http\Controllers\Admin\FoodController as AdminFoodController;
use App\Http\Controllers\Admin\FoodImportController as AdminFoodImportController;
use App\Http\Controllers\Admin\FoodSuggestionController as AdminFoodSuggestionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BmiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExerciseLogController;
use App\Http\Controllers\FavoriteFoodController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\FoodDiaryController;
use App\Http\Controllers\FoodSearchController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MeasurementController;
use App\Http\Controllers\NutritionTargetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserFoodController;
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
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('pemantauan', MeasurementController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    Route::get('/target-kalori', [NutritionTargetController::class, 'index'])->name('targets.index');
    Route::put('/target-kalori', [NutritionTargetController::class, 'update'])->name('targets.update');

    Route::get('/diary', [FoodDiaryController::class, 'index'])->name('diary.index');
    Route::post('/diary', [FoodDiaryController::class, 'store'])->name('diary.store');
    Route::put('/diary/{foodLog}', [FoodDiaryController::class, 'update'])->name('diary.update');
    Route::delete('/diary/{foodLog}', [FoodDiaryController::class, 'destroy'])->name('diary.destroy');
    Route::post('/diary/salin', [FoodDiaryController::class, 'copy'])->name('diary.copy');

    Route::get('/api/makanan/cari', FoodSearchController::class)
        ->middleware('throttle:60,1')
        ->name('api.foods.search');

    Route::post('/favorit/{food}', [FavoriteFoodController::class, 'store'])->name('favorites.store');
    Route::delete('/favorit/{food}', [FavoriteFoodController::class, 'destroy'])->name('favorites.destroy');

    Route::get('/olahraga', [ExerciseLogController::class, 'index'])->name('exercise.index');
    Route::post('/olahraga', [ExerciseLogController::class, 'store'])->name('exercise.store');
    Route::delete('/olahraga/{exerciseLog}', [ExerciseLogController::class, 'destroy'])->name('exercise.destroy');

    Route::resource('makanan-saya', UserFoodController::class)
        ->names('my-foods')
        ->except(['show']);

    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/ekspor', [ReportController::class, 'export'])->name('reports.export');

    Route::resource('resep', RecipeController::class)->names('recipes');
    Route::post('/resep/{resep}/ke-diary', [RecipeController::class, 'addToDiary'])->name('recipes.add-to-diary');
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
        Route::get('makanan-impor', [AdminFoodImportController::class, 'index'])->name('makanan-impor.index');
        Route::post('makanan-impor', [AdminFoodImportController::class, 'store'])->name('makanan-impor.store');
        Route::get('usulan-makanan', [AdminFoodSuggestionController::class, 'index'])->name('usulan-makanan.index');
        Route::put('usulan-makanan/{food}/setujui', [AdminFoodSuggestionController::class, 'approve'])->name('usulan-makanan.approve');
        Route::put('usulan-makanan/{food}/tolak', [AdminFoodSuggestionController::class, 'reject'])->name('usulan-makanan.reject');
        Route::resource('olahraga', AdminExerciseController::class)->except(['show']);
        Route::resource('kategori-makanan', AdminFoodCategoryController::class)
            ->only(['index', 'store', 'update', 'destroy']);
        Route::resource('pengguna', AdminUserController::class)
            ->only(['index', 'edit', 'update', 'destroy']);
    });
});
