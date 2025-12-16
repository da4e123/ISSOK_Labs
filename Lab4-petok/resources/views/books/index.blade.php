<div>
    <h1>Books</h1>
    <a href="{{ route('books.create') }}" class="btn btn-primary">
        Add Book
    </a>

    @if($books->isEmpty())
        <p>No books found.</p>
    @else
        <table border="1">
            <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Year</th>
                <th>ISBN</th>
                <th>Genre</th>
                <th>Borrower</th>
                <th>Rented date</th>
                <th>Return date</th>
            </tr>
            </thead>
            <tbody>
            @foreach($books as $book)
                <tr>
                    <td>{{$book->title}}</td>
                    <td>{{$book->author}}</td>
                    <td>{{$book->year}}</td>
                    <td>{{$book->isbn}}</td>
                    <td>{{$book->genre}}</td>
                    <td>{{$book->borrower_full_name}}</td>
                    <td>{{$book->rented_date}}</td>
                    <td>{{$book->return_date}}</td>
                    <td>
                        <a href="{{ route('books.edit', $book->id) }}">Update</a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="post" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure you want to delete this book?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <form action="{{ route('books.searchByTitle') }}" method="get">
            <input type="text" name="title" placeholder="Enter book title..." required>
            <button type="submit">Search</button>
        </form>
    @endif


</div>
