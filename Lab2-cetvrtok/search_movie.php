<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["title"])) {
    $title = $_GET['title'];
    $db = connectDatabase();

    $stmt = $db->prepare("SELECT * FROM movies WHERE title = :title");
    $stmt->bindParam(':title', $title, SQLITE3_TEXT);
    $result = $stmt->execute();

    $movie = $result->fetchArray(SQLITE3_ASSOC);

    if ($movie) {
        echo "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <title>{$movie['title']} - Movie Details</title>
            <style>
                body { font-family: Arial; background-color: #f5f5f5; padding: 20px; }
                .movie-card {
                    background: white; padding: 20px; border-radius: 10px;
                    box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 400px;
                }
                .movie-card h2 { color: #2c3e50; }
                .movie-card p { margin: 5px 0; }
            </style>
        </head>
        <body>
            <div class='movie-card'>
                <h2>{$movie['title']}</h2>
                <p><strong>Genre:</strong> {$movie['genre']}</p>
                <p><strong>Release Year:</strong> {$movie['release_year']}</p>
            </div>
        </body>
        </html>";
    } else {
        echo "<p>No movie found with that title.</p>";
    }

    $db->close();
} else {
    echo "<p>No title provided.</p>";
}
?>
