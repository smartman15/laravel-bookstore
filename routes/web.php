<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Book;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminOrderController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/books', [BookController::class, 'index'])->name('books.index');

// Language switcher
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'], true)) {
        session(['locale' => $locale]);
    }

    return redirect()->back();
})->name('lang.switch');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::match(['put', 'patch'], '/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Customer — Cart, Checkout & Riwayat Pesanan
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{book}', [CartController::class, 'store'])->name('cart.store');
    Route::match(['put', 'patch'], '/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [OrderController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}/success', [OrderController::class, 'success'])->name('orders.success');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// Admin only routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/books', function (Request $request) {
        $books = Book::with(['category', 'author'])
            ->when($request->search, fn($q) => $q->where('title', 'like', '%' . $request->search . '%'))
            ->latest()
            ->get();

        return view('admin.books.index', compact('books'));
    })->name('admin.books.index');

    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::match(['put', 'patch'], '/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::match(['put', 'patch'], '/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/authors', [AuthorController::class, 'index'])->name('authors.index');
    Route::get('/admin/authors', [AuthorController::class, 'index'])->name('admin.authors.index');
    Route::get('/authors/create', [AuthorController::class, 'create'])->name('authors.create');
    Route::post('/authors', [AuthorController::class, 'store'])->name('authors.store');
    Route::get('/authors/{author}/edit', [AuthorController::class, 'edit'])->name('authors.edit');
    Route::match(['put', 'patch'], '/authors/{author}', [AuthorController::class, 'update'])->name('authors.update');
    Route::delete('/authors/{author}', [AuthorController::class, 'destroy'])->name('authors.destroy');

    // Penerbit
    Route::get('/publishers', fn() => view('admin.publishers.index'))->name('publishers.index');
    Route::get('/admin/publishers', fn() => view('admin.publishers.index'))->name('admin.publishers.index');
    Route::get('/publishers/create', fn() => view('admin.publishers.create'))->name('publishers.create');

    Route::post('/publishers', function (Request $request) {
        $defaultPublishersList = [
            ['id' => 1, 'name' => 'Ruang Aksara', 'city' => 'Semarang', 'books_count' => 3],
            ['id' => 2, 'name' => 'Pustaka Sore', 'city' => 'Bandung', 'books_count' => 2],
            ['id' => 3, 'name' => 'Rumpun Kata', 'city' => 'Yogyakarta', 'books_count' => 2],
            ['id' => 4, 'name' => 'Saku Cerita', 'city' => 'Jakarta', 'books_count' => 1],
        ];

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
        ]);
        $list = session('publishers_data', $defaultPublishersList);
        $nextId = (collect($list)->max('id') ?? 0) + 1;
        $list[] = ['id' => $nextId, 'name' => $data['name'], 'city' => $data['city'], 'books_count' => 0];
        session(['publishers_data' => $list]);

        return redirect()->route('publishers.index')->with('success', 'Penerbit berhasil ditambahkan.');
    })->name('publishers.store');

    Route::get('/publishers/{id}/edit', function (int $id) {
        $defaultPublishersList = [
            ['id' => 1, 'name' => 'Ruang Aksara', 'city' => 'Semarang', 'books_count' => 3],
            ['id' => 2, 'name' => 'Pustaka Sore', 'city' => 'Bandung', 'books_count' => 2],
            ['id' => 3, 'name' => 'Rumpun Kata', 'city' => 'Yogyakarta', 'books_count' => 2],
            ['id' => 4, 'name' => 'Saku Cerita', 'city' => 'Jakarta', 'books_count' => 1],
        ];

        $list = collect(session('publishers_data', $defaultPublishersList));
        $publisher = (object) ($list->firstWhere('id', $id) ?? abort(404));

        return view('admin.publishers.edit', compact('publisher'));
    })->name('publishers.edit');

    Route::match(['put', 'patch'], '/publishers/{id}', function (Request $request, int $id) {
        $defaultPublishersList = [
            ['id' => 1, 'name' => 'Ruang Aksara', 'city' => 'Semarang', 'books_count' => 3],
            ['id' => 2, 'name' => 'Pustaka Sore', 'city' => 'Bandung', 'books_count' => 2],
            ['id' => 3, 'name' => 'Rumpun Kata', 'city' => 'Yogyakarta', 'books_count' => 2],
            ['id' => 4, 'name' => 'Saku Cerita', 'city' => 'Jakarta', 'books_count' => 1],
        ];

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
        ]);
        $list = collect(session('publishers_data', $defaultPublishersList))->map(function ($item) use ($id, $data) {
            if ($item['id'] === $id) {
                $item['name'] = $data['name'];
                $item['city'] = $data['city'];
            }
            return $item;
        })->values()->all();
        session(['publishers_data' => $list]);

        return redirect()->route('publishers.index')->with('success', 'Penerbit berhasil diperbarui.');
    })->name('publishers.update');

    Route::delete('/publishers/{id}', function (int $id) {
        $defaultPublishersList = [
            ['id' => 1, 'name' => 'Ruang Aksara', 'city' => 'Semarang', 'books_count' => 3],
            ['id' => 2, 'name' => 'Pustaka Sore', 'city' => 'Bandung', 'books_count' => 2],
            ['id' => 3, 'name' => 'Rumpun Kata', 'city' => 'Yogyakarta', 'books_count' => 2],
            ['id' => 4, 'name' => 'Saku Cerita', 'city' => 'Jakarta', 'books_count' => 1],
        ];

        $list = collect(session('publishers_data', $defaultPublishersList))
            ->reject(fn($item) => $item['id'] === $id)
            ->values()
            ->all();
        session(['publishers_data' => $list]);

        return redirect()->route('publishers.index')->with('success', 'Penerbit berhasil dihapus.');
    })->name('publishers.destroy');

    // Pesanan Admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::match(['put', 'patch'], '/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    });

    // Ulasan Admin
    Route::get('/reviews', function () {
        return view('admin.reviews.index', [
            'reviews' => \App\Models\Review::with(['user', 'book'])->latest()->get(),
        ]);
    })->name('reviews.index');
    Route::get('/admin/reviews', function () {
        return view('admin.reviews.index', [
            'reviews' => \App\Models\Review::with(['user', 'book'])->latest()->get(),
        ]);
    })->name('admin.reviews.index');
});

Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');