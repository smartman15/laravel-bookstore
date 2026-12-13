<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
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

        return view('books.create', [
            'categories' => $categories,
            'authors' => $authors,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'exists:categories,id'],
            'author_id' => ['nullable', 'exists:authors,id'],
            'author' => ['required_without:author_id', 'nullable', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
        ]);

        $authorName = ! empty($validated['author_id'])
            ? Author::find($validated['author_id'])->name
            : $validated['author'];

        Book::create([
            'title' => $validated['title'],
            'category_id' => $validated['category'],
            'author_id' => $validated['author_id'] ?? null,
            'author' => $authorName,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'],
        ]);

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

        return view('books.edit', [
            'book' => $book,
            'categories' => $categories,
            'authors' => $authors,
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'exists:categories,id'],
            'author_id' => ['nullable', 'exists:authors,id'],
            'author' => ['required_without:author_id', 'nullable', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
        ]);

        $authorName = ! empty($validated['author_id'])
            ? Author::find($validated['author_id'])->name
            : $validated['author'];

        $book->update([
            'title' => $validated['title'],
            'category_id' => $validated['category'],
            'author_id' => $validated['author_id'] ?? null,
            'author' => $authorName,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'],
        ]);

        return redirect()->route('admin.books.index')->with('success', __('messages.updated_success'));
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('admin.books.index')->with('success', __('messages.deleted_success'));
    }
}