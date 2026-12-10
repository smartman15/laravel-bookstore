<x-layout>
    @if(count($categories))
        @foreach($categories as $category)
            <div>{{ $category->name }}</div>
        @endforeach
    @else
    <div>No categories yet. <a href="/categories/create">Add one.</a></div>
    @endif
</x-layout>