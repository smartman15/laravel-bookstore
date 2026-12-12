<x-layout>
    <form method="POST" action="/books/{{$book->id}}">
        @csrf
        @method('PATCH')

        <p>
            <label for="title">Title: </label>
            <input type="text" id="title" name="title" value="{{ $book->title }}">
        </p>

        <p>
            <label for="category">Category: </label>
            <select name="category" id="category">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="author">Author: </label>
            <input type="text" id="author" name="author" value="{{$book->author}}">
        </p>

        <p>
            <label for="price">Price: </label>
            <input type="number" id="price" name="price" value="{{$book->price}}">
        </p>

        <p>
            <label for="stock">Stock: </label>
            <input type="number" id="stock" name="stock" value="{{$book->stock}}">
        </p>

        <p>
            <label for="description">Description: </label>
            <textarea name="description" id="description">{{$book->description}}</textarea>
        </p>

        <button type="submit">Submit</button>
    </form>
</x-layout>