<?php

include '../database/db_connection.php';

session_start();
require '../jwt_helper.php';

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    echo 'Немате пристап';
    header("Location: ../pages/auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $location = $_POST['location'];
    $date = $_POST['date'];
    $type = $_POST['type'];

    $db = connectDatabase();

    $stmt = $db->prepare('UPDATE events SET name = :name, location = :location, date = :date, type = :type WHERE id = :id');
    $stmt->bindParam(':id', $id, SQLITE3_INTEGER);
    $stmt->bindParam(':name', $name, SQLITE3_TEXT);
    $stmt->bindParam(':location', $location, SQLITE3_TEXT);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':type', $type, SQLITE3_TEXT);

    if($stmt->execute()) {
        header('Location: ../index.php');
    } else {
        echo "Error updating event: " . $db->lastErrorMsg();
    }

    $db->close();


} else {
    echo "Invalid request method";
}
?>