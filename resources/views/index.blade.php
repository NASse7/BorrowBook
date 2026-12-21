<h1>Library Books</h1>

@can('create', App\Models\Book::class)
    <a href="{{ route('books.create') }}">+ Add New Book</a>
@endcan

<ul>
    @foreach ($books as $book)
        <li><strong>{{ $book->title }}</strong> by {{ $book->author }}</li>
    @endforeach
</ul>
