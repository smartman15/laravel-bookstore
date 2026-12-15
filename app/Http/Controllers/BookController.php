<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class BookController extends Controller
{
    private function defaultPublishers(): array
    {
        return [
            ['id' => 1, 'name' => 'Ruang Aksara', 'city' => 'Semarang', 'books_count' => 3],
            ['id' => 2, 'name' => 'Pustaka Sore', 'city' => 'Bandung', 'books_count' => 2],
            ['id' => 3, 'name' => 'Rumpun Kata', 'city' => 'Yogyakarta', 'books_count' => 2],
            ['id' => 4, 'name' => 'Saku Cerita', 'city' => 'Jakarta', 'books_count' => 1],
        ];
    }

    private function getPublishers()
    {
        return collect(session('publishers_data', $this->defaultPublishers()))
            ->map(fn ($item) => (object) $item);
    }

    private function adjustPublisherBookCount(?int $publisherId, int $delta): void
    {
        if (! $publisherId) {
            return;
        }

        $list = collect(session('publishers_data', $this->defaultPublishers()))
            ->map(function ($item) use ($publisherId, $delta) {
                if ((int) ($item['id'] ?? 0) === $publisherId) {
                    $current = (int) ($item['books_count'] ?? 0);
                    $item['books_count'] = max(0, $current + $delta);
                }
                return $item;
            })
            ->values()
            ->all();

        session(['publishers_data' => $list]);
    }

    public function index(Request $request)
    {
        $books = Book::with(['category', 'author', 'reviews'])
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('author', 'like', "%{$search}%");
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->latest()
            ->get();

        $categories = Category::all();

        return view('books.index', [
            'books' => $books,
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        $categories = Category::all();
        $authors = Author::all();
        $publishers = $this->getPublishers();

        return view('books.create', [
            'categories' => $categories,
            'authors' => $authors,
            'publishers' => $publishers,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'exists:categories,id'],
            'author_id' => ['nullable', 'exists:authors,id'],
            'author' => ['required_without:author_id', 'nullable', 'string', 'max:255'],
            'publisher_id' => ['nullable', 'integer'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
        ]);

        $authorName = ! empty($validated['author_id'])
            ? Author::find($validated['author_id'])->name
            : $validated['author'];

        $publisherId = isset($validated['publisher_id']) ? (int) $validated['publisher_id'] : null;

        $data = [
            'title' => $validated['title'],
            'category_id' => $validated['category'],
            'author_id' => $validated['author_id'] ?? null,
            'author' => $authorName,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'],
        ];

        if (Schema::hasColumn('books', 'publisher_id')) {
            $data['publisher_id'] = $publisherId;
        }

        Book::create($data);

        // Tambah +1 jumlah buku pada penerbit yang dipilih
        $this->adjustPublisherBookCount($publisherId, 1);

        return redirect()->route('admin.books.index')->with('success', __('messages.created_success'));
    }

    public function show(Book $book)
    {
        $book->load(['category', 'author', 'reviews.user']);

        return view('books.show', [
            'book' => $book,
        ]);
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        $authors = Author::all();
        $publishers = $this->getPublishers();

        return view('books.edit', [
            'book' => $book,
            'categories' => $categories,
            'authors' => $authors,
            'publishers' => $publishers,
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'exists:categories,id'],
            'author_id' => ['nullable', 'exists:authors,id'],
            'author' => ['required_without:author_id', 'nullable', 'string', 'max:255'],
            'publisher_id' => ['nullable', 'integer'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
        ]);

        $authorName = ! empty($validated['author_id'])
            ? Author::find($validated['author_id'])->name
            : $validated['author'];

        $oldPublisherId = Schema::hasColumn('books', 'publisher_id') ? ($book->publisher_id ? (int) $book->publisher_id : null) : null;
        $newPublisherId = isset($validated['publisher_id']) ? (int) $validated['publisher_id'] : null;

        $data = [
            'title' => $validated['title'],
            'category_id' => $validated['category'],
            'author_id' => $validated['author_id'] ?? null,
            'author' => $authorName,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'],
        ];

        if (Schema::hasColumn('books', 'publisher_id')) {
            $data['publisher_id'] = $newPublisherId;
        }

        $book->update($data);

        // Jika penerbit berubah saat edit buku, pindahkan hitungan buku dari penerbit lama ke penerbit baru
        if ($oldPublisherId !== $newPublisherId) {
            $this->adjustPublisherBookCount($oldPublisherId, -1);
            $this->adjustPublisherBookCount($newPublisherId, 1);
        }

        return redirect()->route('admin.books.index')->with('success', __('messages.updated_success'));
    }

    public function destroy(Book $book)
    {
        $oldPublisherId = Schema::hasColumn('books', 'publisher_id') ? ($book->publisher_id ? (int) $book->publisher_id : null) : null;

        $book->delete();

        // Kurangi -1 jumlah buku pada penerbit yang bersangkutan
        $this->adjustPublisherBookCount($oldPublisherId, -1);

        return redirect()->route('admin.books.index')->with('success', __('messages.deleted_success'));
    }
}