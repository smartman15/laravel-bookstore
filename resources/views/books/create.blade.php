<x-layout>
    <h1>{{ __('messages.create_book') }}</h1>

    <form method="POST" action="/books">
        @csrf

        <p>
            <label for="title">{{ __('messages.title') }}: </label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>
        </p>

        <p>
            <label for="category">{{ __('messages.category') }}: </label>
            <select name="category" id="category" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category') == $category->id ? 'selected' : '' }}>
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
                    <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="author">{{ __('messages.author_manual_hint') }}: </label>
            <input type="text" id="author" name="author" value="{{ old('author') }}">
        </p>

        <p>
            <label for="price">{{ __('messages.price') }}: </label>
            <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" required>
        </p>

        <p>
            <label for="stock">{{ __('messages.stock') }}: </label>
            <input type="number" id="stock" name="stock" value="{{ old('stock') }}" min="0" required>
        </p>

        <p>
            <label for="description">{{ __('messages.description') }}: </label>
            <textarea name="description" id="description" required>{{ old('description') }}</textarea>
        </p>

        <button type="submit">{{ __('messages.save') }}</button>
    </form>
</x-layout>