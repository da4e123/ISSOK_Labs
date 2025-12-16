<h1>Add Book</h1>

<form action="{{route('books.store') }}" method="post">
    @csrf
    <label for="title">Title: </label>
    <input type="text" id="title" name="title" required><br><br>

    <label for="author">Author: </label>
    <input type="text" id="author" name="author" required><br><br>

    <label for="year">Year: </label>
    <input type="number" id="year" name="year" required><br><br>

    <label for="isbn">ISBN: </label>
    <input type="number" id="isbn" name="isbn" required><br><br>

    <label for="genre">Genre: </label>
    <input type="text" id="genre" name="genre" required><br><br>

    <label for="borrower_full_name">Borrower: </label>
    <input type="text" id="borrower_full_name" name="borrower_full_name" required><br><br>

    <label for="rented_date">Rented date: </label>
    <input type="date" id="rented_date" name="rented_date" required><br><br>

    <label for="return_date">Return date: </label>
    <input type="date" id="return_date" name="return_date" required><br><br>

    <button type="submit">Add book</button>

</form>
