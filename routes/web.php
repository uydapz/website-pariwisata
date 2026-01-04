<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ArticleAllController,
    DashboardController,
    HomeController,
    UserController,
    OrderController,
    PaymentController,
    PackageController,
    DestinationController,
    ArticleController,
    TestimonialController,
    TicketController,
    DiscountController,
    GalleryController,
    ReviewController,
    BannerController,
    BuyTicketController,
    CategoryController,
    OrderTicketController,
};
use Illuminate\Http\Response;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('payments', PaymentController::class);
    Route::resource('packages', PackageController::class);
    Route::resource('destinations', DestinationController::class);
    Route::resource('articles', ArticleController::class);
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('tickets', TicketController::class);
    Route::resource('discounts', DiscountController::class);
    Route::resource('galleries', GalleryController::class);
    Route::resource('reviews', ReviewController::class);    
    Route::resource('banners', BannerController::class);
    Route::resource('categories', CategoryController::class);

    Route::get('/tiketku', [OrderTicketController::class, 'history'])->name('buytickets.history');
    Route::get('/beli-tiket', [OrderTicketController::class, 'create'])->name('buytickets.create');
    Route::post('/beli-tiket', [OrderTicketController::class, 'store'])->name('buytickets.store');

});

Route::get('/articlesall', [ArticleAllController::class, 'index'])->name('articles.index');
Route::get('/articlesall/{slug}', [ArticleAllController::class, 'show'])->name('articles.show');

Route::get('/search-suggestions', function (Illuminate\Http\Request $request) {
    $query = $request->query('query');
    $names = \App\Models\Destination::where('name', 'like', "%{$query}%")->pluck('name');
    return response()->json($names);
});

Route::get('/ajax-search', function (Illuminate\Http\Request $request) {
    $query = $request->query('query');
    $results = \App\Models\Destination::where('name', 'like', "%{$query}%")->get(['name', 'price', 'main_image']);
    return response()->json($results);
});

Route::get('/storage/{filename}', function ($filename) {
    $path = storage_path('app/public/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    $file = file_get_contents($path);
    $type = mime_content_type($path);

    return Response::make($file, 200)->header("Content-Type", $type);
})->where('filename', '.*');
