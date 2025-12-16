<?php
include "db_connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $genre = $_POST['genre'] ?? '';
    $release_year = $_POST['release_year'] ?? 0;

    if (empty($title) || empty($genre) || empty($release_year)) {
        echo "Please fill in all the fields.";
        exit;
    }

    $db = connectDatabase();

    $stmt = $db->prepare("INSERT INTO movies(title, genre, release_year) VALUES (:title, :genre, :release_year)");
    $stmt->bindParam(':title', $title, SQLITE3_TEXT);
    $stmt->bindParam(':genre', $genre, SQLITE3_TEXT);
    $stmt->bindParam(':release_year', $release_year, SQLITE3_TEXT);

    if ($stmt->execute()) {
        header("Location: index.php");
    } else {
        echo "Error adding movie." . $db->lastErrorMsg();
    }

    $db->close();

} else {
    echo "Invalid POST requet. Please submit the form to add a student.";
}
?>