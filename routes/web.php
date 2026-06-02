<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PostController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    return "Test";
});

// Lab 03 Routes
Route::get('/demo', [DemoController::class, 'index']);
Route::get('/demo2', [DemoController::class, 'index2']);
Route::get('/demo3', [DemoController::class, 'index3']);
Route::get('/demo4/{id}', [DemoController::class, 'index4']);
Route::get('/demo5/{id?}', [DemoController::class, 'index5']);
Route::get('/demo6/{param1}/{param2}', [DemoController::class, 'index6']);

// Route Resource
Route::resource('products', ProductController::class);

// Lab 04 Routes
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.home');

Route::get('/test1', [AdminProductController::class, 'test1']);
Route::get('/test2', [AdminProductController::class, 'test2']);

// Admin Route Group
Route::prefix('admin')->name('admin.')->group(function () {
    // Redirect /admin to dashboard
    Route::redirect('/', '/admin/dashboard');
    // Docs routes for admin
    Route::get('docs/git', function () {
        $content = file_get_contents(base_path('docs/git-guide.md'));
        return view('admin.docs.show', ['title' => 'Git Guide', 'content' => $content]);
    });

    Route::get('docs/lab', function () {
        $content = file_get_contents(base_path('docs/laravel-lab.md'));
        return view('admin.docs.show', ['title' => 'Laravel Lab', 'content' => $content]);
    });

    Route::resource('categories', CategoryController::class);
    Route::resource('brands', BrandController::class);
    Route::resource('products', AdminProductController::class);
    Route::resource('users', UserController::class);
    Route::resource('posts', PostController::class);
});

