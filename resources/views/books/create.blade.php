<x-layout>
    <form method="POST" action="/books">
        @csrf

        <p>
            <label for="title">Title: </label>
            <input type="text" id="title" name="title">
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
            <input type="text" id="author" name="author">
        </p>

        <p>
            <label for="price">Price: </label>
            <input type="number" id="price" name="price">
        </p>

        <p>
            <label for="stock">Stock: </label>
            <input type="number" id="stock" name="stock">
        </p>

        <p>
            <label for="description">Description: </label>
            <textarea name="description" id="description">This book is very cool, bla bla bla... </textarea>
        </p>

        <button type="submit">Submit</button>
    </form>
</x-layout>