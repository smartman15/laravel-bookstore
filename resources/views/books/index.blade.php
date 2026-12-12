<x-layout>
    <h1>{{ __('messages.books_list') }}</h1>

    @if (auth()->check() && auth()->user()->isAdmin())
        <a href="/books/create">{{ __('messages.create_book') }}</a>
    @endif

    @if(count($books))
        @foreach($books as $book)
            <div style="margin-top: 8px;">
                <a href="/books/{{ $book->id }}">{{ $book->title }}</a>,
                {{ $book->category->name }},
                {{ $book->author }},
                {{ $book->price }},
                {{ $book->stock }}
                <a href="/books/{{ $book->id }}">{{ __('messages.view_detail') }}</a>

                @if (auth()->check() && auth()->user()->isAdmin())
                    | <a href="/books/{{ $book->id }}/edit">{{ __('messages.edit') }}</a>
                    <button type="submit" form="delete-form{{$loop->index}}">
                        {{ __('messages.delete') }}
                    </button>

                    <form method="POST" action="/books/{{$book->id}}" id="delete-form{{$loop->index}}" onsubmit="return confirm('{{ __('messages.confirm_delete') }}');">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        @endforeach
    @else
        <div>
            {{ __('messages.no_books') }}
            @if (auth()->check() && auth()->user()->isAdmin())
                <a href="/books/create">{{ __('messages.add_one') }}</a>
            @endif
        </div>
    @endif
</x-layout>