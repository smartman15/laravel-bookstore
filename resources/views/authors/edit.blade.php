<x-layout>
    <h1>{{ __('messages.edit_author') }}</h1>

    <form method="POST" action="/authors/{{ $author->id }}">
        @csrf
        @method('PATCH')

        <p>
            <label for="name">{{ __('messages.author_name') }}:</label><br>
            <input type="text" id="name" name="name" value="{{ old('name', $author->name) }}" required>
        </p>

        <p>
            <label for="bio">{{ __('messages.biography') }}:</label><br>
            <textarea id="bio" name="bio" rows="4" style="width: 100%; max-width: 500px;">{{ old('bio', $author->bio) }}</textarea>
        </p>

        <button type="submit">{{ __('messages.update') }}</button>
    </form>
</x-layout>
