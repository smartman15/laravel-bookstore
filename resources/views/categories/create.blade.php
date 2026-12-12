<x-layout>
    <h1>{{ __('messages.create_category') }}</h1>

    <form method="POST" action="/categories">
        @csrf

        <p>
            <label for="name">{{ __('messages.category_name') }}: </label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </p>

        <button type="submit">{{ __('messages.save') }}</button>
    </form>
</x-layout>