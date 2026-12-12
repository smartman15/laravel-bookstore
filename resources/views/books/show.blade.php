<x-layout>
    <h1>{{ $book->title }}</h1>

    <p><strong>{{ __('messages.category') }}:</strong> {{ $book->category->name }}</p>
    <p><strong>{{ __('messages.author') }}:</strong> {{ $book->getRelationValue('author')?->name ?? $book->getRawOriginal('author') }}</p>
    <p><strong>{{ __('messages.price') }}:</strong> {{ number_format($book->price, 0, ',', '.') }}</p>
    <p><strong>{{ __('messages.stock') }}:</strong> {{ $book->stock }}</p>
    <p><strong>{{ __('messages.description') }}:</strong></p>
    <p>{{ $book->description }}</p>

    <div style="margin-top: 16px;">
        <a href="/books">{{ __('messages.back_to_books') }}</a>

        @if (auth()->check() && auth()->user()->isAdmin())
            | <a href="/books/{{ $book->id }}/edit">{{ __('messages.edit') }}</a>
            <form method="POST" action="/books/{{ $book->id }}" style="display: inline;" onsubmit="return confirm('{{ __('messages.confirm_delete') }}');">
                @csrf
                @method('DELETE')
                <button type="submit">{{ __('messages.delete') }}</button>
            </form>
        @endif
    </div>

    <hr style="margin: 24px 0;">

    <section>
        <h2>{{ __('messages.reviews') }}</h2>

        @auth
            <form method="POST" action="{{ route('reviews.store', $book) }}" style="margin-bottom: 20px;">
                @csrf
                <h3>{{ __('messages.write_review') }}</h3>

                <p>
                    <label for="rating">{{ __('messages.rating') }} (1-5):</label><br>
                    <input type="number" id="rating" name="rating" min="1" max="5" value="{{ old('rating', 5) }}" required>
                </p>

                <p>
                    <label for="comment">{{ __('messages.comment') }}:</label><br>
                    <textarea id="comment" name="comment" rows="3" style="width: 100%; max-width: 500px;" required>{{ old('comment') }}</textarea>
                </p>

                <button type="submit">{{ __('messages.submit_review') }}</button>
            </form>
        @endauth

        @forelse ($book->reviews as $review)
            <div style="border: 1px solid #ddd; padding: 12px; margin-bottom: 10px; border-radius: 4px;">
                <div>
                    <strong>{{ $review->user->name }}</strong>
                    <span>— {{ __('messages.rating') }}: {{ $review->rating }}/5</span>
                    <small style="color: #666;">({{ $review->created_at->format('d M Y') }})</small>
                </div>
                <p style="margin: 8px 0;">{{ $review->comment }}</p>

                @if (auth()->check() && (auth()->user()->isAdmin() || auth()->id() === $review->user_id))
                    <div>
                        <a href="{{ route('reviews.edit', $review) }}">{{ __('messages.edit_review') }}</a>
                        <form method="POST" action="{{ route('reviews.destroy', $review) }}" style="display: inline; margin-left: 8px;" onsubmit="return confirm('{{ __('messages.confirm_delete') }}');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">{{ __('messages.delete_review') }}</button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <p>{{ __('messages.no_reviews') }}</p>
        @endforelse
    </section>
</x-layout>
