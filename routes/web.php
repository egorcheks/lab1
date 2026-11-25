<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TextController;
use App\Http\Controllers\AdminController;
use App\Models\Text;
use App\Models\Category;

Route::get('/', function () {
    $texts = Text::latest()->paginate(5);
    return view('components.index', compact('texts'));
});

Route::get('/category', function () {
    $texts = Text::where('category_id', 1)->latest()->paginate(5);
    return view('components.category', compact('texts'));
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Защищенные маршруты ---
Route::middleware(['auth'])->group(function () {
    
    // Журналист и Админ
    Route::middleware(['role:Журналист,Администратор'])->group(function () {
        Route::get('/journalist', [TextController::class, 'create']);
        Route::post('/journalist', [TextController::class, 'store']);
    });

    // Только Админ
    Route::middleware(['role:Администратор'])->group(function () {
        Route::get('/admin', [AdminController::class, 'index']);
        Route::post('/admin/role/{user}', [AdminController::class, 'updateRole']);
        Route::delete('/admin/text/{text}', [AdminController::class, 'deleteText']);
    });
    
});