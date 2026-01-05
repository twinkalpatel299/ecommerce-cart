<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;



use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Shop', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/login', function () {
    return Inertia::render('Auth/Login');  // ← YE PAGE NAME
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');

    Route::get('/shop', fn () => Inertia::render('Shop'));
    Route::get('/cart', fn () => Inertia::render('Cart'));

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*Route::get('/', function () {
    return Inertia::render('Shop');
});

Route::middleware('auth')->group(function () {
    Route::get('/shop', fn () => Inertia::render('Shop'));
    Route::get('/cart-page', fn () => Inertia::render('Cart')); // page route

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});*/

/*Route::middleware('auth')->group(function () {
    Route::get('/shop', function () {
        return Inertia::render('Shop');
    });
    Route::get('/cart', function () {
        return Inertia::render('Cart');
    });
});

Route::get('/products', [ProductController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/items', [CartController::class, 'store']);
    Route::patch('/cart/items/{item}', [CartController::class, 'update']);
    Route::delete('/cart/items/{item}', [CartController::class, 'destroy']);
});*/

Route::get('/', function () {
    return Inertia::render('Shop'); // or Welcome
});

Route::middleware('auth')->group(function () {
    Route::get('/shop', fn () => Inertia::render('Shop'));
    Route::get('/cart', fn () => Inertia::render('Cart'));
});

// API Routes (in web.php - YOUR WAY )
Route::get('/api/user', function () {
    return auth()->check() ? auth()->user() : ['guest' => true];
});

Route::get('/api/products', [ProductController::class, 'index']);
Route::post('/api/cart/items', [CartController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/api/cart', [CartController::class, 'show']);
    Route::patch('/api/cart/items/{item}', [CartController::class, 'update']);
    Route::delete('/api/cart/items/{item}', [CartController::class, 'destroy']);
});

Route::middleware('auth:sanctum')->post('api/logout', function () {
    Auth::logout();
    return redirect('/api/shop');
});



// Route::middleware('auth:sanctum')->get('/api/user', function (Request $request) {
//     return $request->user() ?: response()->json(['message' => 'Unauthenticated'], 401);
// });


// Route::get('/', function () {
//     return Inertia::render('Shop');


//     Route::get('/shop', fn () => Inertia::render('Shop'));
//     Route::get('/cart', fn () => Inertia::render('Cart'));
//     Route::get('/checkout', fn () => Inertia::render('Checkout'));   
// });

// // Route::get('/products', [ProductController::class, 'index']);

// Route::middleware('auth')->group(function () {
//     Route::get('/shop', fn () => Inertia::render('Shop'));
//     Route::get('/cart', fn () => Inertia::render('Cart'));
//     Route::get('/cart', [CartController::class, 'index']);
//     Route::post('/cart/items', [CartController::class, 'store']);
//     Route::patch('/cart/items/{item}', [CartController::class, 'update']);
//     Route::delete('/cart/items/{item}', [CartController::class, 'destroy']);
// });
require __DIR__.'/auth.php';
