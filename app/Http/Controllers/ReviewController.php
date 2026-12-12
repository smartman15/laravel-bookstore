<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        Review::create([
            'user_id' => $request->user()->id,
            'book_id' => $book->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect("/books/{$book->id}")->with('success', __('messages.review_created'));
    }

    public function edit(Request $request, Review $review): View
    {
        $this->authorizeReview($request, $review);

        return view('reviews.edit', [
            'review' => $review->load('book'),
        ]);
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $this->authorizeReview($request, $review);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        $review->update($validated);

        return redirect("/books/{$review->book_id}")->with('success', __('messages.review_updated'));
    }

    public function destroy(Request $request, Review $review): RedirectResponse
    {
        $this->authorizeReview($request, $review);

        $bookId = $review->book_id;
        $review->delete();

        return redirect("/books/{$bookId}")->with('success', __('messages.review_deleted'));
    }

    private function authorizeReview(Request $request, Review $review): void
    {
        $user = $request->user();

        if (! $user || (! $user->isAdmin() && $review->user_id !== $user->id)) {
            abort(403, __('messages.unauthorized'));
        }
    }
}
