<h1>Add a New Book</h1>

<form method="POST" action="{{ route('books.store') }}">
    @csrf
    <div>
        <label>Title</label>
        <input type="text" name="title" required>
    </div>
    <div>
        <label>Author</label>
        <input type="text" name="author" required>
    </div>
    <button type="submit">Save Book</button>
</form>
