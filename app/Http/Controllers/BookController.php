<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all();
        // dd($books);
        return view('books.index', [
            'books' => $books
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('books.create', [
            'categories' => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $book = Book::create([
            'title' => $request->title,
            'category_id' => $request->category,
            'author' => $request->author,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description
        ]);
        // $book = new Book;
        // $book->title = $request->title;
        // $book->category_id = $request->category;
        // $book->author = $request->author;
        // $book->price = $request->price;
        // $book->stock = $request->stock;
        // $book->description = $request->description;

        // $book->save();

        return redirect('/books');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', [
            'book' => $book,
            'categories' => $categories
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $book->title = $request->title;
        $book->category_id = $request->category;
        $book->author = $request->author;
        $book->price = $request->price;
        $book->stock = $request->stock;
        $book->description = $request->description;

        $book->save();

        return redirect('/books');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect('/books');
    }
}
