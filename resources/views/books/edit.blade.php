<x-layout>
    <h1>{{ __('messages.edit_book') }}</h1>

    <form method="POST" action="/books/{{$book->id}}">
        @csrf
        @method('PATCH')

        <p>
            <label for="title">{{ __('messages.title') }}: </label>
            <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required>
        </p>

        <p>
            <label for="category">{{ __('messages.category') }}: </label>
            <select name="category" id="category" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category', $book->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="author_id">{{ __('messages.authors') }}: </label>
            <select name="author_id" id="author_id">
                <option value="">{{ __('messages.select_author_optional') }}</option>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}" {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="author">{{ __('messages.author_manual_hint') }}: </label>
            <input type="text" id="author" name="author" value="{{ old('author', $book->getRawOriginal('author')) }}">
        </p>

        <p>
            <label for="price">{{ __('messages.price') }}: </label>
            <input type="number" id="price" name="price" value="{{ old('price', $book->price) }}" min="0" required>
        </p>

        <p>
            <label for="stock">{{ __('messages.stock') }}: </label>
            <input type="number" id="stock" name="stock" value="{{ old('stock', $book->stock) }}" min="0" required>
        </p>

        <p>
            <label for="description">{{ __('messages.description') }}: </label>
            <textarea name="description" id="description" required>{{ old('description', $book->description) }}</textarea>
        </p>

        <button type="submit">{{ __('messages.update') }}</button>
    </form>
</x-layout>