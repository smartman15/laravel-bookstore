<x-layout>
    <form method="POST" action="/categories">
        @csrf

        <p>
            <label for="name">Category name: </label>
            <input type="text" id="name" name="name">
        </p>

        <button type="submit">Submit</button>
    </form>
    
    <h3>Category Lists</h3>
    @if(count($categories))
        @foreach($categories as $category)
            
            <div>{{ $category->name }}
                <a href="/categories/{{ $category->id }}/edit">Edit</a>
                <a href="">Delete</a>
            </div>
        @endforeach
    @else
    <div>No categories yet. <a href="/categories/create">Add one.</a></div>
    @endif
</x-layout>