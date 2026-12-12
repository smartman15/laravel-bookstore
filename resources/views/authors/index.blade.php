<x-layout>
    <h1>{{ __('messages.authors') }}</h1>

    <a href="/authors/create">{{ __('messages.add_author') }}</a>

    @forelse ($authors as $author)
        <div style="border: 1px solid #ddd; padding: 10px; margin-top: 10px; border-radius: 4px;">
            <strong>{{ $author->name }}</strong>
            <span>({{ __('messages.books_count') }}: {{ $author->books_count }})</span>

            @if ($author->bio)
                <p style="margin: 6px 0;">{{ $author->bio }}</p>
            @endif

            <div>
                <a href="/authors/{{ $author->id }}/edit">{{ __('messages.edit_author') }}</a>
                <form method="POST" action="/authors/{{ $author->id }}" style="display: inline; margin-left: 8px;" onsubmit="return confirm('{{ __('messages.confirm_delete') }}');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">{{ __('messages.delete_author') }}</button>
                </form>
            </div>
        </div>
    @empty
        <p style="margin-top: 12px;">{{ __('messages.no_authors') }}</p>
    @endforelse
</x-layout>
