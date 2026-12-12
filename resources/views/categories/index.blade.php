<x-layout>
    <h1>{{ __('messages.categories_list') }}</h1>

    <form method="POST" action="/categories">
        @csrf

        <p>
            <label for="name">{{ __('messages.category_name') }}: </label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </p>

        <button type="submit">{{ __('messages.save') }}</button>
    </form>

    <h3>{{ __('messages.categories_list') }}</h3>
    @if(count($categories))
        @foreach($categories as $category)
            <div style="margin-top: 8px;">
                {{ $category->name }}
                <a href="/categories/{{ $category->id }}/edit">{{ __('messages.edit') }}</a>
                <form method="POST" action="/categories/{{ $category->id }}" style="display: inline;" onsubmit="return confirm('{{ __('messages.confirm_delete') }}');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">{{ __('messages.delete') }}</button>
                </form>
            </div>
        @endforeach
    @else
        <div>{{ __('messages.no_categories') }} <a href="/categories/create">{{ __('messages.add_one') }}</a></div>
    @endif
</x-layout>