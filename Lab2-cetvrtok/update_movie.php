<?php

include "db_connection.php";

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])){
    $id = intval($_POST["id"]);
    $title = $_POST["title"];
    $genre = $_POST["genre"];
    $release_year = intval($_POST["release_year"]);

    $db = connectDatabase();

    $stmt = $db->prepare("UPDATE movies SET title = :title, genre = :genre, release_year = :release_year WHERE id = :id");
    $stmt->bindParam(":id", $id,SQLITE3_INTEGER);
    $stmt->bindParam(":title", $title, SQLITE3_TEXT);
    $stmt->bindParam("genre", $genre, SQLITE3_TEXT);
    $stmt->bindParam("release_year",$release_year, SQLITE3_INTEGER);

    $stmt->execute();

    $db->close();

    echo "Successfully updated movie!";

    header("Location: index.php");
    exit();
} else {
    echo "The request is invalid";
}
?>