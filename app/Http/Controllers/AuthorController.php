<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(): View
    {
        $authors = Author::withCount('books')->get();

        return view('authors.index', [
            'authors' => $authors,
        ]);
    }

    public function create(): View
    {
        return view('authors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:authors,name'],
            'bio' => ['nullable', 'string', 'max:2000'],
        ]);

        Author::create($validated);

        return redirect('/authors')->with('success', __('messages.author_created'));
    }

    public function edit(Author $author): View
    {
        return view('authors.edit', [
            'author' => $author,
        ]);
    }

    public function update(Request $request, Author $author): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('authors', 'name')->ignore($author->id)],
            'bio' => ['nullable', 'string', 'max:2000'],
        ]);

        $author->update($validated);

        return redirect('/authors')->with('success', __('messages.author_updated'));
    }

    public function destroy(Author $author): RedirectResponse
    {
        if ($author->books()->exists()) {
            return redirect('/authors')->with('error', __('messages.author_has_books'));
        }

        $author->delete();

        return redirect('/authors')->with('success', __('messages.author_deleted'));
    }
}
