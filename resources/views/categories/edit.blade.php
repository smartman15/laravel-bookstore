<x-layout>
    <form method="POST" action="/categories/{{ $category->id }}">
        @csrf
        @method('PATCH')

        <p>
            <label for="name">Enter category name: </label>
            <input type="text" id="name" name="name">
        </p>

        <button type="submit">Submit Edit</button>
    </form>
</x-layout>