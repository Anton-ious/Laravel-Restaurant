<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MealController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    $mealsCount = \App\Models\Meal::count();
    $categoriesCount = \App\Models\Category::count();
    $recentMeals = \App\Models\Meal::with('category')->latest()->limit(5)->get();
    return view('dashboard', compact('mealsCount', 'categoriesCount', 'recentMeals'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('meals', MealController::class);
});



require __DIR__.'/auth.php';