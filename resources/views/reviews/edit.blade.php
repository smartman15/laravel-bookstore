<x-layout>
    <h1>{{ __('messages.edit_review') }}</h1>
    <p><strong>{{ __('messages.books') }}:</strong> {{ $review->book->title }}</p>

    <form method="POST" action="{{ route('reviews.update', $review) }}">
        @csrf
        @method('PATCH')

        <p>
            <label for="rating">{{ __('messages.rating') }} (1-5):</label><br>
            <input type="number" id="rating" name="rating" min="1" max="5" value="{{ old('rating', $review->rating) }}" required>
        </p>

        <p>
            <label for="comment">{{ __('messages.comment') }}:</label><br>
            <textarea id="comment" name="comment" rows="4" style="width: 100%; max-width: 500px;" required>{{ old('comment', $review->comment) }}</textarea>
        </p>

        <button type="submit">{{ __('messages.update') }}</button>
        <a href="/books/{{ $review->book_id }}" style="margin-left: 8px;">{{ __('messages.back_to_books') }}</a>
    </form>
</x-layout>
