<?php
include 'db_connection.php';

$db = connectDatabase();

$query = "SELECT * FROM movies";
$result = $db->query($query);

if (!$result) {
    die("Database query failed: " . $db->lastErrorMsg());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Movies</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
            text-align: left;
        }
    </style>
</head>
<body>
<div style="display: flex; align-items: center; justify-content: space-between">
    <h1>Movies List</h1>
    <a href="add_movie_form.php">
        Add Movie
    </a>
</div>
<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Genre</th>
        <th>Year of Release</th>
    </tr>
    </thead>
    <tbody>
    <?php if ($result): ?>
        <?php while ($movie = $result->fetchArray(SQLITE3_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($movie['id']); ?></td>
                <td><?php echo htmlspecialchars($movie['title']); ?></td>
                <td><?php echo htmlspecialchars($movie['genre']); ?></td>
                <td><?php echo htmlspecialchars($movie['release_year'])?></td>
                <td>
                    <form action="delete_movie.php" method="post" style="display: inline">
                        <input type="hidden" name="id" value="<?php echo $movie['id']; ?>">
                        <button type="submit">Delete</button>
                    </form>
                    <form action="update_movie_form.php" method="get" style="display: inline">
                        <input type="hidden" name="id" value="<?php echo $movie['id']; ?>">
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">No movies found.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>
<form class="search-bar" action="movies_title.php" method="get" role="search" aria-label="Search movies">
    <button type="submit">Search by title</button>
</form>
</body>

