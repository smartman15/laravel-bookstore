<x-layout>
    @if(count($books))
        @foreach($books as $book)
            <div>{{ $book->title }}</div>
        @endforeach
    @else
    <div>No books yet. <a href="/books/create">Add one.</a></div>
    @endif
    
</x-layout>