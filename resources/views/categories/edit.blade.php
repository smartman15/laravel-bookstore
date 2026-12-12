<x-layout>
    <h1>{{ __('messages.edit_category') }}</h1>

    <form method="POST" action="/categories/{{ $category->id }}">
        @csrf
        @method('PATCH')

        <p>
            <label for="name">{{ __('messages.category_name') }}: </label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>
        </p>

        <button type="submit">{{ __('messages.update') }}</button>
    </form>
</x-layout>