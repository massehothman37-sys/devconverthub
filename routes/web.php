<?php

use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index']);
Route::get('/robots.txt', [\App\Http\Controllers\SitemapController::class, 'robots']);

// Authentication
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
Route::get('/register', [\App\Http\Controllers\AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/tools', [\App\Http\Controllers\HomeController::class, 'allTools'])->name('tools.index');
Route::get('/categories/{slug}', [\App\Http\Controllers\HomeController::class, 'category'])->name('categories.show');

Route::get('/tools/{slug}', [\App\Http\Controllers\ToolController::class, 'show'])->name('tools.show');
Route::post('/tools/{slug}', [\App\Http\Controllers\ToolController::class, 'convert'])
    ->middleware('auth')
    ->name('tools.convert');

Route::post('/favorites/{tool}', [\App\Http\Controllers\FavoriteController::class, 'toggle'])
    ->middleware('auth')
    ->name('favorites.toggle');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin', 'plan.limits'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/tools/create', [\App\Http\Controllers\Admin\AdminController::class, 'createTool'])->name('tools.create');
    Route::post('/tools', [\App\Http\Controllers\Admin\AdminController::class, 'storeTool'])->name('tools.store');
    Route::get('/tools/{id}/edit', [\App\Http\Controllers\Admin\AdminController::class, 'editTool'])->name('tools.edit');
    Route::put('/tools/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'updateTool'])->name('tools.update');

    Route::get('/categories', [\App\Http\Controllers\Admin\AdminController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [\App\Http\Controllers\Admin\AdminController::class, 'storeCategory'])->name('categories.store');
    Route::get('/categories/{id}/edit', [\App\Http\Controllers\Admin\AdminController::class, 'editCategory'])->name('categories.edit');
    Route::put('/categories/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'updateCategory'])->name('categories.update');
});
