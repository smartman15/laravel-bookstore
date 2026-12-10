<x-layout>
    <form method="POST" action="/categories">
        @csrf

        <p>
            <label for="name">Category name: </label>
            <input type="text" id="name" name="name">
        </p>

        <button type="submit">Submit</button>
    </form>
</x-layout>