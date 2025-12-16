<div>
    <h2>Резултати од пребарувањето за: "{{ $title }}"</h2>

    @if($filteredBooks->isEmpty())
        <p>Нема пронајдено книги.</p>
    @else
        <table border="1" cellpadding="8">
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
            @foreach($filteredBooks as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->year }}</td>
                    <td>{{ $book->isbn }}</td>
                    <td>{{ $book->genre }}</td>
                    <td>{{ $book->borrower_full_name }}</td>
                    <td>{{ $book->rented_date }}</td>
                    <td>{{ $book->return_date }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('books.index') }}">Назад кон сите книги</a>
</div>
