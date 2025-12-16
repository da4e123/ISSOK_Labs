<h1>Edit Book</h1>

<form action="{{route('books.update', $book->id) }}" method="post">
    @csrf
    @method('PUT')

    <label for="title">Title: </label>
    <input type="text" id="title" name="title"  value="{{ $book->title }}" required><br><br>

    <label for="author">Author: </label>
    <input type="text" id="author" name="author" value="{{$book->author}}" required><br><br>

    <label for="year">Year: </label>
    <input type="number" id="year" name="year" value="{{ $book->year }}" required><br><br>

    <label for="isbn">ISBN: </label>
    <input type="number" id="isbn" name="isbn" value="{{$book->isbn}}" required><br><br>

    <label for="genre">Genre: </label>
    <input type="text" id="genre" name="genre" value="{{ $book->genre }}" required><br><br>

    <label for="borrower_full_name">Borrower: </label>
    <input type="text" id="borrower_full_name" name="borrower_full_name"  value="{{$book->borrower_full_name}}" required><br><br>

    <label for="rented_date">Rented date: </label>
    <input type="date" id="rented_date" name="rented_date" value="{{$book->rented_date}}" required><br><br>

    <label for="return_date">Return date: </label>
    <input type="date" id="return_date" name="return_date" value="{{$book->return_date}}" required><br><br>

    <button type="submit">Update book</button>

</form>
