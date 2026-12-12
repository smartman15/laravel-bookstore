<x-layout>
    <a href="/books/create">Create a book</a>
    @if(count($books))
        @foreach($books as $book)
            <div>{{ $book->title }},
                {{ $book->category->name }},
                {{ $book->author }},
                {{ $book->price }},
                {{ $book->stock }}
                <a href="/books/{{ $book->id }}/edit">Edit</a>
                <a href="">Delete</a>
            </div>
        @endforeach
    @else
    <div>No books yet. <a href="/books/create">Add one.</a></div>
    @endif
    
</x-layout>